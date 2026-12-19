# Windows • démarrage rapide

Extrayez le ZIP dans un chemin court, par exemple C:\EFM. Lancez DEMARRER.bat avec PHP installé. Le script prépare SQLite et les exemples locaux. Gardez la fenêtre ouverte. Les commandes manuelles ci-dessous sont une alternative pour une nouvelle installation.

# UrbanSignal — Plateforme de signalement d’incidents urbains

Projet académique Laravel 12 / MVC, en français. Interface Blade et CSS/JS natifs ; aucun build Node.js nécessaire. SQLite par défaut, MySQL en option. Données de démonstration fictives.

## 1. Prérequis

- PHP 8.2 ou supérieur compatible avec Laravel 12, Composer 2 et Internet uniquement pour réinstaller les dépendances déjà incluses.
- Extensions PHP : PDO, pdo_sqlite et sqlite3 (ou pdo_mysql), mbstring, openssl, fileinfo, iconv, tokenizer, XML/DOM, ctype, curl et les autres extensions exigées par Composer.
- Sur Windows : XAMPP (PHP 8.2+) ou Laravel Herd ; vérifiez `php -v` et `composer -V` dans un terminal. Si PHP n'est pas reconnu, ajoutez son dossier au PATH ; activez les extensions dans le php.ini de la CLI (`php --ini`).

## 2. Installation

Extrayez l'archive, ouvrez le dossier UrbanSignal dans VS Code ou IntelliJ/PHPStorm, puis ouvrez un terminal dans ce dossier (celui qui contient `artisan`).

**Windows PowerShell**

```powershell
Copy-Item .env.example .env
New-Item -ItemType File -Path database/database.sqlite -Force
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

**Linux / macOS**

```bash
cp .env.example .env
touch database/database.sqlite
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Ouvrez http://127.0.0.1:8000. Si le port est utilisé : `php artisan serve --port=8001`.
Ne recréez pas `.env` ni le fichier SQLite si vous avez déjà des données. `migrate --seed` est prévu pour le premier démarrage de démonstration. `php artisan migrate` suffit ensuite.

## 3. Comptes de démonstration (uniquement en local)

| Rôle | E-mail | Mot de passe |
|---|---|---|
| Citoyen | citoyen@urban.test | CitoyenDemo2026! |
| Administrateur | admin@urban.test | AdminDemo2026! |

Ces comptes sont publics et fictifs. Ne pas les utiliser en production. Les inscriptions normales sont toujours citoyennes.

## 4. Démonstration devant un jury

1. Connectez-vous comme citoyen. Cliquez sur Nouveau signalement.
2. Titre : Lampadaire défectueux. Description : « Un lampadaire ne fonctionne plus depuis plusieurs jours. » Lieu : Rue Démo, Salé.
3. Cliquez sur Analyser ma description : Éclairage public, Normale (mode local). Vérifiez, puis envoyez.
4. Déconnectez-vous ; connectez-vous comme administrateur. Ouvrez l'incident, passez de Nouveau à En cours avec une note, puis à Résolu.
5. Reconnectez-vous comme citoyen et consultez l'historique. Un autre citoyen ne doit pas pouvoir consulter l'incident.

## 5. Assistant IA

Par défaut `AI_DRIVER=local` : classifieur de Bayes naïf multinomial entraîné à chaque analyse sur 40 descriptions fictives réparties entre quatre catégories. Le modèle compte les mots de chaque classe et compare les scores logarithmiques avec lissage de Laplace. Sans mot connu ou avec un écart de score inférieur à 0,1, il propose Autre. La priorité repose sur des règles distinctes. Les conseils sont prédéfinis. Ce petit corpus pédagogique ne permet pas de garantir la précision sur le terrain.
Pour activer un vrai modèle externe : créez une clé API sur https://platform.openai.com/api-keys, choisissez un modèle accessible à votre compte qui accepte Chat Completions et JSON mode, puis modifiez `.env` :

```dotenv
AI_DRIVER=openai
OPENAI_API_KEY=votre_cle_api
OPENAI_MODEL=identifiant_du_modele_compatible
```

Exécutez `php artisan config:clear`, puis redémarrez le serveur. API facturée séparément de l'abonnement ChatGPT. Seule la description est envoyée, sur action du citoyen ; ne pas y saisir de données personnelles. La clé reste côté serveur. Une panne, une réponse non conforme ou une clé manquante active le mode local. Le résultat est indicatif et modifiable. Aucun envoi automatique à des services publics.

## 6. Alternative MySQL (facultative)

Créez une base vide `urbansignal` dans phpMyAdmin, puis remplacez la configuration DB dans `.env` (adaptez les identifiants) :

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=urbansignal
DB_USERNAME=root
DB_PASSWORD=
```

`php artisan config:clear` puis `php artisan migrate --seed`. Cela crée de nouvelles données, sans importer SQLite.

## 7. Structure et vérifications

- `app/Models` : User, Incident, StatusUpdate (Eloquent).
- `app/Http/Controllers` : authentification, incidents, assistant.
- `app/Services` : service de suggestion ; `app/Http/Middleware` : contrôle administrateur.
- `resources/views` : pages Blade ; `public/css`, `public/js` : interface.
- `routes/web.php` : routes nommées ; `database/migrations` et `seeders` : données.
- `tests/` : 16 méthodes de test PHPUnit + 7 cas PHP autonomes du moteur local.
- `GUIDE_EFM.txt` : guide de démonstration EFM.

Après installation : `php artisan route:list`, `php artisan test`, `php artisan view:cache`, `php artisan view:clear`. Le test autonome `php tests/local_smoke.php` fonctionne même sans Composer. Les tests PHPUnit utilisent SQLite en mémoire.

**Limites** : prototype académique, pas de notifications, cartographie, vérification d'e-mail, récupération de mot de passe ou liaison municipale. Ne pas exposer en production sans audit, HTTPS, politique de protection et rétention des données, gestion des comptes et stockage sécurisé. Le répertoire web doit être `public/`, jamais la racine du projet.

