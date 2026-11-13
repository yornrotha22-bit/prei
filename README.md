# ព្រៃ — គេហទំព័រទេសចរណ៍ និងផ្ទាំងគ្រប់គ្រង (Laravel + Filament)

គេហទំព័រទេសចរណ៍ពីរភាសា (ខ្មែរ/អង់គ្លេស) សម្រាប់តំបន់ព្រៃ ព្រមទាំងផ្ទាំងគ្រប់គ្រងមាតិកាពេញលេញ។

- **Backend:** Laravel 13 · PHP 8.5 · PostgreSQL
- **Admin:** Filament v5 · FilamentShield (Spatie Permission)
- **មាតិកាពីរភាសា:** spatie/laravel-translatable (`field.km` / `field.en`)
- **រូបភាព:** បំប្លែងជា WebP ស្វ័យប្រវត្តិ (Intervention Image v4)

---

## ១. តម្រូវការ

| កម្មវិធី | ជំនាន់ |
| --- | --- |
| PHP | 8.3+ (បានសាកល្បង 8.5) |
| Composer | 2.x |
| Node.js + npm | 18+ |
| PostgreSQL | 14+ |

## ២. ការដំឡើង

```bash
composer install
npm install

cp .env.example .env
php artisan key:generate
```

កំណត់ការតភ្ជាប់ DB ក្នុង `.env`៖

```env
APP_URL=http://localhost:8000
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=prei_db
DB_USERNAME=postgres
DB_PASSWORD=****
```

សម្រាប់រូបភាពថ្មី ត្រូវបញ្ចូលព័ត៌មាន Cloudinary នៅក្នុង `.env`៖

```env
CLOUDINARY_CLOUD_NAME=your-cloud-name
CLOUDINARY_API_KEY=your-api-key
CLOUDINARY_API_SECRET=your-api-secret
CLOUDINARY_FOLDER=prei
```

យកតម្លៃទាំងនេះពី Cloudinary Dashboard។ រូបភាពដែល upload ពី admin នឹងរក្សាទុកជា WebP នៅ Cloudinary; រូបភាពចាស់នៅ local storage នៅតែអាចប្រើបាន។ ឯកសារ GPX/PDF និង favicon នៅតែរក្សាទុកលើ local storage។

បន្ទាប់មក៖

```bash
php artisan migrate --seed
npm run build         # ឬ npm run dev ពេលអភិវឌ្ឍន៍
php artisan storage:link
php artisan serve
```

## ៣. គណនីសាកល្បង

| គណនី | អ៊ីមែល | ពាក្យសម្ងាត់ | តួនាទី |
| --- | --- | --- | --- |
| Super Admin | `admin@prei.test` | `password` | `super_admin` |
| Editor | `editor@prei.test` | `password` | `editor` |

> អ្នកប្រើប្រាស់ត្រូវមាន **តួនាទី** និង `is_active = true` ទើបចូល `/admin` បាន។
> ព័ត៌មានលម្អិតសម្រាប់អ្នកគ្រប់គ្រង៖ មើល [ADMIN.md](ADMIN.md)

## ៤. Routes សាធារណៈ

| Route | ការពិពណ៌នា |
| --- | --- |
| `/` | ទំព័រដើម (banner, ប្រភេទ, គោលដៅណែនាំ) |
| `/destinations` | បញ្ជីគោលដៅ + តម្រង (ប្រភេទ, កម្រិត, ស្វែងរក) |
| `/destinations/{slug}` | ព័ត៌មានលម្អិតគោលដៅ (+ រាប់ចំនួនមើល) |
| `/experiences` | ផ្លូវដើរ · សកម្មភាព · កន្លែងស្នាក់នៅ · ភោជនីយដ្ឋាន |
| `/itineraries`, `/itineraries/{slug}` | កម្មវិធីដំណើរ និងកាលវិភាគប្រចាំថ្ងៃ |
| `/posts`, `/posts/{slug}` | អត្ថបទ និងព័ត៌មាន |
| `/events` | ព្រឹត្តិការណ៍ (នឹងមកដល់ / កន្លងមក) |
| `/faqs` | សំណួរញឹកញាប់ |
| `/gallery` | វិចិត្រសាលរូបភាព |
| `/contact` | ទម្រង់ទំនាក់ទំនង → ប្រអប់សារក្នុង admin |
| `/pages/{slug}` | ទំព័រកំណត់ដោយ admin (`about`, `travel-info`, …) |
| `/sitemap.xml` | Sitemap សម្រាប់ SEO |
| `/admin` | ផ្ទាំងគ្រប់គ្រង (Filament) |

ភាសា៖ បន្ថែម `?lang=en` ឬ `?lang=km` — ជម្រើសត្រូវរក្សាទុកក្នុង session។

## ៥. រចនាសម្ព័ន្ធសំខាន់

```
app/
  Filament/            # Resources, Pages (Settings), Widgets, Support (ImageUpload, TranslationFields)
  Http/Controllers/    # Home, Destination, Experience, Itinerary, Post, Event, Faq, Gallery, Page, Contact, Sitemap
  Http/Middleware/     # SetLocale (km/en)
  Models/              # Destination, Trail, Activity, Accommodation, Restaurant, Itinerary, Post, Event, Faq, Page, Banner, Gallery, Setting, ContactMessage, User
  Policies/            # Shield-generated policies
lang/{km,en}/          # admin.php (admin UI) · site.php (public UI)
resources/views/
  layouts/public.blade.php
  components/          # page-hero, destination-card
  partials/            # pagination
  pages/               # home, destinations, experiences, itineraries, posts, events, faqs, gallery, page, contact
database/seeders/      # ទិន្នន័យគំរូ + តួនាទី/សិទ្ធិ + គណនីសាកល្បង
```

## ៦. ការធ្វើតេស្ត និងទម្រង់កូដ

```bash
php artisan test --compact
vendor/bin/phpunit tests/Feature/PublicPagesTest.php
vendor/bin/pint --format agent     # ទម្រង់កូដ (PSR-12)
```

## ៧. ចំណាំបច្ចេកទេស

- **PostgreSQL:** មិនតម្រៀបតាម column ប្រភេទ `json` ទេ — ប្រើ `name->km` / `name->en`។
- **រូបភាព:** upload → resize (អតិបរមា 2400px) → WebP 84 គុណភាព → Cloudinary (`CLOUDINARY_*`)។
- **CORS/Upload:** ត្រូវចូលតាម host ដូច `APP_URL` (ឧ. `localhost:8000`) ដើម្បីកុំឱ្យ FilePond បរាជ័យ។
- **Shield:** សិទ្ធិមានទម្រង់ `Verb:Entity` (ឧ. `ViewAny:Destination`) — កំណត់លើ **role** មិនមែនលើ user។
- បន្ទាប់ពីកែ CSS/JS ត្រូវរត់ `npm run build` (ឬទុក `npm run dev` ដំណើរការ)។
