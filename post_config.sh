#!/bin/bash

if [ -f .env ]; then
  export $(echo $(cat .env | sed 's/#.*//g'| xargs) | envsubst)
fi

cat /dev/null > post_config_output.log

for ((i=1;i<=30;i++))
do
        docker compose -p ${CONTAINER_NAME} logs db >> post_config_output.log
        grep "/usr/sbin/mysqld: ready for connections" post_config_output.log

        if [ $? -eq 0 ]
        then
                rm -rf post_config_output.log
                docker compose -p ${CONTAINER_NAME} exec -T app chmod -R 755 /var/www/
                chmod -R 755 storage bootstrap/cache
                chown -R www-data:www-data storage bootstrap/cache
                docker compose -p ${CONTAINER_NAME} exec -T app /var/www/entrypoint.sh
                exit 0
        fi

        sleep 5
done
