#!/bin/bash

cat /dev/null > post_config_output.log
i=1

while [ $i <= 6 ]
do
        docker-compose logs db >> post_config_output.log
        grep "/usr/sbin/mysqld: ready for connections" post_config_output.log

        if [ $? -eq 0 ]
        then
                docker-compose exec -T app chmod -R 755 /var/www/
                docker-compose exec -T app /var/www/entrypoint.sh
                chmod -R 755 storage bootstrap/cache
                chown -R www-data:www-data storage bootstrap/cache
                rm -rf post_config_output.log
                exit 0
        fi

        sleep 5
        let i=$i++
done
