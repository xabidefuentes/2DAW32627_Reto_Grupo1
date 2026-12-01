param(
    [string]$Usuario = "root",
    [string]$Password = "",
    [string]$BaseDatos = "txoko"
)

$ErrorActionPreference = "Continue"
$raiz = $PSScriptRoot
$laravel = Join-Path $raiz "txoko-laravel"

$mysql = (Get-Command mysql -ErrorAction SilentlyContinue).Source
if (-not $mysql) {
    $mysql = Get-ChildItem "C:\wamp64\bin\mysql", "C:\xampp\mysql\bin" -Recurse -Filter mysql.exe -ErrorAction SilentlyContinue |
        Select-Object -First 1 -ExpandProperty FullName
}
if (-not $mysql) { throw "No encuentro mysql.exe. Arranca WAMP/XAMPP o añade MySQL al PATH." }

. (Join-Path $raiz "activar-extensiones.ps1")

$auth = @("-u$Usuario")
if ($Password -ne "") { $auth += "-p$Password" }

Write-Host "1/6 Creando la base de datos $BaseDatos"
& $mysql @auth -e "CREATE DATABASE IF NOT EXISTS $BaseDatos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if ($LASTEXITCODE -ne 0) { throw "No se pudo conectar a MySQL. Revisa usuario y contraseña (-Usuario, -Password)." }

Set-Location $laravel

Write-Host "2/6 Configurando .env"
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
$env = Get-Content .env -Raw
$env = $env -replace '(?m)^DB_DATABASE=.*', "DB_DATABASE=$BaseDatos"
$env = $env -replace '(?m)^DB_USERNAME=.*', "DB_USERNAME=$Usuario"
$env = $env -replace '(?m)^DB_PASSWORD=.*', "DB_PASSWORD=$Password"
Set-Content .env $env -NoNewline

Write-Host "3/6 Instalando dependencias"
if (-not (Test-Path vendor)) { composer install --no-interaction }
if (-not (Select-String -Path .env -Pattern '^APP_KEY=base64' -Quiet)) { php artisan key:generate --force }

Write-Host "4/6 Creando tablas de la red social y usuarios de prueba (borra los datos anteriores)"
php artisan migrate:fresh --seed --force

Write-Host "5/6 Creando tablas del Rastro"
Get-Content (Join-Path $raiz "bd\rastro.sql") -Raw | & $mysql @auth
if ($LASTEXITCODE -ne 0) { throw "Error al ejecutar bd\rastro.sql" }

Write-Host "6/6 Enlazando carpeta de imágenes"
if (-not (Test-Path public\storage)) { php artisan storage:link }

Write-Host ""
Set-Location $raiz
Write-Host "Listo. Arranca con:  .\servir.ps1   ->  http://localhost:8000"
Write-Host "Usuarios de prueba: admin@txoko.test, ane@txoko.test, iker@txoko.test (contraseña txoko1234)"
