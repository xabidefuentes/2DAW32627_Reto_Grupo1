$necesarias = "zip", "fileinfo", "mbstring", "pdo_mysql", "gd", "pdo_sqlite", "sqlite3"
$cargadas = php -m 2>$null

if ($necesarias | Where-Object { $cargadas -notcontains $_ }) {
    $linea = php --ini 2>$null | Select-String "Loaded Configuration File"
    $iniOriginal = ([string]$linea -replace '^.*?File:\s*', '').Trim().Trim([char]34)
    $dirIni = Join-Path $env:TEMP "txoko-php"
    New-Item -ItemType Directory -Force $dirIni | Out-Null

    $ini = Get-Content $iniOriginal
    foreach ($e in $necesarias) { $ini = $ini -replace "^;\s*extension=$e\s*$", "extension=$e" }
    $ini = $ini -replace '^;?\s*extension_dir\s*=.*ext.*$', ('extension_dir="' + (Join-Path (Split-Path $iniOriginal) "ext").Replace('\', '/') + '"')
    $vistas = @{}
    $ini = $ini | Where-Object {
        if ($_ -match '^\s*extension=(\w+)\s*$') {
            if ($vistas[$Matches[1]]) { return $false }
            $vistas[$Matches[1]] = $true
        }
        return $true
    }
    Set-Content (Join-Path $dirIni "php.ini") $ini

    $env:PHPRC = $dirIni
    Write-Host "Extensiones de PHP activadas solo para esta ventana (php.ini original sin tocar)"
}
