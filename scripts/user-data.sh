#!/bin/bash
# Datos de usuario (User data) para una EC2 con Ubuntu Server 22.04 / 24.04.
# Pégalo en "Advanced details > User data" al lanzar la instancia.
# Cambia REPO_URL por la URL de tu repositorio (debe ser público o la clonación fallará).
# El resultado se puede revisar en la instancia con: sudo cat /var/log/cloud-init-output.log
set -euxo pipefail

REPO_URL="https://github.com/IES-CAMP-DE-MORVEDRE/hello-cloud-dynamic.git"
REPO_DIR=/opt/hello-cloud-dynamic
WEB_DIR=/var/www/html
export DEBIAN_FRONTEND=noninteractive

# 1. Instalación de los programas
apt-get update -y
apt-get install -y git apache2 php libapache2-mod-php php-mysql mariadb-server
systemctl enable --now apache2 mariadb

# 2. Clonado del repositorio
rm -rf "$REPO_DIR"
git clone "$REPO_URL" "$REPO_DIR"

# 3. Creación de la base de datos (tabla usuarios + usuario labuser)
mysql < "$REPO_DIR/sql/db.sql"

# 4. Copia de los ficheros a /var/www/html
rm -f "$WEB_DIR/index.html"
cp -r "$REPO_DIR/web/." "$WEB_DIR/"

# 5. Propietario y permisos de las carpetas
chown -R www-data:www-data "$WEB_DIR"
find "$WEB_DIR" -type d -exec chmod 755 {} \;
find "$WEB_DIR" -type f -exec chmod 644 {} \;

systemctl restart apache2