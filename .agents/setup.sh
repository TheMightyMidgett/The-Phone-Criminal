#!/usr/bin/env bash
set -euo pipefail

export DEBIAN_FRONTEND=noninteractive
APT_UPDATED=0

apt_update_once() {
  if [[ "$APT_UPDATED" -eq 0 ]]; then
    sudo apt-get update -qq
    APT_UPDATED=1
  fi
}

# 1. Install MariaDB if not present
if ! command -v mariadbd >/dev/null 2>&1 && ! command -v mysqld >/dev/null 2>&1; then
  apt_update_once
  sudo DEBIAN_FRONTEND=noninteractive apt-get install -y -qq mariadb-server
fi

# 2. Ensure MariaDB service is running
if ! sudo service mariadb status >/dev/null 2>&1; then
  sudo service mariadb start
fi

# 3. Install PHP 7.4 and required extensions (CodeIgniter 2.1.4 is incompatible with PHP 8.x)
REQUIRED_PHP_EXTS=(curl gd intl libxml mbstring mysqli xml xmlreader xmlwriter zip)
NEED_PHP74=0
if ! command -v php7.4 >/dev/null 2>&1; then
  NEED_PHP74=1
else
  LOADED_MODS="$(php7.4 -m 2>/dev/null || true)"
  for ext in "${REQUIRED_PHP_EXTS[@]}"; do
    if ! grep -qx "$ext" <<<"$LOADED_MODS"; then
      NEED_PHP74=1
      break
    fi
  done
fi

if [[ "$NEED_PHP74" -eq 1 ]]; then
  if ! grep -rqE "ondrej/php|packages\.sury\.org/php" /etc/apt/sources.list /etc/apt/sources.list.d/ 2>/dev/null; then
    if ! command -v add-apt-repository >/dev/null 2>&1; then
      apt_update_once
      sudo DEBIAN_FRONTEND=noninteractive apt-get install -y -qq software-properties-common
    fi
    sudo DEBIAN_FRONTEND=noninteractive add-apt-repository -y ppa:ondrej/php
    APT_UPDATED=1
  fi
  apt_update_once
  sudo DEBIAN_FRONTEND=noninteractive apt-get install -y -qq \
    php7.4-cli \
    php7.4-mysql \
    php7.4-mbstring \
    php7.4-curl \
    php7.4-gd \
    php7.4-xml \
    php7.4-zip \
    php7.4-intl
fi

# 4. Ensure writable app directories exist
mkdir -p application/cache application/logs uploads

# 5. Configure database and local root auth matching application/config/database.php
sudo mysql -u root -e "
CREATE DATABASE IF NOT EXISTS ThePhoneCriminal CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER USER 'root'@'localhost' IDENTIFIED VIA mysql_native_password USING PASSWORD('');
CREATE USER IF NOT EXISTS 'root'@'127.0.0.1' IDENTIFIED VIA mysql_native_password USING PASSWORD('');
GRANT ALL PRIVILEGES ON *.* TO 'root'@'127.0.0.1' WITH GRANT OPTION;
FLUSH PRIVILEGES;
"

# 6. Import schema only when database is empty (idempotent)
# FOREIGN_KEY_CHECKS=0 is required because DB/database.sql has orphan rows in gsm_member_fileservices.
TABLE_COUNT="$(mysql -u root -h localhost -N -s -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = 'ThePhoneCriminal';")"
if [[ "${TABLE_COUNT}" -eq 0 ]]; then
  {
    echo "SET FOREIGN_KEY_CHECKS=0;"
    cat DB/database.sql
    echo "SET FOREIGN_KEY_CHECKS=1;"
  } | mysql -u root -h localhost ThePhoneCriminal
fi

echo "Environment ready: $(php7.4 -v | head -n 1), MariaDB tables in ThePhoneCriminal: $(mysql -u root -h localhost -N -s -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = 'ThePhoneCriminal';")"
