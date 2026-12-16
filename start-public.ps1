Write-Host "1. Menyalakan Docker Compose (gateway, auth-service, project-service)..." -ForegroundColor Cyan
docker compose up -d

Write-Host "2. Membuka tunnel permanen ke https://gracie-lacunose-jon.ngrok-free.dev ..." -ForegroundColor Green
Write-Host "   Jangan tutup jendela ini selama website Vercel digunakan." -ForegroundColor Yellow
ngrok http 8000 --url=gracie-lacunose-jon.ngrok-free.dev
