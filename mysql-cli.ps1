$mysql = Join-Path $PSScriptRoot 'tools/mysql/bin/mysql.exe'

& $mysql -h 127.0.0.1 -P 3306 -u wordpress -pwordpress wordpress
