Write-Host "1. Menyalakan Docker Compose (gateway, auth-service, project-service)..." -ForegroundColor Cyan
docker compose up -d

$ngrokCmd = Get-Command ngrok -ErrorAction SilentlyContinue
if ($ngrokCmd) {
    $ngrokExe = $ngrokCmd.Source
} else {
    $found = Get-ChildItem "$env:LOCALAPPDATA\Microsoft\WinGet\Packages\Ngrok.Ngrok*\ngrok.exe" -ErrorAction SilentlyContinue | Select-Object -First 1
    if ($found) {
        $ngrokExe = $found.FullName
    } else {
        Write-Host "ERROR: ngrok.exe tidak ditemukan. Install dengan: winget install Ngrok.Ngrok" -ForegroundColor Red
        exit 1
    }
}

Write-Host "2. Membuka tunnel permanen ke https://gracie-lacunose-jon.ngrok-free.dev ..." -ForegroundColor Green
Write-Host "   Jangan tutup jendela ini selama website Vercel digunakan." -ForegroundColor Yellow
& $ngrokExe http --domain=gracie-lacunose-jon.ngrok-free.dev 8000
