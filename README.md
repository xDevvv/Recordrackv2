# RecordRack v2

RecordRack runs one school’s staff approvals, section rosters and uniform quantity reports. Open [the local application](http://127.0.0.1:8765). The working copy is in `C:\Documents\codings\Project-F`.

## Start this installation

The local SQLite database, application key, demo accounts and compiled assets are already in place. When the local server is stopped, run the following in PowerShell.

```powershell
Set-Location C:\Documents\codings\Project-F
php artisan serve --host=127.0.0.1 --port=8765
```

For a quick walkthrough, sign in with a demo email from the table below and the password stored under `RECORDRACK_DEMO_PASSWORD` in your local `.env`. To use your own administrator account, run `php artisan recordrack:create-admin`. Enter a name, a unique email and a password of at least 12 characters at the hidden prompt.

## Install a fresh local copy

The verified Windows toolchain was PHP 8.5.3, Composer 2.9.5, Node.js 24.13.0, npm 11.6.2 and SQLite 3.49.2. Use PHP with PDO SQLite, SQLite3, OpenSSL, mbstring, XML, ctype, fileinfo and the extensions required by the Composer lockfile. The application uses Laravel 13.48.0, React 19.3.1, Inertia React 3.12.0, TypeScript 5.9.3, Vite 8.4.4 and PHPUnit 12.5.50. The scaffold is the [official Laravel React starter kit](https://github.com/laravel/react-starter-kit).

Use these commands in a fresh checkout. Generate the application key once per installation.

```powershell
Set-Location C:\Documents\codings\Project-F
Copy-Item .env.example .env
composer install
composer check-platform-reqs
php artisan key:generate
if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File | Out-Null }
php artisan migrate
npm ci
npm run build
php artisan recordrack:create-admin
php artisan serve --host=127.0.0.1 --port=8765
```

### Load local demo data

In a fresh local installation, generate a private demo password once and load the fixtures. The seeder reads this setting from `.env`. Re-running the seeder preserves existing matching accounts, student numbers and sections.

```powershell
if (!(Select-String -LiteralPath .env -Pattern '^RECORDRACK_DEMO_PASSWORD=' -Quiet)) {
    $bytes = New-Object byte[] 24
    $rng = [Security.Cryptography.RandomNumberGenerator]::Create()
    $rng.GetBytes($bytes)
    $rng.Dispose()
    Add-Content .env ("`nRECORDRACK_DEMO_PASSWORD=" + [Convert]::ToBase64String($bytes))
}
php artisan config:clear
php artisan db:seed
```

| Demo email              | Access                                          |
| ----------------------- | ----------------------------------------------- |
| admin@recordrack.test   | Applications, decisions and all section rosters |
| reed@recordrack.test    | Teacher, Grade 1 Acacia                         |
| cruz@recordrack.test    | Teacher, Grade 2 Acacia                         |
| lgu@recordrack.test     | School-wide aggregate reports                   |
| pending@recordrack.test | Pending teacher application                     |

The seed creates six grades and six synthetic students. The working database also contains the browser acceptance record in Grade 3 Narra. Grades 4–6 have available sections.

## Role walkthroughs

**Administrator.** Open **Applications** and choose an applicant. For a teacher, select an available section before approving. LGU approval requires only a decision. Declining an application records the reviewer and time. History uses UTC. Open **Sections** to create a class or select its name to read its roster. The grade and stable section ID distinguish both Acacia classes.

**Teacher.** Apply using **Get Started** and select Teacher. After approval, sign in to the assigned classroom. Choose **Add student**, enter the student number using digits, including any leading zeros, record the name and gender, and select all five sizes. Save to return to the roster. Select a shortened student name to read it in full. The first card counts every student, including those whose gender is recorded as Unspecified.

**LGU.** Apply for LGU staff access or sign in with the LGU demo account. Choose the grade, optionally narrow to one section, choose a product and select **Apply filters**. The URL records the applied selection. Each size row shows quantities by recorded gender and a total. **Print report** opens the browser’s print preview for the currently displayed table. Cancel the dialog to continue with the same selection.

## Permissions and scale

An approved administrator may read named rosters school-wide. Each approved teacher can read and add students only in their assigned section. Each section has at most one teacher and each teacher has at most one section. Approved LGU staff can see grade and section names and aggregate quantities across this school. Student numbers, names and individual measurements stay out of the report response. Pending and declined applications have a status page and sign-out action.

The supported clothing sizes are XXS, XS, S, M, L, XL and XXL. Shoes use whole EU sizes 25–46 as an initial supplier assumption. Confirm the scale with the school’s supplier before real entry. Edit `config/recordrack.php` to change allowed sizes and labels. The student form, validation and report order use that configuration. Preserve the meaning of existing size codes when updating a scale. The initial recorded gender options are Female, Male and Unspecified.

## Verification

```powershell
php artisan test
composer lint:check
composer types:check
npm run check
php artisan wayfinder:generate --with-form
npm run types:check
npm run build
```

PHPUnit uses a separate in-memory SQLite database configured in `phpunit.xml`. Wayfinder generates the frontend route types during a production build. For a fresh checkout, build the assets before the first test run.

## Production preparation

Provision a separate database and application key, set `APP_ENV=production`, `APP_DEBUG=false`, the HTTPS `APP_URL` and `SESSION_SECURE_COOKIE=true`. Serve only the `public` directory using a production PHP server. Install locked dependencies, build assets, configure a real mail transport for recovery and verification, and provide writable storage and cache directories. Run `php artisan migrate --force` and create the administrator interactively. Configure backups, restores, access controls and school retention procedures before entering student records. The demo seeder runs only with `APP_ENV=local`. Keep development databases, local environment files and demo credentials outside deployment artifacts.
