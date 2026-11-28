@echo off
title LOGISTIK.TOC — Bot WA Khusus Pengingat BAST (1-Arah)
cd /d "%~dp0"

set "NODE_BIN=node"
if exist "%LOCALAPPDATA%\pi-node\current\node.exe" (
    set "NODE_BIN=%LOCALAPPDATA%\pi-node\current\node.exe"
)

if not exist "node_modules" (
    echo [WA-BOT] Memasang paket Node.js pertama kali...
    call npm install
)

echo [WA-BOT] Menggunakan runtime Node: %NODE_BIN%
"%NODE_BIN%" -v
echo [WA-BOT] Menyalakan Bot WhatsApp Khusus Pengingat BAST...
"%NODE_BIN%" index.js
pause
