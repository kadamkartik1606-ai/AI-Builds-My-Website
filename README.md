# AI Builds My Website

AI Builds My Website is a Laravel application that turns business information and owner-provided sources into an editable, versioned business website.

## Implemented features

- Business project dashboard and business profile form.
- Existing website and Google Business Profile URLs; Instagram, Facebook, LinkedIn and YouTube links.
- TXT, PDF and DOCX upload and text extraction.
- JPG, JPEG, PNG and WEBP uploads displayed in the website gallery.
- Import readable text from a publicly accessible HTTP/HTTPS HTML or plain-text URL. Login-protected, JavaScript-rendered and redirect-only pages may not extract.
- Gemini fact extraction, human review, approval and conflict checks.
- AI website generation from approved business facts.
- Website preview, manual editing and AI regeneration of one selected section.
- New draft versions for edits; non-selected fields are checked during section regeneration.
- Publish a selected version to a public slug at `/sites/{slug}`.
- MySQL storage for projects, sources, facts and generated website versions.

## Requirements

- PHP 8.3+ and Composer 2.x.
- MySQL 8.x.
- PHP extensions: `curl`, `dom`, `fileinfo`, `iconv`, `mbstring`, `openssl`, `pdo_mysql`, `xml`, `zip`, `zlib`.
- A Gemini API key for AI features.

## Windows setup (XAMPP)

1. Extract the ZIP to `C:\Projects\ai-builds-my-website` or another folder.
2. Start MySQL. This example uses port `3307`; adjust it if your MySQL uses another port.
3. Create a database and a local application user:

   ```sql
   CREATE DATABASE ai_builds_my_website CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'ai_builder_app'@'localhost' IDENTIFIED BY 'CHOOSE_A_NEW_PASSWORD';
   GRANT ALL PRIVILEGES ON ai_builds_my_website.* TO 'ai_builder_app'@'localhost';
   FLUSH PRIVILEGES;
   ```

4. Copy `.env.example` to `.env`. Set `DB_PASSWORD` and your own `GEMINI_API_KEY`. Never commit `.env`.
5. Install PHP dependencies:

   ```powershell
   composer install
   ```

   PDF and DOCX parsing use `smalot/pdfparser` and `phpoffice/phpword`, declared in `composer.json` and `composer.lock`.
6. Generate the app key and run migrations:

   ```powershell
   php artisan key:generate
   php artisan optimize:clear
   php artisan migrate
   ```

7. Start the local server:

   ```powershell
   php artisan serve --host=127.0.0.1 --port=8000
   ```

8. Open **http://127.0.0.1:8000/**. The root URL opens the Business Projects dashboard.

## Demo flow

1. Create a business project with real information provided by its owner.
2. Add website / Google Business / social links.
3. Upload a menu, price list or other business document (PDF/DOCX/TXT), add a public website URL, and upload business photos.
4. Review the facts extracted by AI. Approve verified facts and resolve required conflicts.
5. Generate the website, preview it, edit a field and save a new version.
6. Regenerate one AI section; verify the other sections remain unchanged.
7. Publish a selected version. The preview toolbar shows the resulting public slug URL.

## Limitations and deployment notes

- URL import fetches only the exact public URL entered by the user. It is not a search-engine crawler and does not use the Google Places API. Google Business pages may block automated access or redirect; enter verified owner-provided information manually when needed.
- JavaScript-rendered pages, login-protected pages and redirect-only links may not extract.
- Photos are stored on the local disk. Configure durable object storage before cloud deployment.
- The builder/dashboard does not yet have user authentication or per-user authorization. **Use this package for a local demo only until authentication and authorization are added.** Published pages are public read-only pages for selected versions.
- `127.0.0.1` is local to the computer running Laravel. An internet-accessible public demo requires hosting and a reachable domain or public host.
- Use two real business examples only with the owners' permission and verified information; Demo Cafe is sample/test data.

## Useful commands

```powershell
php artisan route:list
php artisan migrate:status
php artisan test
php artisan optimize:clear
```

## GitHub handoff checklist

- Include source files, migrations, `composer.json`, `composer.lock`, `.env.example`, `README.md` and `DECISIONS.md`.
- Do not commit `.env`, `vendor`, customer documents/photos, database dumps or logs.
- Record a 5-minute demo showing source import, fact review, generation, editing, section regeneration and publishing.
- Include two owner-approved business demos and the public demo URL in the submission message.
