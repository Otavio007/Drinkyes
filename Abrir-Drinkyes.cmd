@echo off
setlocal
cd /d "%~dp0"
set "PHP_EXE=php.exe"
where php.exe >nul 2>&1
if errorlevel 1 (
    for /d %%D in ("C:\laragon\bin\php\php-*") do if exist "%%D\php.exe" set "PHP_EXE=%%D\php.exe"
)
echo Drinkyes - mantenha esta janela aberta durante a visualizacao.
echo Para encerrar, pressione Ctrl+C.
start "" /b powershell.exe -NoProfile -Command "foreach ($i in 1..15) { try { $r = Invoke-WebRequest -UseBasicParsing -Uri 'http://127.0.0.1:8092/' -TimeoutSec 2; if ($r.Content -match 'Drinkyes') { Start-Process 'http://127.0.0.1:8092/'; exit } } catch {} Start-Sleep -Milliseconds 400 }"
"%PHP_EXE%" -S 127.0.0.1:8092 -t public public/router.php
if errorlevel 1 pause
