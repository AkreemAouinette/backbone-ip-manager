# Guide Laravel - Inventaire routeurs avec import Excel

Objectif: creer une petite application Laravel pour tester l'import Excel d'un inventaire routeurs.  
Types routeurs utilises: `ABR`, `BNG`, `Edge business`, `Edge Voip`, `FSI`, `Core`.

Le fichier de test contient les colonnes suivantes:

| Colonne Excel | Champ base de donnees |
|---|---|
| Nom routeur | nom_routeur |
| Type routeur | type_routeur |
| Numero | numero |
| Site | site |
| Gouvernorat | gouvernorat |
| Adresse / POP | adresse_pop |
| IP management | ip_management |
| Vendor | vendor |
| Modele | modele |
| Statut | statut |
| Commentaire | commentaire |

Quand l'encadrant donnera son vrai fichier Excel, il faut garder les memes colonnes ou adapter la classe `RouterDevicesImport`.

Sources officielles utilisees:
- Laravel 10 installation: https://laravel.com/docs/10.x
- Laravel 10 deploiement: https://laravel.com/docs/10.x/deployment
- Laravel validation: https://laravel.com/docs/10.x/validation
- Laravel Excel installation: https://docs.laravel-excel.com/3.1/getting-started/installation.html
- Laravel Excel import upload: https://docs.laravel-excel.com/4.x/imports/basics.html
- Laravel Excel validation import: https://docs.laravel-excel.com/3.1/imports/validation.html

---

## 1. Preparation Ubuntu 20.04 dans la VM

Ouvrir un terminal dans Ubuntu:

```bash
sudo apt update
sudo apt upgrade -y
sudo apt install -y software-properties-common curl unzip git nginx mysql-server
```

Laravel 10 demande PHP 8.1 ou plus. Sur Ubuntu 20.04, installe PHP 8.2 via le PPA courant:

```bash
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update
sudo apt install -y php8.2 php8.2-fpm php8.2-cli php8.2-mysql php8.2-xml php8.2-mbstring php8.2-curl php8.2-zip php8.2-gd php8.2-bcmath php8.2-intl
php -v
```

Installer Composer:

```bash
cd /tmp
curl -sS https://getcomposer.org/installer -o composer-setup.php
sudo php composer-setup.php --install-dir=/usr/local/bin --filename=composer
composer --version
```

Configurer MySQL:

```bash
sudo mysql
```

Dans MySQL:

```sql
CREATE DATABASE router_inventory CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'router_user'@'localhost' IDENTIFIED BY 'router_password';
GRANT ALL PRIVILEGES ON router_inventory.* TO 'router_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

---

## 2. Creation du projet Laravel

```bash
cd /var/www
sudo chown -R $USER:www-data /var/www
composer create-project "laravel/laravel:^10.0" router-inventory
cd router-inventory
composer require maatwebsite/excel
php artisan vendor:publish --provider="Maatwebsite\\Excel\\ExcelServiceProvider" --tag=config
```

Configurer `.env`:

```env
APP_NAME="Inventaire Routeurs"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=router_inventory
DB_USERNAME=router_user
DB_PASSWORD=router_password
```

Puis:

```bash
php artisan key:generate
```

---

## 3. Migration de la table routeurs

Creer la migration:

```bash
php artisan make:model RouterDevice -m
```

Remplacer le fichier `database/migrations/xxxx_xx_xx_xxxxxx_create_router_devices_table.php` par:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('router_devices', function (Blueprint $table) {
            $table->id();
            $table->string('nom_routeur')->unique();
            $table->string('type_routeur', 50);
            $table->unsignedInteger('numero')->nullable();
            $table->string('site');
            $table->string('gouvernorat');
            $table->string('adresse_pop')->nullable();
            $table->ipAddress('ip_management')->nullable()->unique();
            $table->string('vendor')->nullable();
            $table->string('modele')->nullable();
            $table->string('statut', 30)->default('Actif');
            $table->text('commentaire')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('router_devices');
    }
};
```

Executer:

```bash
php artisan migrate
```

---

## 4. Modele Laravel

Remplacer `app/Models/RouterDevice.php`:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class RouterDevice extends Model
{
    public const TYPES = [
        'ABR',
        'BNG',
        'Edge business',
        'Edge Voip',
        'FSI',
        'Core',
    ];

    public const STATUSES = [
        'Actif',
        'Reserve',
        'Maintenance',
        'Hors service',
    ];

    protected $fillable = [
        'nom_routeur',
        'type_routeur',
        'numero',
        'site',
        'gouvernorat',
        'adresse_pop',
        'ip_management',
        'vendor',
        'modele',
        'statut',
        'commentaire',
    ];

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['q'] ?? null, function (Builder $query, string $q) {
                $query->where(function (Builder $query) use ($q) {
                    $query->where('nom_routeur', 'like', "%{$q}%")
                        ->orWhere('site', 'like', "%{$q}%")
                        ->orWhere('ip_management', 'like', "%{$q}%")
                        ->orWhere('vendor', 'like', "%{$q}%")
                        ->orWhere('modele', 'like', "%{$q}%");
                });
            })
            ->when($filters['type'] ?? null, fn (Builder $query, string $type) => $query->where('type_routeur', $type))
            ->when($filters['gouvernorat'] ?? null, fn (Builder $query, string $gouv) => $query->where('gouvernorat', $gouv))
            ->when($filters['statut'] ?? null, fn (Builder $query, string $statut) => $query->where('statut', $statut));
    }
}
```

---

## 5. Classe d'import Excel

Creer le dossier et le fichier:

```bash
mkdir -p app/Imports
nano app/Imports/RouterDevicesImport.php
```

Code:

```php
<?php

namespace App\Imports;

use App\Models\RouterDevice;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Row;

class RouterDevicesImport implements OnEachRow, WithHeadingRow, WithValidation, SkipsEmptyRows, WithChunkReading
{
    public function onRow(Row $row): void
    {
        $data = $row->toArray();

        RouterDevice::updateOrCreate(
            ['nom_routeur' => $this->clean($data['nom_routeur'] ?? null)],
            [
                'type_routeur' => $this->normalizeType($data['type_routeur'] ?? null),
                'numero' => $this->clean($data['numero'] ?? null),
                'site' => $this->clean($data['site'] ?? null),
                'gouvernorat' => $this->clean($data['gouvernorat'] ?? null),
                'adresse_pop' => $this->clean($data['adresse_pop'] ?? null),
                'ip_management' => $this->clean($data['ip_management'] ?? null),
                'vendor' => $this->clean($data['vendor'] ?? null),
                'modele' => $this->clean($data['modele'] ?? null),
                'statut' => $this->normalizeStatus($data['statut'] ?? 'Actif'),
                'commentaire' => $this->clean($data['commentaire'] ?? null),
            ]
        );
    }

    public function rules(): array
    {
        return [
            '*.nom_routeur' => ['required', 'string', 'max:255'],
            '*.type_routeur' => ['required', Rule::in(RouterDevice::TYPES)],
            '*.numero' => ['nullable', 'integer', 'min:1'],
            '*.site' => ['required', 'string', 'max:255'],
            '*.gouvernorat' => ['required', 'string', 'max:255'],
            '*.adresse_pop' => ['nullable', 'string', 'max:255'],
            '*.ip_management' => ['nullable', 'ip', 'max:45'],
            '*.vendor' => ['nullable', 'string', 'max:255'],
            '*.modele' => ['nullable', 'string', 'max:255'],
            '*.statut' => ['nullable', Rule::in(RouterDevice::STATUSES)],
            '*.commentaire' => ['nullable', 'string'],
        ];
    }

    public function prepareForValidation($data, $index): array
    {
        $data['type_routeur'] = $this->normalizeType($data['type_routeur'] ?? null);
        $data['statut'] = $this->normalizeStatus($data['statut'] ?? 'Actif');

        return $data;
    }

    public function chunkSize(): int
    {
        return 500;
    }

    private function clean($value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private function normalizeType($value): ?string
    {
        $value = strtolower((string) $this->clean($value));

        return match ($value) {
            'abr' => 'ABR',
            'bng' => 'BNG',
            'edge business', 'edgebusiness' => 'Edge business',
            'edge voip', 'edgevoip' => 'Edge Voip',
            'fsi' => 'FSI',
            'core' => 'Core',
            default => $this->clean($value),
        };
    }

    private function normalizeStatus($value): string
    {
        $value = strtolower((string) $this->clean($value));

        return match ($value) {
            'reserve', 'reserved' => 'Reserve',
            'maintenance' => 'Maintenance',
            'hors service', 'hs' => 'Hors service',
            default => 'Actif',
        };
    }
}
```

Important: avec `WithHeadingRow`, Laravel Excel transforme les titres en cles. Par exemple `Nom routeur` devient `nom_routeur` et `Adresse / POP` devient `adresse_pop`.

---

## 6. Controller

```bash
php artisan make:controller RouterDeviceController
```

Remplacer `app/Http/Controllers/RouterDeviceController.php`:

```php
<?php

namespace App\Http\Controllers;

use App\Imports\RouterDevicesImport;
use App\Models\RouterDevice;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class RouterDeviceController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['q', 'type', 'gouvernorat', 'statut']);

        $routers = RouterDevice::query()
            ->filter($filters)
            ->orderBy('gouvernorat')
            ->orderBy('site')
            ->orderBy('type_routeur')
            ->paginate(20)
            ->withQueryString();

        $gouvernorats = RouterDevice::query()
            ->select('gouvernorat')
            ->distinct()
            ->orderBy('gouvernorat')
            ->pluck('gouvernorat');

        $stats = [
            'total' => RouterDevice::count(),
            'by_type' => RouterDevice::query()
                ->selectRaw('type_routeur, COUNT(*) as total')
                ->groupBy('type_routeur')
                ->orderBy('type_routeur')
                ->pluck('total', 'type_routeur'),
            'by_status' => RouterDevice::query()
                ->selectRaw('statut, COUNT(*) as total')
                ->groupBy('statut')
                ->pluck('total', 'statut'),
        ];

        return view('routers.index', [
            'routers' => $routers,
            'types' => RouterDevice::TYPES,
            'statuses' => RouterDevice::STATUSES,
            'gouvernorats' => $gouvernorats,
            'stats' => $stats,
            'filters' => $filters,
        ]);
    }

    public function importForm()
    {
        return view('routers.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
        ]);

        try {
            Excel::import(new RouterDevicesImport(), $request->file('file'));
        } catch (ValidationException $exception) {
            return back()
                ->with('error', 'Import refuse: corrige les lignes indiquees.')
                ->with('failures', $exception->failures());
        }

        return redirect()
            ->route('routers.index')
            ->with('success', 'Inventaire importe avec succes.');
    }
}
```

---

## 7. Routes

Remplacer `routes/web.php`:

```php
<?php

use App\Http\Controllers\RouterDeviceController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/routers');

Route::get('/routers', [RouterDeviceController::class, 'index'])->name('routers.index');
Route::get('/routers/import', [RouterDeviceController::class, 'importForm'])->name('routers.import.form');
Route::post('/routers/import', [RouterDeviceController::class, 'import'])->name('routers.import');
```

---

## 8. Vues Blade

Creer:

```bash
mkdir -p resources/views/layouts resources/views/routers
```

### `resources/views/layouts/app.blade.php`

```blade
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Inventaire Routeurs') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg bg-dark navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('routers.index') }}">Inventaire Routeurs</a>
        <div class="navbar-nav">
            <a class="nav-link" href="{{ route('routers.index') }}">Liste</a>
            <a class="nav-link" href="{{ route('routers.import.form') }}">Importer Excel</a>
        </div>
    </div>
</nav>

<main class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>
</body>
</html>
```

### `resources/views/routers/import.blade.php`

```blade
@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <strong>Importer un fichier Excel</strong>
    </div>
    <div class="card-body">
        <form action="{{ route('routers.import') }}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="file" class="form-label">Fichier .xlsx, .xls ou .csv</label>
                <input type="file" name="file" id="file" class="form-control @error('file') is-invalid @enderror" required>
                @error('file')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-primary">Importer</button>
            <a href="{{ route('routers.index') }}" class="btn btn-outline-secondary">Retour</a>
        </form>
    </div>
</div>

@if (session('failures'))
    <div class="card shadow-sm mt-4">
        <div class="card-header bg-danger text-white">Erreurs dans le fichier</div>
        <div class="table-responsive">
            <table class="table table-sm table-bordered mb-0">
                <thead>
                    <tr>
                        <th>Ligne</th>
                        <th>Colonne</th>
                        <th>Erreur</th>
                        <th>Valeur</th>
                    </tr>
                </thead>
                <tbody>
                @foreach (session('failures') as $failure)
                    <tr>
                        <td>{{ $failure->row() }}</td>
                        <td>{{ $failure->attribute() }}</td>
                        <td>{{ implode(', ', $failure->errors()) }}</td>
                        <td>{{ json_encode($failure->values(), JSON_UNESCAPED_UNICODE) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
```

### `resources/views/routers/index.blade.php`

```blade
@extends('layouts.app')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-muted">Total routeurs</div>
                <div class="fs-2 fw-bold">{{ $stats['total'] }}</div>
            </div>
        </div>
    </div>
    @foreach ($types as $type)
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted">{{ $type }}</div>
                    <div class="fs-4 fw-bold">{{ $stats['by_type'][$type] ?? 0 }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="get" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Recherche nom, site, IP, modele">
            </div>
            <div class="col-md-2">
                <select name="type" class="form-select">
                    <option value="">Tous types</option>
                    @foreach ($types as $type)
                        <option value="{{ $type }}" @selected(($filters['type'] ?? '') === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="gouvernorat" class="form-select">
                    <option value="">Tous gouvernorats</option>
                    @foreach ($gouvernorats as $gouv)
                        <option value="{{ $gouv }}" @selected(($filters['gouvernorat'] ?? '') === $gouv)>{{ $gouv }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="statut" class="form-select">
                    <option value="">Tous statuts</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(($filters['statut'] ?? '') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1 d-grid">
                <button class="btn btn-primary">OK</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>Liste des routeurs</strong>
        <a href="{{ route('routers.import.form') }}" class="btn btn-sm btn-success">Importer Excel</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Nom</th>
                    <th>Type</th>
                    <th>Site</th>
                    <th>Gouvernorat</th>
                    <th>IP</th>
                    <th>Vendor</th>
                    <th>Modele</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($routers as $router)
                <tr>
                    <td>{{ $router->nom_routeur }}</td>
                    <td><span class="badge text-bg-primary">{{ $router->type_routeur }}</span></td>
                    <td>{{ $router->site }}</td>
                    <td>{{ $router->gouvernorat }}</td>
                    <td>{{ $router->ip_management }}</td>
                    <td>{{ $router->vendor }}</td>
                    <td>{{ $router->modele }}</td>
                    <td>{{ $router->statut }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">Aucun routeur trouve.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $routers->links() }}
    </div>
</div>
@endsection
```

---

## 9. Lancer le test en local

Dans la VM:

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Connaitre l'adresse IP de la VM:

```bash
ip a
```

Depuis Windows, ouvrir:

```text
http://IP_DE_LA_VM:8000
```

Puis:
1. Cliquer sur `Importer Excel`.
2. Choisir le fichier `inventaire_routeurs_test_tunisie.xlsx`.
3. Importer.
4. Verifier la liste, les filtres par type et gouvernorat.

Pour copier le fichier Excel vers la VM depuis Windows, utiliser un dossier partage VirtualBox/VMware ou `scp`:

```bash
scp inventaire_routeurs_test_tunisie.xlsx user@IP_DE_LA_VM:/home/user/
```

---

## 10. Deploiement Nginx dans Ubuntu 20

Quand l'application marche avec `php artisan serve`, configurer Nginx.

```bash
sudo chown -R www-data:www-data /var/www/router-inventory
sudo chmod -R 775 /var/www/router-inventory/storage /var/www/router-inventory/bootstrap/cache
sudo nano /etc/nginx/sites-available/router-inventory
```

Contenu:

```nginx
server {
    listen 80;
    server_name _;
    root /var/www/router-inventory/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
    }

    location ~ /\. {
        deny all;
    }
}
```

Activer le site:

```bash
sudo ln -s /etc/nginx/sites-available/router-inventory /etc/nginx/sites-enabled/router-inventory
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t
sudo systemctl reload nginx
```

Mettre l'environnement en mode propre:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Ouvrir:

```text
http://IP_DE_LA_VM
```

---

## 11. Commandes utiles de diagnostic

```bash
php artisan route:list
php artisan migrate:status
tail -f storage/logs/laravel.log
sudo tail -f /var/log/nginx/error.log
sudo systemctl status nginx
sudo systemctl status php8.2-fpm
sudo systemctl status mysql
```

Si l'import Excel echoue a cause des extensions PHP:

```bash
sudo apt install -y php8.2-zip php8.2-xml php8.2-gd php8.2-mbstring
sudo systemctl restart php8.2-fpm
```

---

## 12. Creer une image ou snapshot de la VM Ubuntu

Apres verification:

```bash
cd /var/www/router-inventory
php artisan config:cache
php artisan route:cache
php artisan view:cache
sudo systemctl restart nginx php8.2-fpm mysql
```

Eteindre proprement la VM:

```bash
sudo shutdown now
```

### VirtualBox

Option simple:
1. Selectionner la VM.
2. Cliquer sur `Snapshots`.
3. Prendre un snapshot nomme `router-inventory-ready`.

Exporter une image `.ova`:

```powershell
VBoxManage export "NOM_DE_TA_VM" -o "C:\Users\HP\Documents\router-inventory-ubuntu20.ova"
```

### VMware

Option simple:
1. Eteindre la VM.
2. Menu `VM` puis `Snapshot` puis `Take Snapshot`.
3. Nom: `router-inventory-ready`.

Pour partager la VM, utiliser `Export to OVF/OVA` si disponible.

---

## 13. Adaptation quand l'encadrant donne son Excel

Si les noms de colonnes sont differents, modifier seulement `app/Imports/RouterDevicesImport.php`.

Exemples:
- Si la colonne s'appelle `Router Name`, remplacer `nom_routeur` par la cle generee `router_name`.
- Si la colonne s'appelle `Management IP`, remplacer `ip_management` par `management_ip`.
- Si le fichier contient plusieurs feuilles, ajouter le concern `WithMultipleSheets`.

Pour tester vite apres modification:

```bash
php artisan migrate:fresh
php artisan serve --host=0.0.0.0 --port=8000
```

Puis reimporter le fichier.
