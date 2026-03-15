sudo php artisan migrate --force \
&& sudo php -d memory_limit=-1 /usr/local/bin/composer update \
&& sudo php artisan commandor --force \
&& sudo php artisan horizon:terminate \
&& sudo php artisan optimize:clear \
&& sudo php artisan elastic:migrate \
&& sudo php artisan horizon:publish
