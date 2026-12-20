@echo off
cd /d "%~dp0"
powershell.exe -NoProfile -Command "$s=Read-Host 'Enter cloud database password (hidden)' -AsSecureString; $env:CC_MIGRATION_PASSWORD=([System.Net.NetworkCredential]::new('',$s)).Password; & 'C:/xampp/php/php.exe' './Transfer.php'"
pause
