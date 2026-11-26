# 📝 Mini-Task

Application web de gestion de tâches (*to-do list*) : un frontend **Vue.js** communique avec une **API REST Laravel**, qui enregistre les tâches dans une base **PostgreSQL**.

![Capture d'écran de Mini-Task](docs/capture.png)

---

## ✨ Fonctionnalités

- **Ajouter** une tâche
- **Afficher** la liste des tâches (les plus récentes en premier)
- **Marquer une tâche comme terminée** avec une case à cocher (le texte est alors barré)
- **Supprimer** une tâche, après confirmation
- **Statistiques en temps réel** : nombre total de tâches, tâches en cours, tâches terminées
- **Recherche** instantanée par libellé
- **Messages de succès et d'erreur** (libellé vide, libellé trop long, serveur injoignable…)
- **Validation des données des deux côtés** : dans Vue.js pour le confort, dans Laravel pour la sécurité

---

## 🛠️ Technologies

| Couche | Technologie | Langage |
|---|---|---|
| Frontend | [Vue.js 3](https://vuejs.org/) (Composition API, `<script setup>`) + [Vite](https://vite.dev/) | JavaScript, HTML, CSS |
| Appels HTTP | [Axios](https://axios-http.com/) | JavaScript |
| Backend (API REST) | [Laravel 13](https://laravel.com/) | PHP |
| Base de données | [PostgreSQL](https://www.postgresql.org/) | SQL |
| Tests de l'API | [Postman](https://www.postman.com/) (collections + Postman CLI) | JavaScript |

---

## 📁 Structure du projet

```
minitaskapp/
├── backend/Laravel/                         # API REST
│   ├── app/Models/Tache.php                 # Modèle Eloquent
│   ├── app/Http/Controllers/Api/
│   │   └── TacheController.php              # Logique des 4 routes
│   ├── database/migrations/                 # Structure de la table "taches"
│   ├── routes/api.php                       # Déclaration des routes
│   └── .env.example                         # Modèle de configuration
│
├── frontend/Vue.js/                         # Interface utilisateur
│   └── src/
│       ├── services/tacheService.js         # Tous les appels à l'API
│       ├── App.vue                          # Composant principal
│       └── main.js                          # Point d'entrée
│
└── postman/                                 # Collections de tests de l'API
```

---

## 🔌 API

URL de base : `http://127.0.0.1:8000/api`

| Méthode | Route | Description | Corps (JSON) | Réponse |
|---|---|---|---|---|
| `GET` | `/taches` | Lister toutes les tâches | — | `200` |
| `POST` | `/taches` | Créer une tâche | `{ "libelle": "..." }` | `201` |
| `PUT` | `/taches/{id}` | Modifier une tâche | `{ "terminee": true }` et/ou `{ "libelle": "..." }` | `200` |
| `DELETE` | `/taches/{id}` | Supprimer une tâche | — | `200` |

En cas d'erreur : `422` si les données sont invalides, `404` si la tâche n'existe pas.

Exemple de tâche renvoyée :

```json
{
  "id": 1,
  "libelle": "Réviser Laravel",
  "terminee": false,
  "created_at": "2026-11-26T10:00:00.000000Z",
  "updated_at": "2026-11-26T10:00:00.000000Z"
}
```

---

## 🚀 Installation

### Prérequis

| Outil | Version minimale | Vérifier |
|---|---|---|
| PHP (avec l'extension `pdo_pgsql`) | 8.3 | `php -v` et `php -m \| grep pgsql` |
| Composer | 2.x | `composer -V` |
| PostgreSQL | 14 | `psql --version` |
| Node.js | 20.19 ou 22.12 | `node -v` |

> Sur macOS, avec [Homebrew](https://brew.sh/) : `brew install php composer postgresql@17 node`, puis `brew services start postgresql@17`.

### 1. Cloner le dépôt

```bash
git clone https://github.com/dhiajemli/minitaskapp.git
cd minitaskapp
```

### 2. Créer la base de données

```bash
createdb minitask_db
```

### 3. Installer le backend (Laravel)

```bash
cd backend/Laravel
composer install
cp .env.example .env
php artisan key:generate
```

Ouvre le fichier `.env` et remplace la configuration de la base de données (par défaut SQLite) par celle-ci. Pense à enlever les `#` en début de ligne :

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=minitask_db
DB_USERNAME=ton_utilisateur_postgres
DB_PASSWORD=ton_mot_de_passe
```

> Avec PostgreSQL installé par Homebrew, l'utilisateur est ton nom de session macOS (commande `whoami`), et le mot de passe reste vide.

Crée ensuite les tables :

```bash
php artisan migrate
```

### 4. Installer le frontend (Vue.js)

```bash
cd ../../frontend/Vue.js
npm install
```

---

## ▶️ Lancer l'application

Il faut **deux terminaux**, un pour chaque serveur.

**Terminal 1 : l'API Laravel**

```bash
cd backend/Laravel
php artisan serve
```

L'API répond sur http://127.0.0.1:8000/api/taches

**Terminal 2 : l'interface Vue.js**

```bash
cd frontend/Vue.js
npm run dev
```

👉 **Ouvre ensuite http://localhost:5173 dans ton navigateur.**

---

## 🧪 Tester l'API avec Postman

Le dossier `postman/` contient deux collections :

| Fichier | Rôle |
|---|---|
| `mini-task.postman_collection.json` | Teste les 4 routes et les cas d'erreur (`422`, `404`) : **18 assertions**. Les données de test sont supprimées à la fin. |
| `ajouter-taches.postman_collection.json` | Ajoute 3 tâches de démonstration. |

**Avec le Postman CLI**, depuis la racine du projet et pendant que `php artisan serve` tourne :

```bash
postman collection run postman/mini-task.postman_collection.json
```

**Avec l'application Postman** : *Import* → choisis le fichier → clic droit sur la collection → *Run collection*.

---

## 🧯 Dépannage

| Problème | Solution |
|---|---|
| `Could not open input file: artisan` | Lance les commandes `php artisan` depuis le dossier `backend/Laravel`. |
| Erreur `500` | Lis le détail de l'erreur dans `backend/Laravel/storage/logs/laravel.log`. |
| « Impossible de contacter le serveur » dans l'interface | Vérifie que `php artisan serve` est bien lancé. |
| `could not find driver` | L'extension PHP `pdo_pgsql` n'est pas activée. |
| `database "minitask_db" does not exist` | Crée la base avec `createdb minitask_db`. |
