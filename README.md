# Quran club platform

Attendance and memorisation tracking for the club: a public page, a space for the administration and the teachers, and a space for students. The interface is in Arabic.

Laravel 13, Blade, Tailwind 4 and a little plain JavaScript. Needs PHP 8.4.1 or later and Node 22 (to build the assets).

## Run it on your computer

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seeder=DemoSeeder   # invented people, for trying it out
npm run build
php artisan serve
```

Then open http://127.0.0.1:8000. In the demo every password is `demo`:

| Who | Signs in with |
| --- | --- |
| Administration | `admin@nadi.example` |
| Teacher | `kamel@nadi.example` |
| Student | the registration number shown in the students list |

While changing the design, run `npm run dev` beside `php artisan serve`.

## Put it online

1. Point the domain at the `public/` folder, never at the project folder itself.
2. In `.env` set:

   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://the-domain
   SESSION_SECURE_COOKIE=true
   ```

   Keep SQLite, or set `DB_CONNECTION=mysql` with the `DB_HOST`, `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` from the host.
3. Install and prepare:

   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan key:generate       # the first time only
   php artisan migrate --force
   php artisan db:seed --force    # the first time only: club details, levels and the first administrator, nothing else
   php artisan optimize
   ```

   Without Node on the server, run `npm run build` on your computer and upload `public/build`.
4. Sign in as `admin@gmail.com` with the password `password`, and **change the password at once** from the account panel: anyone who reads this file knows it. The e-mail can be changed under "الحسابات". To choose your own from the start, run `php artisan club:admin` before `db:seed`.
5. Complete the club details in the settings, then add teachers, circles and students, in that order.

For an update: upload the new code, then run `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force` and `php artisan optimize`.

**Back up the database every day.** It holds the only copy of the attendance records. With SQLite, copy it with `sqlite3 database/database.sqlite ".backup backup.sqlite"`, not by copying the file while the site is in use.

## Install on a phone

Signed-in people on a phone are offered to install the platform; "not now" hides the offer for 14 days, and a button for it stays on the sign-in page, on the first page after it, and in the account and "more" panels. The installed app opens on the sign-in page, or in the person's own space if they are still signed in. A real installation needs HTTPS. Over plain HTTP, such as a phone opening `http://192.168.x.x:8000`, the sheet still appears but explains the browser's menu, and the result is only a shortcut. The parts are `ManifestController`, `resources/js/install.js`, `public/sw.js` and `public/offline.html`; after changing the offline page, raise the number of `CACHE` in `sw.js`.

## Good to know

- Forgotten passwords are replaced by the administration, who sees the new one once. No email is sent.
- A teacher sees only their own circles; the `visibleTo` scopes on the models decide this.
- A student's current hizb follows their latest session. Correcting an older report does not rewind it.
- Unsaved attendance is kept in the browser of the device until the report is saved.
- Do not add a folder to `public/` with the name of a page (such as `help`): the web server would hide the page.

## Tests

```bash
php artisan test
```

## User guide

The text is in `app/Support/Guide.php`. The pictures come from the demo; retake them after changing a screen:

```bash
php artisan migrate:fresh --seeder=DemoSeeder   # erases the local database
php artisan serve &
STUDENT=$(php artisan tinker --execute 'echo App\Models\Student::value("registration_number");') node tools/help-shots.js
```

The tool uses the installed Google Chrome; set `CHROME` to its path if it is somewhere else.
