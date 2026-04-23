PStore - Laravel E-commerce Platform with Docker

![Docker](https://img.shields.io/badge/Docker-%E2%9C%93-blue)
![Laravel](https://img.shields.io/badge/Laravel-%E2%9C%93-red)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-%E2%9C%93-blue)
![Nginx](https://img.shields.io/badge/Nginx-%E2%9C%93-green)


🚀 Quick Start
Prerequisites

    Docker & Docker Compose

    Git

Installation in 3 Steps
```bash

# 1. Clone the project and set env configuration
git clone [your-repo]
cd pstore

# 2. Setting Environnment configuration
cp .env.example .env
fill the values in .env like usernames and passwords

# 2. Start containers for dev environnment as an example
docker compose -f docker-compose.yaml -f docker-compose.dev.yaml up -d 
 --build

# 3. Install pakages, set rights and generate APP_KEY
docker exec pstore_dev_php composer install
docker exec pstore_dev_php chmod -R 777 storage bootstrap/cache
docker exec pstore_dev_php php artisan key:generate

# 4. Run remaing migrations
docker-compose exec php php artisan migrate

# 5. Access the application
http://localhost:8000
```

📦 Docker Services

The application uses 4 interconnected containers:
Service	Port	Description
Nginx	8080	Web server with PHP-FPM
PHP-FPM	9000	PHP processing for Laravel
PostgreSQL	5432	Primary database
pgAdmin	8081	PostgreSQL administration interface

🛠 Tech Stack

    Backend: Laravel 12+ with PHP 8.4

    Database: PostgreSQL 16

    Web Server: Nginx

    Containerization: Docker & Docker Compose


⚙️ Configuration
Environment Variables

Copy the example file and adapt it:

```bash
cp .env.example .env
```

Useful Commands
```bash

# Run Laravel commands
docker exec -it pstore_{env}_php php artisan [command]

# Access PHP container shell
docker exec -it pstore_{env}_php bash

# View logs
docker logs pstore_{env}_php
docker logs pstore_{env}_nginx

# Restart services
docker-compose restart

# Stop all services
docker-compose down
```

🗄️ Database

## PgAdmin Access:

    URL: http://localhost:8081

    Email/Password: see .env file


Direct Connection:

    Host: pgsql

    Port: 5432


🐛 Troubleshooting
Issue: 403 Forbidden Error
```bash

# Check permissions
docker compose exec -it php chmod -R 775 storage bootstrap/cache
```

Issue: Database Unreachable
```bash
# Check if PostgreSQL is running
docker-compose ps pgsql

To test sql in dev for example

docker compose exec pgsql psql -U pstore -d pstore_dev_db
```
Issue: Dependencies Not Installed

```bash

# Install Composer manually
docker exec -it pstore_php composer install

```

📄 License

This project is licensed under the MIT License - see the LICENSE file for details.
👥 Authors

    Areisto Team - Gaza 

🎯 Project Status

Active Development - Currently in development phase