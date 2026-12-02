# Copia la hoja de estilos y las fuentes de la red social al Rastro.
# Edita siempre los originales en txoko-laravel\public y ejecuta este script despues.
$origen = Join-Path $PSScriptRoot "txoko-laravel\public"
$destino = Join-Path $PSScriptRoot "txoko-rastro\src\main\webapp"

Copy-Item (Join-Path $origen "css\txoko.css") (Join-Path $destino "css\txoko.css") -Force
New-Item -ItemType Directory -Force (Join-Path $destino "fonts") | Out-Null
Copy-Item (Join-Path $origen "fonts\*") (Join-Path $destino "fonts") -Force
Write-Host "Estilos y fuentes copiados al Rastro."
