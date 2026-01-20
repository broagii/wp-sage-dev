## **1. Yêu cầu**

- Docker & Docker Compose
- Composer
- Node.js & Yarn (container đã có sẵn)
- PHP >= 8.2



## **2. Cấu hình `.env`**

```env
DB_NAME=bedrock
DB_USER=bedrock
DB_PASSWORD=p@ssword
DB_HOST=mysql

WP_ENV=development
WP_HOME=http://localhost:8080
WP_SITEURL=http://localhost:8080/wp

```



## **3. Docker Compose**

```bash
docker compose up -d
```



## **4. Migrate database**

```bash
docker compose exec php bash

composer install

cd web/app/themes/sage/
composer install

wp acorn migrate --allow-root
wp acorn db:seed --allow-root
```

# Regenerate autoload khi tạo Component / Class / Seeder:
```bash
composer dump-autoload
```

# Clear cache nếu cần:
```bash
wp acorn optimize
wp acorn cache:clear
```

## **5. Install WP & Activate Sage Theme**

http://localhost:8080/

http://localhost:8080/wp/wp-admin/