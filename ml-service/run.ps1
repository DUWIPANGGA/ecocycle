param(
    [int]$Port = 8001,
    [string]$HostAddress = "0.0.0.0",
    [switch]$Reload
)

$ErrorActionPreference = "Stop"

# Selalu jalankan dari root project (ml-service), agar package "app" bisa diimpor.
$root = Split-Path -Parent $MyInvocation.MyCommand.Path
Set-Location $root

$venvPython = Join-Path $root ".venv\Scripts\python.exe"
if (Test-Path $venvPython) {
    $python = $venvPython
} else {
    $python = "python.exe"
}

$uvicornArgs = @(
    "-m", "uvicorn",
    "app.main:app",
    "--host", $HostAddress,
    "--port", $Port
)
if ($Reload) {
    $uvicornArgs += "--reload"
}

Write-Host "EcoCycle ML Service"
Write-Host "  root   : $root"
Write-Host "  python : $python"
Write-Host "  listen : http://$HostAddress`:$Port"
Write-Host "  docs   : http://127.0.0.1:$Port/docs"
Write-Host ""

& $python @uvicornArgs
