@echo off
chcp 65001 >nul
set "ROOT=%~dp0"
set "PYTHON=C:\Users\smtp1\.cache\codex-runtimes\codex-primary-runtime\dependencies\python\python.exe"
set "PYTHONDONTWRITEBYTECODE=1"
set "INPUT=%ROOT%pages.csv"

echo [AC3] Generating test HTML.
echo Input: %INPUT%
echo Output: %ROOT%results\html
echo.

cd /d "%ROOT%engine"
"%PYTHON%" -B -m ac3gen.cli generate --input "%INPUT%" --out "%ROOT%results" --config "%ROOT%engine\config.json" --provider dry-run

echo.
echo Done. Check the results\html folder.
pause
