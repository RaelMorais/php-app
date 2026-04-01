
sudo apt install php php-cli php-mbstring php-xml php-bcmath php-curl php-mysql unzip curl -y

curl -sS https://getcomposer.org/installer -o composer-setup.php

HASH=$(curl -sS https://composer.github.io/installer.sig)
php -r "if (hash_file('SHA384', 'composer-setup.php') === '$HASH') { echo 'Installer verified'; } else { echo 'Installer corrupt'; unlink('composer-setup.php'); } echo PHP_EOL;"

sudo php composer-setup.php --install-dir=/usr/local/bin --filename=composer

rm composer-setup.php

composer -V

sudo apt install php-pgsql


#### run localy 

php artisan serve

php artisan migrates

## MIgrations


php artisan make:migration create_roles_table --create=roles
php artisan make:migration create_users_table --create=users
php artisan make:migration create_tickets_table --create=tickets
php artisan make:migration create_ticket_messages_table --create=ticket_messages
php artisan make:migration create_ticket_attachments_table --create=ticket_attachments
php artisan make:migration create_ticket_logs_table --create=ticket_logs
php artisan make:migration create_password_resets_table --create=password_resets



php artisan make:model Role
php artisan make:model User
php artisan make:model Ticket
php artisan make:model TicketMessage
php artisan make:model TicketAttachment
php artisan make:model TicketLog
php artisan make:model PasswordReset

php artisan make:model User -mf

LIMPAR BANCO: php artisan migrate:fresh