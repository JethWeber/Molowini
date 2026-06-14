#!/bin/bash
set -e

echo "🚀 A iniciar Colégio Molowini..."

# 1. Criar pastas necessárias
mkdir -p /var/www/html/data
mkdir -p /var/www/html/uploads

# 2. Permissões correctas
chown -R www-data:www-data /var/www/html/data /var/www/html/uploads
chmod -R 775 /var/www/html/data /var/www/html/uploads

# 3. Inicializar base de dados se não existir
if [ ! -f /var/www/html/data/database.sqlite ]; then
    echo "📦 A criar base de dados..."
    php /var/www/html/scripts/init_db.php
    chown www-data:www-data /var/www/html/data/database.sqlite
    chmod 664 /var/www/html/data/database.sqlite
    echo "✅ Base de dados criada!"
else
    echo "✅ Base de dados já existe."
fi

echo "🌐 Servidor pronto em http://localhost:8080"

# 4. Iniciar Apache
exec apache2-foreground
