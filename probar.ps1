# Ejecuta los tests de la red social (usan SQLite en memoria, no tocan tu base de datos)
. (Join-Path $PSScriptRoot "activar-extensiones.ps1")

Push-Location (Join-Path $PSScriptRoot "txoko-laravel")
php artisan test
$resultado = $LASTEXITCODE
Pop-Location
exit $resultado
