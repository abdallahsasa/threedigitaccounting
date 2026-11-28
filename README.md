# Three Digit Software - Laravel + MySQL Licensing Portal

## طريقة التشغيل (XAMPP + Composer)

1. فك الضغط عن مجلد `three-digit-licensing-full` وضعه في مسار مشاريعك (مثلاً `C:\xampp\htdocs\three-digit-licensing-full`).
2. شغّل **Apache** و **MySQL** في لوحة تحكم XAMPP، وأنشئ قاعدة بيانات باسم **`three_digit_licensing`** في phpMyAdmin (أو استورد ملف `database/schema.sql`).
3. شغّل ملف **`START_WINDOWS.bat`** بنقرتين (أو نفّذ في التيرمينال: `composer install` ثم `php artisan migrate` ثم `php artisan serve --port=8001`).

## الروابط
- **واجهة الزبائن العامة:** `http://127.0.0.1:8001`
- **لوحة تحكم الإدارة المخفية:** `http://127.0.0.1:8001/admin`
- **كلمة مرور الإدارة الافتراضية:** `ThreeDigit@2026` (يمكن تغييرها من ملف `.env`).
