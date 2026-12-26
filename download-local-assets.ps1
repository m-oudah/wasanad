$ErrorActionPreference = 'Stop'

$root = Split-Path -Parent $MyInvocation.MyCommand.Path
$vendorDir = Join-Path $root 'public\vendor'
$fontsDir  = Join-Path $vendorDir 'fonts'

New-Item -ItemType Directory -Force -Path $vendorDir | Out-Null
New-Item -ItemType Directory -Force -Path $fontsDir | Out-Null

Write-Host "1/3 Downloading Tailwind CSS locally..." -ForegroundColor Cyan
Invoke-WebRequest -Uri 'https://cdn.tailwindcss.com' `
    -UserAgent 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36' `
    -OutFile (Join-Path $vendorDir 'tailwindcss.min.js')

Write-Host "2/3 Downloading Cairo Google Font (Arabic + Latin woff2)..." -ForegroundColor Cyan
$cssUrl = 'https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap'
$cssResp = Invoke-WebRequest -Uri $cssUrl `
    -UserAgent 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'
$css = $cssResp.Content

$urlMatches = [regex]::Matches($css, 'https://fonts\.gstatic\.com/[^\)\s''"]+')
$seen = @{}
$idx = 1
foreach ($m in $urlMatches) {
    $u = $m.Value
    if ($seen.ContainsKey($u)) { continue }
    $ext = [System.IO.Path]::GetExtension(($u -split '\?')[0])
    if (-not $ext) { $ext = '.woff2' }
    $fileName = "cairo-$idx$ext"
    $dest = Join-Path $fontsDir $fileName
    Invoke-WebRequest -Uri $u -OutFile $dest
    $seen[$u] = $fileName
    $idx++
}

foreach ($k in $seen.Keys) {
    $css = $css.Replace($k, "./$($seen[$k])")
}

$utf8NoBom = New-Object System.Text.UTF8Encoding($false)
[System.IO.File]::WriteAllText((Join-Path $fontsDir 'cairo.css'), $css, $utf8NoBom)

Write-Host "3/3 Clearing Laravel compiled views..." -ForegroundColor Cyan
Push-Location $root
php artisan view:clear
Pop-Location

Write-Host "Done! Downloaded Tailwind CSS + $($seen.Count) Cairo font files locally. Site now works 100% offline." -ForegroundColor Green
