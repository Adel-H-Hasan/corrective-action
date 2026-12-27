# يوميات السفر

- `BACKEND` يحتوي Laravel والـ API والـ migration والـ seeder.
- `FRONTEND` يحتوي React وAxios.

## التشغيل

شغّل MySQL من XAMPP. من مجلد المشروع في VS Code، افتح Terminal للباك إند:

```powershell
Set-Location BACKEND/public
php -S 127.0.0.1:8000 ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
```

وافتح Terminal ثاني من مجلد المشروع للفرونت إند:

```powershell
Set-Location FRONTEND
npm.cmd run dev
```

رابط [الواجهة](http://127.0.0.1:5173/) ورابط [Laravel API](http://127.0.0.1:8000/api/entries).

## الربط

يطلب Axios الرحلات من `/api/entries` في `FRONTEND/src/App.jsx`. يمرّر Vite الطلب إلى Laravel على المنفذ 8000، حسب `FRONTEND/vite.config.js`. يقرأ Laravel جدول الرحلات ويرجع البيانات بصيغة JSON. تعرض React البيانات باستخدام `map`.

## الإعداد على جهاز آخر

أنشئ قاعدة فارغة باسم `travel_journal` عبر phpMyAdmin. من `BACKEND` نفّذ `composer install`، وانسخ `.env.example` إلى `.env` واضبط الاتصال، ثم نفّذ `php artisan key:generate` و`php artisan migrate` و`php artisan db:seed --class=TravelEntrySeeder`. من `FRONTEND` نفّذ `npm.cmd install`.
