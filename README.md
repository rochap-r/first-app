# First App - Kit de démarrage Laravel avec Livewire

## Description

Ceci est une application Laravel utilisant le kit de démarrage officiel pour Livewire. L'application inclut une gestion des tâches (tasks) et des catégories, avec un système d'authentification complet, des rôles et permissions via Spatie Laravel Permission, et une interface d'administration avec Filament.

### Fonctionnalités principales

- **Authentification** : Inscription, connexion, déconnexion, gestion du profil utilisateur
- **Gestion des tâches** : Création, modification, suppression, marquage comme terminé
- **Gestion des catégories** : Organisation des tâches par catégories
- **Système de rôles et permissions** : Gestion des utilisateurs, rôles et permissions
- **Interface web** : Interface utilisateur avec Livewire et Flux
- **API REST** : Endpoints pour l'intégration avec d'autres applications
- **Application native** : Support pour Electron via NativePHP
- **Administration** : Panel d'administration avec Filament

### Technologies utilisées

- **Backend** : Laravel 12, PHP 8.4
- **Base de données** : SQLite
- **Frontend** : Livewire, Volt, TailwindCSS v4, Vite
- **Authentification** : Laravel Sanctum
- **Permissions** : Spatie Laravel Permission
- **Admin Panel** : Filament
- **Tests** : Pest, PHPUnit
- **Outils** : Pint pour le code style, Sail pour Docker

## Installation

### Prérequis

- PHP >= 8.2
- Composer
- Node.js et npm
- SQLite (ou autre base de données supportée par Laravel)

### Étapes d'installation

1. **Cloner le repository** :
   ```bash
   git clone <url-du-repo>
   cd first-app
   ```

2. **Installer les dépendances PHP** :
   ```bash
   composer install
   ```

3. **Installer les dépendances JavaScript** :
   ```bash
   npm install
   ```

4. **Configurer l'environnement** :
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configurer la base de données** :
   - Par défaut, utilise SQLite. Le fichier `database/database.sqlite` sera créé automatiquement.
   - Modifier `.env` si vous utilisez une autre base de données.

6. **Exécuter les migrations et seeders** :
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

7. **Construire les assets** :
   ```bash
   npm run build
   ```

## Utilisation

### Démarrage du serveur de développement

Utilisez le script `dev` qui lance simultanément le serveur Laravel, les queues et Vite :
```bash
composer run dev
```

Ou manuellement :
```bash
php artisan serve
php artisan queue:work
npm run dev
```

### Accès à l'application

- **Page d'accueil** : http://localhost:8000
- **Dashboard** : http://localhost:8000/dashboard (après authentification)
- **Administration Filament** : http://localhost:8000/admin
- **API** : http://localhost:8000/api/v1/

### Application native (Electron)

Pour développer l'application native :
```bash
composer run native:dev
```

## API

L'application fournit une API REST complète :

### Authentification
- `POST /api/v1/register` - Inscription
- `POST /api/v1/login` - Connexion
- `POST /api/v1/logout` - Déconnexion
- `GET /api/v1/me` - Informations utilisateur

### Tâches
- `GET /api/v1/tasks` - Liste des tâches
- `POST /api/v1/tasks` - Créer une tâche
- `GET /api/v1/tasks/{id}` - Détails d'une tâche
- `PUT /api/v1/tasks/{id}` - Modifier une tâche
- `DELETE /api/v1/tasks/{id}` - Supprimer une tâche
- `POST /api/v1/tasks/{id}/complete` - Marquer comme terminé

### Catégories
- `GET /api/v1/categories` - Liste des catégories
- `POST /api/v1/categories` - Créer une catégorie
- `GET /api/v1/categories/{id}` - Détails d'une catégorie
- `PUT /api/v1/categories/{id}` - Modifier une catégorie
- `DELETE /api/v1/categories/{id}` - Supprimer une catégorie

## Tests

Exécuter les tests :
```bash
composer run test
```

Ou :
```bash
php artisan test
```

## Structure du projet

```
├── app/                    # Code de l'application
├── database/               # Migrations, seeders, factories
├── public/                 # Assets publics
├── resources/             # Vues, assets frontend
├── routes/                # Définition des routes
├── tests/                 # Tests
├── config/                # Configuration
├── storage/               # Fichiers temporaires
├── bootstrap/             # Bootstrap de l'application
└── vendor/                # Dépendances Composer
```

## Contribution

1. Fork le projet
2. Créer une branche pour votre fonctionnalité (`git checkout -b feature/nouvelle-fonctionnalite`)
3. Commit vos changements (`git commit -am 'Ajouter nouvelle fonctionnalité'`)
4. Push vers la branche (`git push origin feature/nouvelle-fonctionnalite`)
5. Créer une Pull Request

## Licence

Ce projet est sous licence MIT.
