@echo off
chcp 65001 >nul
set "ROOT=%~dp0"
set "PYTHON=C:\Users\smtp1\.cache\codex-runtimes\codex-primary-runtime\dependencies\python\python.exe"
set "PYTHONDONTWRITEBYTECODE=1"
set "PYTHONUNBUFFERED=1"

if not defined GEMINI_API_KEY (
  echo GEMINI_API_KEY is not set.
  set /p "GEMINI_API_KEY=Enter Gemini API Key: "
)
if not defined WP_BASE_URL (
  echo WP_BASE_URL is not set. Example: https://example.com
  set /p "WP_BASE_URL=Enter WordPress URL: "
)
if not defined WP_USERNAME (
  echo WP_USERNAME is not set.
  set /p "WP_USERNAME=Enter WordPress username: "
)
if not defined WP_APP_PASSWORD (
  echo WP_APP_PASSWORD is not set.
  set /p "WP_APP_PASSWORD=Enter WordPress application password: "
)

if not defined GEMINI_API_KEY goto missing
if not defined WP_BASE_URL goto missing
if not defined WP_USERNAME goto missing
if not defined WP_APP_PASSWORD goto missing
goto run

:missing
echo Required value is empty. Stopping.
pause
exit /b 1

:run
echo [AC3] Image upload ^> Gemini generation ^> WordPress draft upload.
echo Input: %ROOT%pages.csv
echo Output: %ROOT%results
echo Updated CSV: %ROOT%pages.csv
echo.

cd /d "%ROOT%engine"
"%PYTHON%" -u -B -m ac3gen.cli publish --input "%ROOT%pages.csv" --out "%ROOT%results" --config "%ROOT%engine\config.json" --provider gemini

echo.
echo Done. Check WordPress drafts and pages.csv.
pause
