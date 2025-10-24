#!/bin/bash

echo "🔧 Fixing Laravel permissions..."

cd src

# Reset permissions
sudo chown -R $USER:www-data .
sudo find . -type f -exec chmod 664 {} \;
sudo find . -type d -exec chmod 775 {} \;

# Storage and cache permissions
sudo chgrp -R www-data storage bootstrap/cache
sudo chmod -R ug+rwx storage bootstrap/cache
sudo chmod -R 777 storage/framework/
sudo chmod -R 777 storage/logs/

# Create log file if doesn't exist
touch storage/logs/laravel.log
sudo chmod 666 storage/logs/laravel.log

# Fix specific directories
sudo chmod -R 775 storage/app/
sudo chmod -R 775 storage/framework/
sudo chmod -R 775 storage/logs/
sudo chmod -R 775 bootstrap/cache/

echo "✅ Permissions fixed!"