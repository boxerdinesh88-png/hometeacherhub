# HomeTeacherHub (Laravel)

Home tuition platform: public enquiry and tutor signup pages, teacher dashboard (leads, unlock, plans, invoices), and an admin CRM.

## Run locally

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Demo logins (seed data only): `admin@example.com` and `teacher@example.com`, password `password`. Change these before any real use.

## GitHub Pages demo

The `docs/` folder is a static copy of the public pages (no login, no database). GitHub Pages cannot run PHP, so forms there do nothing except show a message.
