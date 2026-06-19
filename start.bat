@echo off
title Joyeria Indalicio - Random Forest
color 0A

echo ============================================================
echo    JOYERIA INDALICIO - SISTEMA COMPLETO
echo    Random Forest REAL con scikit-learn
echo ============================================================
echo.

echo [1/3] Iniciando servidor Python (Random Forest)...
start "Servidor Python" /MIN cmd /c "cd /d C:\xampp\htdocs\Sistema-Joyeria && python ml_server.py"
echo       Esperando servidor Python...
timeout /t 10 /nobreak > nul

echo [2/3] Verificando servidor Python...
curl.exe http://localhost:5000/health > nul 2>&1
if errorlevel 1 (
    echo       ERROR: Servidor Python no responde
    echo       Abriendo ventana manual de Python...
    start cmd /k "cd /d C:\xampp\htdocs\Sistema-Joyeria && python ml_server.py"
    timeout /t 5 /nobreak > nul
) else (
    echo       Servidor Python OK
)

echo.
echo [3/3] Iniciando Laravel...
echo.
echo ============================================================
echo    Abrir navegador en: http://localhost:8000
echo    API ML en: http://localhost:5000
echo ============================================================
echo.

php artisan serve

pause