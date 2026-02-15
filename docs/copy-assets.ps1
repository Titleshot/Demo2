# Copy game images and videos from assets/games to docs/assets/games
# Run this before deploying to GitHub Pages: .\copy-assets.ps1

$src = Join-Path $PSScriptRoot "..\assets\games"
$dest = Join-Path $PSScriptRoot "assets\games"

if (-not (Test-Path $src)) {
    Write-Host "Source folder not found: $src"
    exit 1
}

New-Item -ItemType Directory -Path $dest -Force | Out-Null
Copy-Item -Path "$src\*" -Destination $dest -Recurse -Force
Write-Host "Copied assets from assets/games to docs/assets/games"
