#!/bin/bash
# Instala el laboratorio de SQL injection en Ubuntu Server (22.04 / 24.04).
# Uso (desde el repositorio ya clonado):  sudo bash scripts/instalar.sh
set -euo pipefail

if [ "$(id -u)" -ne 0 ]; then
    echo "Ejecuta el script con sudo." >&2
    exit 1
fi

# Carpeta raíz del repositorio (la carpeta padre de scripts/)
REPO_DIR="$(cd "$(dirname "$0")/.." && pwd)"
WEB_DIR=/var/www/html

echo "==> 1. Instalando Apache, PHP y MariaDB"
export DEBIAN_FRONTEND=noninteractive
apt-get update -y
apt-get install -y apache2 php libapache2-mod-php php-mysql mariadb-server
systemctl enable --now apache2 mariadb

echo "==> 2. Creando la base de datos"
mysql < "$REPO_DIR/sql/db.sql"

echo "==> 3. Copiando la web a $WEB_DIR"
rm -f "$WEB_DIR/index.html"            # página por defecto de Apache
cp -r "$REPO_DIR/web/." "$WEB_DIR/"

echo "==> 4. Asignando propietario y permisos"
chown -R www-data:www-data "$WEB_DIR"
find "$WEB_DIR" -type d -exec chmod 755 {} \;
find "$WEB_DIR" -type f -exec chmod 644 {} \;

systemctl restart apache2
echo "==> Listo: http://<IP-o-DNS-del-servidor>/"
