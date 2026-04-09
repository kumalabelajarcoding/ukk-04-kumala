@echo off
title SiPerpus - Database Setup
cd /d c:\laragon\www\paket4
echo ============================================
echo  SiPerpus - Running Database Migrations
echo ============================================
echo.
c:\laragon\bin\php\php-8.3.16-Win32-vs16-x64\php.exe artisan migrate:fresh --seed --force
echo.
if %ERRORLEVEL% EQU 0 (
    echo ============================================
    echo  SUCCESS! Database setup complete.
    echo ============================================
    echo.
    echo  Admin Login  : admin@perpus.com / admin123
    echo  Siswa Login  : budi@siswa.com   / siswa123
    echo  App URL      : http://localhost/paket4/public
    echo ============================================
) else (
    echo ERROR! Migration failed. Check the output above.
)
echo.
pause
