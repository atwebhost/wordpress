# WordPress projekts

Lokāls WordPress projekts ar Docker, MySQL un phpMyAdmin.

## Palaišana

### Ar lokālo PHP un MySQL

PHP serveris:

```powershell
C:\php\php.exe -S 127.0.0.1:8000 -t C:\Users\PC\Documents\Wordpress
```

MySQL serveris:

```powershell
.\start-mysql.ps1
```

MySQL pieslēgums WordPress vajadzībām:

- Host: `127.0.0.1`
- Port: `3306`
- Database: `wordpress`
- User: `wordpress`
- Password: `wordpress`

MySQL CLI:

```powershell
.\mysql-cli.ps1
```

MySQL apturēšana:

```powershell
.\stop-mysql.ps1
```

### Ar Docker

1. Uzstādi Docker Desktop, ja tas vēl nav pieejams.
2. Pārskati `.env` failu un nomaini paroles, ja projekts netiek lietots tikai lokāli.
3. Palaid projektu:

```powershell
docker compose up -d
```

WordPress būs pieejams:

- http://localhost:8080
- phpMyAdmin: http://localhost:8081

## Apturēšana

```powershell
docker compose down
```

Lai dzēstu arī datubāzes un WordPress saglabātos Docker datus:

```powershell
docker compose down -v
```

## Projekta struktūra

- `docker-compose.yml` - WordPress, MySQL un phpMyAdmin servisi.
- `.env` - lokālās vides iestatījumi.
- `wp-content/themes/starter-theme` - sākuma tēma.
- `wp-content/plugins` - vieta pielāgotiem spraudņiem.
- `wp-content/uploads` - WordPress augšupielādes, netiek liktas Git.

## Git un GitHub

Šajā datorā vispirms vajag uzstādīt Git:

https://git-scm.com/download/win

Pēc tam projekta mapē:

```powershell
git init
git add .
git commit -m "Initial WordPress project"
git branch -M main
git remote add origin https://github.com/USERNAME/REPOSITORY.git
git push -u origin main
```

Svarīgi: `wp-config.php`, `.env`, `tools/mysql-data`, `wp-content/uploads` un lejupielādes faili nav jāliek Git.

## Webserveris

Lokālais PHP serveris der izstrādei, bet publiskai lapai vajag hostingu vai serveri ar:

- PHP 8.1 vai jaunāku
- MySQL 8 vai MariaDB
- Apache ar `mod_rewrite` vai Nginx ar WordPress rewrite noteikumiem
- domēnu un SSL sertifikātu

Apache serverim šajā projektā jau ir `.htaccess` WordPress permalinkiem.
