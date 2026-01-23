# 🛠 Internal Tools API

API de gestion des outils internes d’une entreprise avec CRUD complet, filtres et catégories.

[![PHP](https://img.shields.io/badge/PHP-8.2-blue?logo=php)](https://www.php.net/)
[![Symfony](https://img.shields.io/badge/Symfony-6.4-black?logo=symfony)](https://symfony.com/)
[![Docker](https://img.shields.io/badge/Docker-24.0-blue?logo=docker)](https://www.docker.com/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-blue?logo=mysql)](https://www.mysql.com/)

---

## 📑 Sommaire

* [Technologies](#-technologies-utilisées)
* [Prérequis](#-prérequis)
* [Quick Start](#-quick-start)
* [Endpoints principaux](#-endpoints-principaux)
* [Filtres disponibles](#-filtres-disponibles-sur-apitools)
* [Configuration](#-configuration)
* [Tests](#-tests)
* [Architecture & Structure](#-architecture--structure-du-projet)
* [Commandes utiles](#-commandes-utiles)

---

## 💻 Technologies utilisées

* **Langage** : PHP 8+
* **Framework** : Symfony 6
* **API** : API Platform
* **Base de données** : MySQL (Docker)
* **Conteneurisation** : Docker & Docker Compose
* **Port API** : 8000 (configurable via `.env`)

---

## ⚙️ Prérequis

* PHP 8+
* Composer
* Docker & Docker Compose
* Symfony CLI (optionnel mais recommandé)

---

## 🚀 Quick Start

### 1. Lancer la base de données

```bash
docker-compose --profile mysql up -d
```

### 2. Installer les dépendances PHP

```bash
composer install
```

### 3. Créer la base de données et appliquer les migrations

```bash
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate
```

### 4. Démarrer le serveur Symfony

```bash
symfony server:start
# ou
php -S 127.0.0.1:8000 -t public
```

### 5. Accéder à l’API

* **Base URL** : [http://localhost:8000](http://localhost:8000)
* **Documentation Swagger / API Platform** : [http://localhost:8000/api](http://localhost:8000/api)
* **MySql** : [http://localhost:8080](http://localhost:8080)

---

## 🔗 Endpoints principaux

| Méthode | Endpoint          | Description                                 |
| ------- | ----------------- | ------------------------------------------- |
| GET     | `/api/tools`      | Liste des outils avec filtres et pagination |
| GET     | `/api/tools/{id}` | Détail d’un outil                           |
| POST    | `/api/tools`      | Créer un outil                              |
| PUT     | `/api/tools/{id}` | Mettre à jour un outil                      |
| GET     | `/api/categories` | Liste des catégories                        |
| POST    | `/api/categories` | Créer une catégorie                         |

---

## 🔍 Filtres disponibles sur `/api/tools`

| Filtre                  | Description                          |              |             |
| ----------------------- | ------------------------------------ | ------------ | ----------- |
| `department`            | Filtrer par département propriétaire |              |             |
| `status`                | Filtrer par statut : `active`        | `deprecated` | `trial`     |
| `category_id`           | Filtrer par catégorie                |              |             |
| `min_cost` / `max_cost` | Filtrer par coût mensuel             |              |             |
| `sort`                  | Trier par : `monthlyCost`            | `name`       | `createdAt` |
| `order`                 | Ordre : `asc`                        | `desc`       |             |
| `page` / `limit`        | Pagination                           |              |             |

---

## ⚙️ Configuration

Variables d’environnement dans `.env` ou `.env.local`.

Exemple MySQL local :

```env
DATABASE_URL="..."
APP_ENV=dev
APP_SECRET=your_secret_key
```

---

## 🏗 Architecture & Structure du projet

* `src/Entity` : entités Doctrine (`Tool`, `Category`)
* `src/Repository` : requêtes personnalisées
* `src/Controller` : endpoints API CRUD
* `config/packages/api_platform.yaml` : configuration API Platform
* `migrations/` : scripts de migration de la DB
* `docker-compose.yml` : conteneurisation de la DB

### Choix techniques

* Symfony + API Platform pour un développement rapide REST / CRUD
* Docker pour isolation et reproductibilité de l’environnement
* Doctrine ORM pour gestion facile des entités et relations
* Swagger / API Platform pour documentation et tests interactifs

---

## 🛠 Commandes utiles

| Commande                                      | Description                 |
| --------------------------------------------- | --------------------------- |
| `docker-compose --profile mysql up -d`        | Lancer MySQL                |
| `composer install`                            | Installer les dépendances   |
| `php bin/console doctrine:database:create`    | Créer la base de données    |
| `php bin/console doctrine:migrations:migrate` | Appliquer les migrations    |
| `symfony server:start`                        | Démarrer le serveur Symfony |