$mysqlAdmin = Join-Path $PSScriptRoot 'tools/mysql/bin/mysqladmin.exe'

& $mysqlAdmin -h 127.0.0.1 -P 3306 -u root shutdown
