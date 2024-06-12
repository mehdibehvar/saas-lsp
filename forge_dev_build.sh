 #!/bin/bash `

echo "${APP_NAME} is deploying..."

if [[ $FORGE_MANUAL_DEPLOY -eq 1 ]]; then
    echo "This deploy was triggered manually."
fi

cd $FORGE_SITE_PATH
cp storage/logs/laravel.log storage/logs/laravel.log.$FORGE_DEPLOYMENT_ID
echo "" >  storage/logs/laravel.log

php artisan down --render="errors/maintenance-mode" --secret="i-@m-tHe-G0d-0pen-ThE-D00R-2o23-LsP"

git reset --hard
git add -A
git stash
git fetch origin $FORGE_SITE_BRANCH

npm install
npm npm install -g artillery

echo '--- Start npm run build ---'
npm run build > /dev/null 2>&1
echo '--- End npm run build ---'

$FORGE_COMPOSER install --no-dev --no-interaction --prefer-dist --optimize-autoloader

( flock -w 10 9 || exit 1
    echo 'Restarting FPM...'; sudo -S service $FORGE_PHP_FPM reload ) 9>/tmp/fpmlock

if [ -f artisan ]; then
    $FORGE_PHP artisan migrate --force
fi

$FORGE_PHP artisan fetch:entitiesMap
$FORGE_PHP artisan db:seed --class=ProductionSeeder --force
$FORGE_PHP artisan fetch:event
$FORGE_PHP artisan optimize:clear
$FORGE_PHP artisan operations:process

php artisan up

yes n | $FORGE_PHP artisan code:run-all lastmerge
for i in tests/Artillery/*.yaml; do
    [ -f "$i" ] || break
    artillery run $i
done

echo "done for ${FORGE_DEPLOY_MESSAGE}"