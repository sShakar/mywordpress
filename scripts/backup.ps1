# backs up the database and wp-content to C:\xampp\backups

$date = Get-Date -Format 'yyyy-MM-dd_HHmm'
$folder = "C:\xampp\backups\mywordpress-$date"
New-Item -ItemType Directory -Path $folder | Out-Null

& C:\xampp\mysql\bin\mysqldump.exe -u root mywordpress --result-file="$folder\database.sql"
Compress-Archive -Path C:\xampp\htdocs\mywordpress\wp-content -DestinationPath "$folder\wp-content.zip"

Write-Host "Backup saved to $folder"
