# ACE Interactive Journey (Laravel)

A Laravel version of the Figma Make project "Build ACE Interactive Journey".
It has a Home page, four role pages (Firm, Cosec, Assistant, Director) and the ACE AI Assistant chatbot.

## Run it on this computer (Laragon already installed)

```powershell
cd C:\laragon\www\ace-journey-laravel
php artisan serve --port=8002
```

Then open **http://127.0.0.1:8002** in Chrome.

Laragon can also show it at `http://ace-journey-laravel.test` after you right-click the Laragon tray icon and choose **Reload**.

## Run it on another computer

You need PHP 8.3+, Composer and Node.js.

```powershell
composer install
copy .env.example .env
php artisan key:generate
npm install
npm run build
php artisan serve --port=8002
```

## Where things are

| What | Where |
|---|---|
| Home page | `resources/views/home.blade.php` |
| Role pages (one template for all four) | `resources/views/role.blade.php` |
| Role texts (names, descriptions, steps) | `resources/data/roles.json` |
| Chatbot answers and labels | `resources/js/chatbot-data.json` |
| Chatbot code | `resources/js/chatbot.js` |
| Icons | `resources/js/icons.json` |
| All styling | `resources/css/app.css` |
| Routes | `routes/web.php` |

After you change a CSS or JavaScript file, run `npm run build` again (or `npm run dev` while you work).
