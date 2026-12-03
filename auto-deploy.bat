@echo off
title Auto Prepare Deploy - Sekolah Absenku
echo ==========================================
echo   MEMPERSIAPKAN FILE DEPLOY INFINITYFREE
echo ==========================================

echo [1/4] Membersihkan cache lokal Laravel...
call php artisan optimize:clear

echo [2/4] Memastikan folder storage wajib tersedia...
if not exist "storage\framework\cache\data" mkdir "storage\framework\cache\data"
if not exist "storage\framework\sessions" mkdir "storage\framework\sessions"
if not exist "storage\framework\views" mkdir "storage\framework\views"
if not exist "storage\app\public" mkdir "storage\app\public"

echo [3/4] Mengoptimalkan paket vendor (production)...
call composer install --optimize-autoloader --no-dev

echo [4/4] Membungkus project.zip dan vendor.zip...
if exist "project.zip" del /f /q "project.zip"
if exist "vendor.zip" del /f /q "vendor.zip"

powershell -NoProfile -Command "$items = Get-ChildItem -Force | Where-Object { $_.Name -notin @('vendor','node_modules','.git','.env','project.zip','vendor.zip','auto-deploy.bat') }; Compress-Archive -Path $items.FullName -DestinationPath 'project.zip' -Force"
powershell -NoProfile -Command "Compress-Archive -Path 'vendor' -DestinationPath 'vendor.zip' -Force"

echo ==========================================
echo   SELESAI! File project.zip & vendor.zip
echo   siap diunggah ke htdocs InfinityFree.
echo ==========================================
pause