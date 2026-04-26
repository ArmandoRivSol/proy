@echo off
echo =====================================
echo Instalando EduNova Laravel en local...
echo =====================================

if not exist .env copy .env.example .env

composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
