$ErrorActionPreference = "Continue"
$RepoDir = Split-Path -Parent $PSScriptRoot
$PhpExe = "C:\xampp\php\php.exe"

Set-Location $RepoDir
Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "  LOGISTIK.TOC AUTO-GIT-PUSH WATCHER (SAFE MODE)          " -ForegroundColor Cyan
Write-Host "  Folder : $RepoDir" -ForegroundColor Gray
Write-Host "  Target : origin main (Debounce 10 detik + Cek PHP -l)   " -ForegroundColor Gray
Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host ""

while ($true) {
    Start-Sleep -Seconds 5

    $status = git status --porcelain
    if (-not [string]::IsNullOrWhiteSpace($status)) {
        Write-Host "[$(Get-Date -Format 'HH:mm:ss')] Perubahan terdeteksi, menunggu 10 detik (debounce)..." -ForegroundColor Yellow
        Start-Sleep -Seconds 10

        # Cek ulang jika masih ada file yang berubah
        $status2 = git status --porcelain
        if ([string]::IsNullOrWhiteSpace($status2)) {
            continue
        }

        # Validasi syntax PHP untuk file .php yang diubah/ditambah agar server live tidak error
        $phpHasError = $false
        if (Test-Path $PhpExe) {
            $changedFiles = git status --porcelain | ForEach-Object { $_.Substring(3).Trim().Trim('"') }
            foreach ($file in $changedFiles) {
                if ($file -match '\.php$' -and (Test-Path $file)) {
                    $lintOutput = & $PhpExe -l $file 2>&1
                    if ($LASTEXITCODE -ne 0) {
                        Write-Host "[$(Get-Date -Format 'HH:mm:ss')] DITAHAN: Ada syntax error di $file" -ForegroundColor Red
                        Write-Host "   $lintOutput" -ForegroundColor DarkRed
                        $phpHasError = $true
                    }
                }
            }
        }

        if ($phpHasError) {
            Write-Host "[$(Get-Date -Format 'HH:mm:ss')] Menunggu kode diperbaiki sebelum auto-push..." -ForegroundColor Yellow
            continue
        }

        $timestamp = Get-Date -Format "yyyy-MM-dd HH:mm:ss"
        Write-Host "[$(Get-Date -Format 'HH:mm:ss')] Mengirim perubahan ke GitHub (origin main)..." -ForegroundColor Green

        git add -A
        git commit -m "chore(auto): sync changes $timestamp" | Out-Null
        git push origin main

        if ($LASTEXITCODE -eq 0) {
            Write-Host "[$(Get-Date -Format 'HH:mm:ss')] BERHASIL PUSH! Proxmox akan auto-update dalam <= 1 menit." -ForegroundColor Green
        } else {
            Write-Host "[$(Get-Date -Format 'HH:mm:ss')] Gagal push ke GitHub, akan dicoba ulang..." -ForegroundColor Red
        }
        Write-Host ""
    }
}
