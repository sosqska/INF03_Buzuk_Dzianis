#!/bin/bash
# Start bazy i serwera PHP (jak XAMPP: root bez hasła)
sudo service mariadb start
sleep 2
if ! sudo mysql -e "USE wypozyczalnia_NR_buzuk" 2>/dev/null; then
  sudo mysql < baza_danych/baza.sql
  sudo mysql -e "ALTER USER 'root'@'localhost' IDENTIFIED VIA mysql_native_password USING PASSWORD(''); FLUSH PRIVILEGES;"
fi
nohup php -S 0.0.0.0:8080 -t aplikacja > /tmp/php.log 2>&1 &
