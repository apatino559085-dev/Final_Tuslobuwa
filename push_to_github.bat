@echo off
title Push Project to GitHub - Final Tuslobuwa
color 0B
echo ===================================================
echo     Pushing Project to Final_Tuslobuwa GitHub
echo ===================================================
echo.
echo Please select your connection type:
echo [1] SSH (git@github.com:apatino559085-dev/Final_Tuslobuwa.git)
echo     - Recommended if you already have SSH keys set up on your machine.
echo.
echo [2] HTTPS (https://github.com/apatino559085-dev/Final_Tuslobuwa.git)
echo     - Uses standard web login (may prompt for GitHub username/token).
echo.
set /p conn_choice="Enter choice (1 or 2, default is 1): "

if "%conn_choice%"=="2" (
    set repo_url=https://github.com/apatino559085-dev/Final_Tuslobuwa.git
) else (
    set repo_url=git@github.com:apatino559085-dev/Final_Tuslobuwa.git
)

echo.
echo [1/4] Checking and updating git remote...
git remote get-url origin >nul 2>&1
if %errorlevel% equ 0 (
    echo Remote 'origin' already exists. Updating its URL...
    git remote set-url origin %repo_url%
) else (
    echo Remote 'origin' does not exist. Adding it...
    git remote add origin %repo_url%
)
echo Remote URL set to: %repo_url%
echo.

echo [2/4] Staging files...
git add .
echo Files staged successfully.
echo.

echo [3/4] Committing changes...
git commit -m "push: update and sync project to Final_Tuslobuwa"
echo.

echo [4/4] Pushing to main branch on GitHub...
git branch -M main
git push -u origin main
if %errorlevel% neq 0 (
    echo.
    echo [ERROR] Push failed. If the repository is brand new and empty, or if it has existing commits,
    echo we might need to force push or pull first.
    echo.
    set /p force_choice="Would you like to force push (git push -u origin main --force)? [y/N]: "
    if /i "%force_choice%"=="y" (
        echo Force pushing...
        git push -u origin main --force
    )
)
echo.
echo ===================================================
echo                 Sync Completed!
echo ===================================================
pause
