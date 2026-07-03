@echo off
chcp 65001 >nul
set "ROOT=%~dp0"
set "PYTHON=C:\Users\smtp1\.cache\codex-runtimes\codex-primary-runtime\dependencies\python\python.exe"
set "PYTHONDONTWRITEBYTECODE=1"
set "PYTHONUNBUFFERED=1"
set "UPLOAD_FLAG="

if defined WP_BASE_URL if defined WP_USERNAME if defined WP_APP_PASSWORD set "UPLOAD_FLAG=--upload"

echo [AC3] Preparing page images.
echo Input: %ROOT%pages.csv
echo Output CSV: %ROOT%pages.csv
if defined UPLOAD_FLAG (
  echo WordPress media upload: enabled
) else (
  echo WordPress media upload: skipped - WP_BASE_URL/WP_USERNAME/WP_APP_PASSWORD not set
)
echo.

cd /d "%ROOT%engine"
"%PYTHON%" -u -B -m ac3gen.cli images --input "%ROOT%pages.csv" --out "%ROOT%results" --config "%ROOT%engine\config.json" %UPLOAD_FLAG%

echo.
echo Done. If upload was enabled, run 2_Gemini생성.bat next.
pause
