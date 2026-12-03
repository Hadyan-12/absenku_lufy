@echo off
title Server Sekolah Absenku (Anti-Sleep Aktif)
color 0A

echo ========================================================
echo   SEKOLAH ABSENKU - SERVER LOKAL ANTI-SLEEP AKTIF
echo ========================================================
echo.

powercfg /change standby-timeout-ac 0 >nul 2>&1
powercfg /change standby-timeout-dc 0 >nul 2>&1

echo Alamat IP Laptop Aktif Saat Ini:
powershell -NoProfile -Command "Get-NetIPAddress -AddressFamily IPv4 | Where-Object { $_.InterfaceAlias -notmatch 'Loopback' -and $_.IPAddress -notlike '169.254.*' } | ForEach-Object { Write-Host ('  -> http://' + $_.IPAddress + ':8000  (' + $_.InterfaceAlias + ')') -ForegroundColor Cyan }"
echo.
echo [INFO] Laptop tidak akan masuk mode Sleep selama jendela ini terbuka.
echo [INFO] Tekan Ctrl + C jika ingin menghentikan server.
echo ========================================================
echo.

powershell -NoProfile -ExecutionPolicy Bypass -Command ^
  "$code = '[DllImport(\"kernel32.dll\")] public static extern uint SetThreadExecutionState(uint esFlags);'; " ^
  "$ste = Add-Type -MemberDefinition $code -Name 'PowerState' -Namespace 'Win32' -PassThru; " ^
  "$ste::SetThreadExecutionState(0x80000001) | Out-Null; " ^
  "php artisan serve --host=0.0.0.0 --port=8000"

pause