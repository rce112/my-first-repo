@echo off
chcp 65001 >nul
set "ROOT=%~dp0"
set "PYTHON=C:\Users\smtp1\.cache\codex-runtimes\codex-primary-runtime\dependencies\python\python.exe"
set "PYTHONDONTWRITEBYTECODE=1"

if not defined GEMINI_API_KEY goto ask_key
goto run

:ask_key
echo GEMINI_API_KEY is not set.
set /p "GEMINI_API_KEY=Enter Gemini API Key: "
if not defined GEMINI_API_KEY (
  echo API Key is empty. Stopping.
  pause
  exit /b 1
)

:run

echo [AC3] Generating HTML with Gemini.
echo Input: %ROOT%pages.csv
echo Output: %ROOT%results\html
echo.

cd /d "%ROOT%engine"
"%PYTHON%" -B -m ac3gen.cli generate --input "%ROOT%pages.csv" --out "%ROOT%results" --config "%ROOT%engine\config.json" --provider gemini

echo.
echo Done. Check the results\html folder.
pause
