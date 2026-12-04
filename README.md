# Laboratorio: SQL injection y AWS WAF

Web de la asignatura **Introducción a la Nube Pública** (IES Camp de Morvedre) con dos páginas **vulnerables a propósito** a SQL injection: la *Intranet* y el *Directorio*. Sirve para comprobar cómo AWS WAF bloquea estos ataques.

## Estructura del repositorio

```
hello-cloud-dynamic/
├── README.md
├── .gitignore
├── web/                    → se copia a /var/www/html
│   ├── index.html, presencial.html, semipresencial.html, contacto.html
│   ├── login.php           → Intranet: login vulnerable (POST)
│   ├── buscar.php          → Directorio: buscador vulnerable (GET ?q=)
│   ├── cabecera.php, pie.php
│   ├── config.php          → conexión a la BD
│   └── assets/ (css, images)
├── sql/
│   └── db.sql              → BD labsqli, tabla usuarios y usuario MySQL labuser (solo SELECT)
└── scripts/
    ├── instalar.sh         → instalación manual en Ubuntu
    └── user-data.sh        → datos de usuario para la EC2
```

## 1. Despliegue en EC2 (Ubuntu)

### 1.1 Lanzar la instancia con datos de usuario

Al lanzar la instancia hay que pegar en los datos de usuario el script siguiente (es el mismo que `scripts/user-data.sh`):

```bash
#!/bin/bash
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
```

### 1.2 Comprobar la instalación

- Navegador: `http://<IP-pública>/`
- Si algo falla, entra por SSH y revisa el log de cloud-init:

```bash
sudo cat /var/log/cloud-init-output.log
```

### 1.3 Instalación manual (alternativa)

En una máquina Ubuntu ya creada:

```bash
sudo apt-get update && sudo apt-get install -y git
git clone https://github.com/IES-CAMP-DE-MORVEDRE/hello-cloud-dynamic.git
cd hello-cloud-dynamic
sudo bash scripts/instalar.sh
```

### 1.4 Poner un Application Load Balancer delante

AWS WAF **no se asocia directamente a una EC2**. Hay que usar un **Application Load Balancer** (o CloudFront, API Gateway, App Runner, Cognito o Verified Access).

1. Crea un *Target Group* (HTTP:80, health check `/index.html`) y registra la instancia.
2. Crea un ALB público (mínimo 2 subredes en zonas de disponibilidad distintas) con listener HTTP:80 → target group.
3. Security Group de la EC2: permitir 80 **solo desde el SG del ALB**. SG del ALB: 80 solo desde la IP del centro.
4. Accede por el DNS del ALB.

## 2. Fase de ataque (sin WAF)

Cada página muestra la consulta SQL que se ejecuta, para que se vea el efecto de la inyección.

**Intranet (`login.php`)** – saltarse la autenticación:
- Usuario: `admin' -- ` (con espacio al final) y cualquier contraseña
- Usuario: `' OR '1'='1' -- ` → entra como el primer usuario de la tabla

**Directorio (`buscar.php`)**:
- `' OR 1=1 -- ` → lista todos los usuarios
- `'` → provoca un error SQL visible (fuga de información)
- `' UNION SELECT usuario, password, rol FROM usuarios -- ` → extrae las contraseñas
- Reto: encontrar la contraseña que contiene `FLAG{...}`

## 3. Fase de defensa (con WAF)

1. Consola → **WAF & Shield** → *Create web ACL*.
2. Tipo de recurso: *Regional resources*, misma región que el ALB. Asociar el ALB.
3. Añadir reglas → *AWS managed rule groups*:
   - **SQL database** (`AWSManagedRulesSQLiRuleSet`)
   - Opcional: **Core rule set** (`AWSManagedRulesCommonRuleSet`)
4. Acción por defecto: *Allow*.
5. Crear y esperar ~1 min.

Repetir los ataques: ahora deberían devolver **403 Forbidden**.

### Ejercicios extra
- Poner primero las reglas en modo **Count** (*Override to count*), lanzar ataques y revisar en *Sampled requests* qué regla habría saltado. Después pasar a **Block**.
- Crear una **regla propia** con la sentencia *SQL injection match* que inspeccione solo el parámetro `q` de la query string, con transformaciones `URL_DECODE` y `LOWERCASE`.
- Activar el **logging** del Web ACL hacia CloudWatch Logs y localizar los ataques bloqueados.
- Añadir una regla **rate-based** que bloquee IPs con más de 100 peticiones en 5 min.
- Reflexión: ¿el WAF corrige la vulnerabilidad? Reescribir `buscar.php` con **consultas preparadas** (`mysqli_prepare` + `bind_param`) y comprobar que, incluso sin WAF, el ataque ya no funciona.

