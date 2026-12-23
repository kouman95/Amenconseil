# Amen Conseils — installation Laravel

Le site reste une application Laravel. Le contenu des pages, le formulaire et ses sujets viennent de l’ancien site Amen Conseils. Le formulaire envoie les demandes à `CONTACT_RECIPIENT` par le système de courrier Laravel. Chaque tentative d’envoi (en attente, envoyé ou échec, avec le message d’erreur SMTP le cas échéant) est tracée dans la table MySQL `mail_logs`. Sessions, cache et file d’attente restent en stockage fichier / synchrone.

## Prérequis

- PHP 8.3 ou supérieur et les extensions Laravel requises par votre hébergeur;
- Composer;
- un serveur web (Apache ou Nginx) dont la racine publique pointe vers le dossier `public/`;
- une base MySQL/MariaDB (créez la base et renseignez `DB_*` dans `.env`);
- le compte SMTP `contact@amenconseils.ca` (srv14.swhc.ca, port 465, SSL).

## Installation

Depuis le dossier du projet :

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

Modifiez ensuite `.env` au minimum :

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-domaine.ca
APP_LOCALE=fr
CONTACT_RECIPIENT=silvere.anani@amenconseils.ca
MAIL_MAILER=smtp
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=amenconseils
DB_USERNAME=utilisateur-mysql
DB_PASSWORD=mot-de-passe-mysql
MAIL_HOST=srv14.swhc.ca
MAIL_PORT=465
MAIL_SCHEME=smtps
MAIL_USERNAME=contact@amenconseils.ca
MAIL_PASSWORD="mot-de-passe-du-compte-contact"
MAIL_FROM_ADDRESS=contact@amenconseils.ca
MAIL_FROM_NAME="Amen Conseils"
```

Les valeurs SMTP exactes doivent être fournies par le service de courriel ou l’hébergeur du domaine. Ne publiez pas votre `.env` et ne mettez pas vos mots de passe dans le code source. L’adresse destinataire par défaut reprend celle figurant sur l’ancien site; modifiez `CONTACT_RECIPIENT` si les demandes doivent arriver ailleurs. Le courriel d’expédition doit être autorisé par votre SMTP (souvent une adresse sur votre domaine).

Puis exécutez :

```bash
php artisan migrate --force   # crée la table mail_logs
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Consultez les traces avec `SELECT id,status,to_address,subject,error,created_at FROM mail_logs ORDER BY id DESC;`. Pour un serveur local de vérification uniquement :

```bash
php artisan serve
```

Ouvrez ensuite `http://127.0.0.1:8000`. Avec `MAIL_MAILER=log`, Laravel écrit les messages dans `storage/logs/laravel.log` au lieu de les remettre à un destinataire; configurez le SMTP pour tester l’envoi réel.

## Pages et contenu

- `/` : accueil;
- `/services` : audit, données/IA et chaîne logicielle;
- `/a-propos` : expertise et coordonnées des bureaux;
- `/contact` : formulaire avec les quatre sujets de l’ancien site.

Les soumissions sont validées côté serveur, protégées par CSRF et limitées à 10 requêtes par minute. Après mise en production, envoyez un message d’essai et vérifiez sa réception (et les journaux Laravel en cas d’échec).
