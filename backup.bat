@echo off
set BACKUP_DIR=C:\xampp\htdocs\bar-management\backups
set DB_NAME=bar_management
set DB_USER=root
set DB_PASS=
set DATE=%date:~6,4%%date:~3,2%%date:~0,2%

if not exist "%BACKUP_DIR%" mkdir "%BACKUP_DIR%"

"C:\xampp\mysql\bin\mysqldump" -u %DB_USER% %DB_NAME% > "%BACKUP_DIR%\backup_%DATE%.sql"

echo Backup créé : backup_%DATE%.sql