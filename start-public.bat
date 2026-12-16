@echo off
echo 1. Menyalakan Docker Compose (gateway, auth-service, project-service)...
docker compose up -d

echo 2. Membuka tunnel permanen ke https://gracie-lacunose-jon.ngrok-free.dev ...
echo    Jangan tutup jendela ini selama website Vercel digunakan.
"%LOCALAPPDATA%\Microsoft\WinGet\Packages\Ngrok.Ngrok_Microsoft.Winget.Source_8wekyb3d8bbwe\ngrok.exe" http --domain=gracie-lacunose-jon.ngrok-free.dev 8000
