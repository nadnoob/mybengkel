@echo off
cd \xampp\htdocs\mybengkel

echo --- MENGHANCURKAN HISTORY GIT SEBELUMNYA ---
rmdir /S /Q .git

echo --- MEMULAI GIT BARU DARI NOL ---
git init
git add .
git commit -m "First clean commit"

echo --- SETUP REMOTE DAN PUSH ---
git branch -M main
git remote add origin https://github.com/nadnoob/mybengkel.git
git push -u origin main -f

echo.
echo --- SELESAI ---
pause
