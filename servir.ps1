param([int]$Puerto = 8000)

. (Join-Path $PSScriptRoot "activar-extensiones.ps1")

Set-Location (Join-Path $PSScriptRoot "txoko-laravel\public")
Write-Host "Txoko en http://localhost:$Puerto  (Ctrl+C para parar)"
php -d opcache.enable=0 -S "127.0.0.1:$Puerto" ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
