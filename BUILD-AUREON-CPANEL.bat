@echo off
setlocal EnableExtensions
cd /d "%~dp0"
title AUREON - cPanel Production Build

echo ============================================
echo AUREON - PRODUCTION BUILD FOR CPANEL
echo ============================================
echo.

where node >nul 2>nul
if errorlevel 1 (
  echo ERROR: Node.js is not installed or is not in PATH.
  echo Install Node.js 22 LTS or a newer compatible release, then reopen this window.
  goto :failed
)
where npm >nul 2>nul
if errorlevel 1 (
  echo ERROR: npm was not found. Reinstall Node.js with the npm option enabled.
  goto :failed
)

echo Node version:
node -v
echo npm version:
npm -v
echo.

where pnpm >nul 2>nul
if errorlevel 1 (
  echo Installing pnpm 10.34.3 through npm...
  call npm.cmd install --global pnpm@10.34.3
  if errorlevel 1 goto :failed
  set "PATH=%APPDATA%\npm;%PATH%"
  where pnpm >nul 2>nul
  if errorlevel 1 (
    echo ERROR: pnpm was installed but is not available in PATH.
    echo Close this window, reopen it, and run BUILD-AUREON-CPANEL.bat again.
    goto :failed
  )
)

echo Installing locked dependencies...
call pnpm.cmd install --frozen-lockfile
if errorlevel 1 goto :failed

echo.
echo [1/3] TypeScript typecheck...
call pnpm.cmd run typecheck
if errorlevel 1 goto :failed

echo.
echo [2/3] Unicode emoji catalogue test...
call pnpm.cmd run test:emoji
if errorlevel 1 goto :failed

echo.
echo [3/3] Production build and cPanel packaging...
call pnpm.cmd run package:cpanel
if errorlevel 1 goto :failed

echo.
echo ============================================
echo BUILD SUCCESSFUL
echo ============================================
echo Deployment ZIP:
echo %CD%\public\downloads\AUREON-Orbit-cPanel.zip
echo.
echo Upload that DEPLOYMENT ZIP to your cPanel HOME directory,
echo one level above public_html. Do NOT upload this source folder.
echo Keep the existing aureon-private\config.php and uploads.
echo.
pause
exit /b 0

:failed
echo.
echo ============================================
echo BUILD FAILED
echo The error above identifies the failed step.
echo Do not upload the source project ZIP to public_html.
echo ============================================
pause
exit /b 1
