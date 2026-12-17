<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

class AccessLog extends Model
{
    protected $fillable = [
        'user_id',
        'user_name',
        'user_email',
        'user_role',
        'event_type',
        'ip_address',
        'latitude',
        'longitude',
        'location_name',
        'device_browser',
        'user_agent',
        'description',
        'accessed_at',
    ];

    protected $appends = [
        'google_maps_url',
    ];

    public function getGoogleMapsUrlAttribute(): ?string
    {
        if ($this->latitude !== null && $this->longitude !== null) {
            return "https://www.google.com/maps?q={$this->latitude},{$this->longitude}";
        }

        return null;
    }

    protected function casts(): array
    {
        return [
            'accessed_at' => 'datetime',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(
        string $eventType,
        string $description,
        ?User $user = null,
        ?Request $request = null,
        ?string $attemptedLogin = null
    ): self {
        $req = $request ?? request();
        $ua = (string) ($req?->userAgent() ?? 'Unknown');

        $lat = $req?->input('latitude');
        $lng = $req?->input('longitude');
        $locationName = $req?->input('location_name');
        $ip = $req?->ip() ?? '127.0.0.1';

        $hasGps = is_numeric($lat) && is_numeric($lng);
        if ($hasGps && empty($locationName)) {
            $locationName = 'GPS Presisi';
        } elseif (!$hasGps && in_array($eventType, ['login', 'failed_login', 'brute_force_blocked'], true)) {
            $geo = self::resolveIpLocation($ip, $req);
            if ($geo !== null) {
                $lat = $geo['latitude'];
                $lng = $geo['longitude'];
                $locationName = $geo['location_name'];
            }
        }

        $data = [
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? ($attemptedLogin ?: 'Tamu / Tidak Dikenal'),
            'user_email' => $user?->email ?? $attemptedLogin,
            'user_role' => $user?->role ?? '-',
            'event_type' => $eventType,
            'ip_address' => $ip,
            'device_browser' => self::parseUserAgent($ua),
            'user_agent' => $ua,
            'description' => $description,
            'accessed_at' => now(),
        ];

        try {
            if (Schema::hasColumn('access_logs', 'latitude')) {
                $data['latitude'] = is_numeric($lat) ? (float) $lat : null;
                $data['longitude'] = is_numeric($lng) ? (float) $lng : null;
                $data['location_name'] = $locationName;
            }
        } catch (\Throwable) {}

        return self::create($data);
    }

    /**
     * Lacak perkiraan kota/ISP dari IP publik (tanpa popup izin browser) sebagai pelengkap GPS.
     */
    public static function resolveIpLocation(string $ip, ?Request $request = null): ?array
    {
        if (app()->runningUnitTests()) {
            return null;
        }

        $isPublicIp = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
        if (!$isPublicIp) {
            $cfCountry = trim((string) ($request?->header('CF-IPCountry') ?? ''));
            return $cfCountry !== '' ? [
                'latitude' => null,
                'longitude' => null,
                'location_name' => "Negara: {$cfCountry} (IP Lokal)",
            ] : null;
        }

        try {
            return Cache::remember('ip_geo_' . md5($ip), 86400, function () use ($ip, $request) {
                $res = Http::timeout(2)->get("http://ip-api.com/json/{$ip}", [
                    'fields' => 'status,countryCode,regionName,city,isp,lat,lon',
                ]);

                if ($res->successful() && ($res->json('status') === 'success')) {
                    $parts = array_filter([
                        $res->json('city'),
                        $res->json('regionName'),
                        $res->json('countryCode'),
                    ]);
                    $isp = trim((string) ($res->json('isp') ?? ''));
                    $label = implode(', ', $parts);
                    if ($isp !== '') {
                        $label .= " • {$isp}";
                    }

                    return [
                        'latitude' => is_numeric($res->json('lat')) ? (float) $res->json('lat') : null,
                        'longitude' => is_numeric($res->json('lon')) ? (float) $res->json('lon') : null,
                        'location_name' => ($label !== '' ? $label : 'Lokasi IP') . ' (IP)',
                    ];
                }

                $cfCountry = trim((string) ($request?->header('CF-IPCountry') ?? ''));
                return $cfCountry !== '' ? [
                    'latitude' => null,
                    'longitude' => null,
                    'location_name' => "Negara: {$cfCountry} (IP)",
                ] : null;
            });
        } catch (\Throwable) {
            return null;
        }
    }

    public static function parseUserAgent(string $ua): string
    {
        $browser = 'Browser';
        if (str_contains($ua, 'Edg/')) {
            $browser = 'Microsoft Edge';
        } elseif (str_contains($ua, 'Chrome/')) {
            $browser = 'Google Chrome';
        } elseif (str_contains($ua, 'Firefox/')) {
            $browser = 'Mozilla Firefox';
        } elseif (str_contains($ua, 'Safari/') && !str_contains($ua, 'Chrome/')) {
            $browser = 'Apple Safari';
        }

        $os = 'OS';
        if (str_contains($ua, 'Windows')) {
            $os = 'Windows';
        } elseif (str_contains($ua, 'Android')) {
            $os = 'Android Mobile';
        } elseif (str_contains($ua, 'iPhone') || str_contains($ua, 'iPad')) {
            $os = 'iOS Mobile';
        } elseif (str_contains($ua, 'Macintosh')) {
            $os = 'macOS';
        } elseif (str_contains($ua, 'Linux')) {
            $os = 'Linux';
        }

        return "{$browser} • {$os}";
    }
}
