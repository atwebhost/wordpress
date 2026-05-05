$mysql = Join-Path $PSScriptRoot 'tools/mysql/bin/mysqld.exe'
$config = Join-Path $PSScriptRoot 'tools/mysql/my.ini'

Start-Process -FilePath $mysql -ArgumentList "--defaults-file=`"$config`" --console" -WorkingDirectory $PSScriptRoot -WindowStyle Minimized
