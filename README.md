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

Demo logins (seed data only): `admin@example.com`, `staff@example.com` (limited by the Sales role) and `teacher@example.com`, password `password`. Change these before any real use.

## Before going live

1. Set `APP_ENV=production`, `APP_DEBUG=false` and `APP_URL` to the real address. Requests for any other domain are refused.
2. Fill in the `MAIL_*` settings. Until then, emails are only written to `storage/logs/laravel.log`.
3. Add a cron job that runs every minute, otherwise tutor alert emails are never sent: `php artisan schedule:run`
4. Fill in `SITE_EMAIL`, `SITE_PHONE` and `SITE_ADDRESS`, and review the draft text in `config/policies.php`.

Tutor signup takes files up to 5 MB, so PHP needs `upload_max_filesize=6M` and `post_max_size=32M`. `public/.user.ini` sets this on most shared hosts.

## GitHub Pages demo

The `docs/` folder is a static copy of the public pages, made from the sample data (no login, no database). GitHub Pages cannot run PHP, so forms there only show a message, and the admin panel and teacher dashboard are not part of it.
