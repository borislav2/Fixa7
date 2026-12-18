# FIXA7

Онлайн магазин за мобилни аксесоари и сервиз за телефони (Laravel).

Демо: https://borislav2.github.io/Fixa7/

## Стартиране локално

```
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Началната страница е `resources/views/welcome.blade.php`, стиловете са в `public/fixa.css`.

## GitHub Pages

GitHub Pages сервира само статични файлове, затова папката `docs/` съдържа статично копие на началната страница (`index.html`, `fixa.css`, `media/`). Когато промениш `welcome.blade.php` или `fixa.css`, обнови и копието в `docs/`.

Количката и филтрите работят в браузъра. Формата за час и бутонът "Поръчай" са само демонстрация.
