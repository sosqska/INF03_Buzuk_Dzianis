#!/bin/bash
# Instalacja MariaDB i rozszerzenia mysqli (tylko dla GitHub Codespaces)
set -e
sudo apt-get update
sudo apt-get install -y mariadb-server
sudo PHP_INI_DIR=/usr/local/etc/php docker-php-ext-install mysqli
echo "mysqli.default_socket=/run/mysqld/mysqld.sock" | sudo tee /usr/local/etc/php/conf.d/zz-socket.ini
