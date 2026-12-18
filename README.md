# Yii2 Advanced Template Tutorial Starter (Docker)

This project sets up **Yii2 (Advanced Template)** (`frontend` + `backend`), **MySQL 8**, and **phpMyAdmin** using Docker so you can focus on learning Yii2 without local PHP/Apache setup.

## Prerequisites
- [Docker Desktop](https://www.docker.com/products/docker-desktop/) installed and running

---

## 1. Initial Setup

1. **Start the containers** from this folder:
   ```bash
   docker compose up -d
   ```

2. **Install Yii2 Advanced** inside the container:
   ```bash
   docker compose exec frontend composer create-project --prefer-dist yiisoft/yii2-app-advanced .
   ```

3. **Initialize the environment:**
   ```bash
   docker compose exec frontend php init
   ```
   - Select `[0] Development`
   - Type `yes` to confirm

4. **Update Database Host (`common/config/main-local.php`):**  
   Change `localhost` to `db` and set the password to `root`:
   ```php
   'db' => [
       'class' => \yii\db\Connection::class,
       'dsn' => 'mysql:host=db;dbname=yii2advanced',
       'username' => 'root',
       'password' => 'root',
       'charset' => 'utf8',
   ],
   ```

5. **Run the initial migrations** (creates the `user` table):
   ```bash
   docker compose exec frontend php yii migrate
   ```

6. **Open in your browser:**
   - **Frontend:** http://localhost:8000
   - **Backend:** http://localhost:8001
   - **phpMyAdmin:** http://localhost:8080 (auto-logged in as `root` / `root`)

---

## 2. Enable Gii & Debug Toolbar

Docker requests come from an internal bridge IP, which blocks Gii by default.  
In both `frontend/config/main-local.php` and `backend/config/main-local.php`, add `'allowedIPs' => ['*']` to `debug` and `gii`:

```php
$config['modules']['debug'] = [
    'class' => \yii\debug\Module::class,
    'allowedIPs' => ['*'], // Local dev only
];

$config['modules']['gii'] = [
    'class' => \yii\gii\Module::class,
    'allowedIPs' => ['*'], // Local dev only
];
```

---

## 3. Following the Tutorial (Command Cheat Sheet)

Run all `php` and `composer` commands inside the `frontend` container (both `frontend` and `backend` share the same `/app` folder):

| Tutorial says | Run this instead |
| :--- | :--- |
| `php yii migrate` | `docker compose exec frontend php yii migrate` |
| `composer require <pkg>` | `docker compose exec frontend composer require <pkg>` |
| `http://frontend.test` | `http://localhost:8000` |
| `http://backend.test` | `http://localhost:8001` |
| `host=localhost` (DB config) | `host=db` |

> **Tip:** Run `docker compose exec frontend bash` to open a shell inside the container so you can type `php yii ...` and `composer ...` directly.

---

## 4. Daily Workflow

- **Start working:** `docker compose up -d`
- **Stop containers:** `docker compose down`
- **View logs:** `docker compose logs -f frontend backend`
- **Reset database completely:** `docker compose down -v` *(warning: deletes all DB data)*
