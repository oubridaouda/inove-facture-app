# 🚀 Guide de Déploiement Production

Ce guide vous aidera à déployer votre plateforme de génération de factures en production.

## 📋 Pré-requis Production

### Serveur
- **OS** : Ubuntu 20.04+ ou Debian 11+
- **RAM** : Minimum 2GB (recommandé 4GB+)
- **Stockage** : Minimum 20GB SSD
- **CPU** : 2 cores minimum

### Logiciels Requis
- PHP 8.1+
- MySQL 8.0+ ou MariaDB 10.3+
- Nginx ou Apache
- Composer
- Node.js 16+
- Supervisor (pour les queues)
- Certbot (pour SSL/HTTPS)

## 🔧 Étape 1 : Préparation du Serveur

### Installation des Dépendances

```bash
# Mise à jour du système
sudo apt update && sudo apt upgrade -y

# Installation de PHP et extensions
sudo apt install php8.1-fpm php8.1-mysql php8.1-mbstring php8.1-xml \
  php8.1-bcmath php8.1-curl php8.1-zip php8.1-gd -y

# Installation de MySQL
sudo apt install mysql-server -y

# Installation de Nginx
sudo apt install nginx -y

# Installation de Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Installation de Node.js
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt-get install -y nodejs

# Installation de Supervisor
sudo apt install supervisor -y

# Installation de Certbot pour SSL
sudo apt install certbot python3-certbot-nginx -y
```

## 📦 Étape 2 : Déploiement de l'Application

### Cloner le Projet

```bash
# Créer le dossier pour l'application
sudo mkdir -p /var/www/facture-app
sudo chown -R $USER:$USER /var/www/facture-app

# Cloner ou copier votre projet
cd /var/www/facture-app
git clone <votre-repo-git> .
# OU copier vos fichiers depuis votre machine locale

# Installer les dépendances PHP
composer install --optimize-autoloader --no-dev

# Installer les dépendances Node
npm install
npm run build
```

### Configuration de l'Application

```bash
# Copier le fichier d'environnement
cp .env.example .env

# Modifier les variables d'environnement
nano .env
```

Configurez votre `.env` :

```env
APP_NAME="Facture App"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-domaine.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=facture_production
DB_USERNAME=facture_user
DB_PASSWORD=votre_mot_de_passe_securise

# Configuration Mail (exemple avec Gmail)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=votre-mot-de-passe-app
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=votre-email@gmail.com
MAIL_FROM_NAME="Inove Tech Service"
```

### Initialisation de l'Application

```bash
# Générer la clé d'application
php artisan key:generate

# Créer le lien symbolique pour storage
php artisan storage:link

# Exécuter les migrations
php artisan migrate --force

# Exécuter les seeders (optionnel, pour données de test)
php artisan db:seed --force

# Optimiser l'application
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

### Permissions

```bash
# Donner les bonnes permissions
sudo chown -R www-data:www-data /var/www/facture-app
sudo chmod -R 755 /var/www/facture-app
sudo chmod -R 775 /var/www/facture-app/storage
sudo chmod -R 775 /var/www/facture-app/bootstrap/cache
```

## 🌐 Étape 3 : Configuration Nginx

Créer le fichier de configuration Nginx :

```bash
sudo nano /etc/nginx/sites-available/facture-app
```

Contenu du fichier :

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name votre-domaine.com www.votre-domaine.com;
    
    root /var/www/facture-app/public;
    index index.php index.html;

    # Logs
    access_log /var/log/nginx/facture-app-access.log;
    error_log /var/log/nginx/facture-app-error.log;

    # Charset
    charset utf-8;

    # Location
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # PHP-FPM
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Deny access to hidden files
    location ~ /\.(?!well-known).* {
        deny all;
    }

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;

    # Client max body size (pour uploads)
    client_max_body_size 20M;
}
```

Activer le site :

```bash
# Créer le lien symbolique
sudo ln -s /etc/nginx/sites-available/facture-app /etc/nginx/sites-enabled/

# Tester la configuration
sudo nginx -t

# Recharger Nginx
sudo systemctl reload nginx
```

## 🔒 Étape 4 : Configurer SSL avec Let's Encrypt

```bash
# Obtenir le certificat SSL
sudo certbot --nginx -d votre-domaine.com -d www.votre-domaine.com

# Le renouvellement automatique est configuré par défaut
# Tester le renouvellement
sudo certbot renew --dry-run
```

## 🗄️ Étape 5 : Configuration de la Base de Données

### Créer la Base de Données

```bash
# Se connecter à MySQL
sudo mysql

# Créer la base de données et l'utilisateur
CREATE DATABASE facture_production CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'facture_user'@'localhost' IDENTIFIED BY 'votre_mot_de_passe_securise';
GRANT ALL PRIVILEGES ON facture_production.* TO 'facture_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### Configurer les Backups Automatiques

Créer un script de backup :

```bash
sudo nano /usr/local/bin/backup-facture-db.sh
```

Contenu :

```bash
#!/bin/bash

# Configuration
DB_NAME="facture_production"
DB_USER="facture_user"
DB_PASS="votre_mot_de_passe_securise"
BACKUP_DIR="/var/backups/facture-app"
DATE=$(date +%Y%m%d_%H%M%S)

# Créer le dossier de backup si nécessaire
mkdir -p $BACKUP_DIR

# Faire le backup
mysqldump -u$DB_USER -p$DB_PASS $DB_NAME | gzip > $BACKUP_DIR/backup_$DATE.sql.gz

# Garder seulement les 30 derniers jours de backups
find $BACKUP_DIR -type f -name "backup_*.sql.gz" -mtime +30 -delete

echo "Backup completed: backup_$DATE.sql.gz"
```

Rendre le script exécutable et configurer le cron :

```bash
sudo chmod +x /usr/local/bin/backup-facture-db.sh

# Ajouter au crontab (backup tous les jours à 2h du matin)
sudo crontab -e
```

Ajouter cette ligne :

```
0 2 * * * /usr/local/bin/backup-facture-db.sh >> /var/log/facture-backup.log 2>&1
```

## 🔄 Étape 6 : Configuration de Supervisor (Queues)

Si vous utilisez les queues Laravel :

```bash
sudo nano /etc/supervisor/conf.d/facture-worker.conf
```

Contenu :

```ini
[program:facture-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/facture-app/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/facture-app/storage/logs/worker.log
stopwaitsecs=3600
```

Démarrer Supervisor :

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start facture-worker:*
```

## 🔐 Étape 7 : Sécurité

### Firewall

```bash
# Activer UFW
sudo ufw allow OpenSSH
sudo ufw allow 'Nginx Full'
sudo ufw enable
```

### Fail2Ban (Protection contre les attaques)

```bash
sudo apt install fail2ban -y
sudo systemctl enable fail2ban
sudo systemctl start fail2ban
```

### Modifier les Credentials par Défaut

```bash
# Se connecter à l'application et changer :
# - Le mot de passe admin par défaut
# - L'email admin par défaut
# - Les informations de l'entreprise
```

## 📊 Étape 8 : Monitoring

### Logs

```bash
# Voir les logs Laravel
tail -f /var/www/facture-app/storage/logs/laravel.log

# Voir les logs Nginx
tail -f /var/log/nginx/facture-app-error.log

# Voir les logs PHP-FPM
tail -f /var/log/php8.1-fpm.log
```

### Rotation des Logs

Créer la configuration de rotation :

```bash
sudo nano /etc/logrotate.d/facture-app
```

Contenu :

```
/var/www/facture-app/storage/logs/*.log {
    daily
    missingok
    rotate 14
    compress
    delaycompress
    notifempty
    create 0640 www-data www-data
    sharedscripts
}
```

## 🔄 Étape 9 : Mise à Jour de l'Application

Script de déploiement automatique :

```bash
nano /var/www/facture-app/deploy.sh
```

Contenu :

```bash
#!/bin/bash

cd /var/www/facture-app

# Mettre en mode maintenance
php artisan down

# Pull les dernières modifications
git pull origin main

# Installer les dépendances
composer install --optimize-autoloader --no-dev
npm install
npm run build

# Exécuter les migrations
php artisan migrate --force

# Clear et recache
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# Redémarrer les workers
sudo supervisorctl restart facture-worker:*

# Sortir du mode maintenance
php artisan up

echo "Déploiement terminé !"
```

Rendre exécutable :

```bash
chmod +x /var/www/facture-app/deploy.sh
```

## ✅ Checklist Finale

- [ ] SSL/HTTPS configuré et fonctionnel
- [ ] Base de données créée et migrée
- [ ] Backups automatiques configurés
- [ ] Permissions correctes sur les dossiers
- [ ] Firewall activé
- [ ] Credentials par défaut changés
- [ ] Logs fonctionnels et rotation configurée
- [ ] Variables d'environnement en production
- [ ] APP_DEBUG=false
- [ ] Supervisor configuré (si queues)
- [ ] Tests de génération PDF
- [ ] Tests d'envoi d'emails
- [ ] Monitoring en place

## 🆘 Dépannage Production

### Application en erreur 500

```bash
# Vérifier les logs
tail -f /var/www/facture-app/storage/logs/laravel.log
tail -f /var/log/nginx/facture-app-error.log

# Vérifier les permissions
sudo chown -R www-data:www-data /var/www/facture-app/storage
sudo chmod -R 775 /var/www/facture-app/storage
```

### PDF ne se génèrent pas

```bash
# Vérifier que les fonts sont installées
sudo apt-get install fontconfig fonts-liberation -y

# Vérifier les permissions
sudo chmod -R 775 /var/www/facture-app/storage/app
```

### Base de données inaccessible

```bash
# Vérifier que MySQL tourne
sudo systemctl status mysql

# Tester la connexion
mysql -u facture_user -p facture_production
```

## 📞 Support

En cas de problème persistant :
1. Vérifiez les logs
2. Consultez la documentation Laravel
3. Contactez le support

---

**Bon déploiement ! 🚀**
