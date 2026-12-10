# Bilingual Core (`dg-fuadmhnr/bilingual-core`)

Shared **ID / EN parent-child translation foundation** for the `dg-fuadmhnr/bilingual-*` Filament CMS packages.

> You normally do **not** need to install this package manually—it is pulled in automatically when you install `bilingual-categories`, `bilingual-posts`, or `bilingual-pages`.

---

## Requirements

- PHP **8.2+**
- Laravel **11.x / 12.x / 13.x**
- Filament **4.x / 5.x**

---

## How the Bilingual Model Works

Instead of storing JSON columns or separate translation tables, each record has:

- `language`: `'id'` (primary/default) or `'en'` (secondary).
- `parent_id`: `null` for primary (`id`) records; points to the parent record's `id` for secondary (`en`) translations.

This keeps queries simple, SEO slugs independent per language, and Filament forms fast.

---

## Installation

```bash
composer require dg-fuadmhnr/bilingual-core
```

### Publish Configuration & Translations (Optional)

```bash
php artisan vendor:publish --tag="bilingual-core-config"
php artisan vendor:publish --tag="bilingual-core-translations"
```

### Configuration (`config/bilingual-core.php`)

```php
return [
    'default_locale' => 'id',
    'secondary_locale' => 'en',
    'locales' => [
        'id' => 'Indonesia (ID)',
        'en' => 'English (EN)',
    ],
    'user_model' => 'App\\Models\\User',
    'enable_activity_log' => false,
];
```

- **`enable_activity_log`**: Set to `true` if your project uses `spatie/laravel-activitylog` and you want automatic activity logging on CMS models.

---

## Using in Your Own Models

```php
use DgFuadmhnr\BilingualCore\Concerns\HasOptionalActivityLog;
use DgFuadmhnr\BilingualCore\Concerns\HasParentChildTranslations;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasParentChildTranslations;
    use HasOptionalActivityLog;

    protected $fillable = ['title', 'slug', 'language', 'parent_id'];
}
```

### Translation Helpers

```php
// Get the English translation (or null if none exists)
$english = $article->translation('en');

// From an English child record, get the Indonesian parent
$indonesian = $english->translation('id');

// Check record role
$article->isParentRecord(); // true if language === 'id' && parent_id === null
$article->isChildRecord();  // true if parent_id !== null
```

---

## License

MIT
