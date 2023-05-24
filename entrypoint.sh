#!/bin/bash

sleep 30

composer install --no-progress

cat /var/www/.env | grep "APP_KEY=base" >> /dev/null

if [ ! $? -eq 0 ]
then
    php artisan key:generate
fi

php artisan migrate
php artisan db:seed --class=ProductionSeeder

npm install
npm run build
