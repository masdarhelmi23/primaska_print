@echo off
title START SISTEM PRIMASKA - HELMI 220101024
color 0b

echo ============================================================
echo      SISTEM PRIMASKA DIGITAL PRINTING 
echo ============================================================
echo.

echo [1/3] Sedang menjalankan Laravel (Aplikasi Utama)...
start "SERVER LARAVEL - PRIMASKA" cmd /k "cd /d C:\primaska_print\primaska-app && php artisan serve"

timeout /t 3 >nul

echo [2/3] Sedang menjalankan Node.js (WA Gateway)...
start "GATEWAY WHATSAPP - PRIMASKA" cmd /k "cd /d C:\primaska_print\wa-gateway && node app.js"

timeout /t 3 >nul

echo [3/3] Sedang menjalankan Ngrok (Akses Online)...
:: Menjalankan Ngrok dari folder C:\primaska_print
start "NGROK - AKSES ONLINE" cmd /k "cd /d C:\primaska_print && ngrok http 8000"

echo.
echo ------------------------------------------------------------
echo SEMUA SERVER SEDANG BERJALAN!
echo 1. Laravel  : http://localhost:8000
echo 2. WA Gateway : Port 3000
echo 3. Ngrok    : Cek URL di jendela NGROK yang terbuka
echo ------------------------------------------------------------
echo.
echo Pastikan koneksi internet stabil untuk Ngrok.
echo Jangan tutup jendela CMD yang baru terbuka selama demo/kerja.
echo.
pause