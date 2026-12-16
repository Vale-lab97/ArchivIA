# Installazione di ArchivIA su un altro PC

Questa guida spiega come preparare l'ambiente, scaricare il progetto e installare tutte le sue dipendenze su un nuovo PC Windows.

> **Importante:** ArchivIA è già un progetto Laravel. Quando lo si scarica da GitHub non bisogna creare una nuova applicazione con `laravel new` e non bisogna reinstallare singolarmente Laravel, Fortify, Filament o gli altri pacchetti. Il comando `composer install` legge `composer.json` e `composer.lock` e installa le versioni previste dal progetto.

---

## 1. Installare gli strumenti necessari

Sul nuovo computer installare:

1. **PHP 8.2 o superiore** – ambiente di esecuzione di Laravel.
2. **Composer** – gestore delle dipendenze PHP.
3. **Node.js LTS** – necessario per gli strumenti frontend.
4. **MariaDB oppure MySQL** – database.
5. **Git** – per scaricare il repository GitHub.

Su Windows è possibile utilizzare **Laragon** per predisporre PHP e MariaDB/MySQL. Verificare che PHP e Composer siano disponibili nel `PATH` di Windows.

Aprire PowerShell o il terminale e verificare le installazioni:

```bash
php -v
composer -V
node -v
npm -v
git --version
```

Se uno dei comandi non viene riconosciuto, verificare l'installazione e la variabile `PATH`, quindi riaprire il terminale.

## 2. Scaricare ArchivIA da GitHub

Spostarsi con il terminale nella cartella in cui si desidera salvare il progetto:

```bash
git clone https://github.com/Vale-lab97/ArchivIA.git
cd ArchivIA
```

Tutti i comandi successivi devono essere eseguiti dalla cartella principale di ArchivIA, quella che contiene `artisan`, `composer.json` e `package.json`.

## 3. Installare Laravel e i pacchetti PHP del progetto

Eseguire:

```bash
composer install
```

Questo comando installa Laravel e tutti i pacchetti dichiarati nel file `composer.json`, tra cui:

| Pacchetto | Funzione |
|---|---|
| `laravel/framework` | Laravel 12, framework principale |
| `filament/filament` | Filament 5, pannello amministrativo |
| `laravel/fortify` | Funzionalità di autenticazione |
| `laravel/jetstream` | Funzionalità per la gestione degli account |
| `laravel/sanctum` | Autenticazione tramite token |
| `inertiajs/inertia-laravel` | Integrazione Inertia con Laravel |
| `spatie/laravel-permission` | Ruoli e permessi |
| `spatie/laravel-activitylog` | Registrazione delle attività |
| `spatie/laravel-medialibrary` | Gestione dei file associati ai modelli |
| `tightenco/ziggy` | Utilizzo delle route Laravel nel frontend |

Vengono installate anche le dipendenze di sviluppo dichiarate nel progetto.

Durante l'installazione Composer esegue gli script previsti dal progetto, tra cui la scoperta dei pacchetti Laravel e l'aggiornamento delle risorse Filament.

**Non eseguire nuovamente** comandi come `composer require laravel/fortify`, `composer require filament/filament` o `composer require laravel/jetstream`: questi pacchetti sono già dichiarati nel progetto e vengono installati da `composer install`.

## 4. Configurare il file `.env`

Creare il file `.env` copiando il modello `.env.example`.

In PowerShell:

```powershell
Copy-Item .env.example .env
```

Aprire `.env` e impostare i parametri dell'applicazione e del database. Esempio per MariaDB/MySQL:

```env
APP_NAME=ArchivIA
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=archivia
DB_USERNAME=root
DB_PASSWORD=
```

I valori sono esemplificativi: adattare porta, nome database, utente e password alla configurazione del nuovo PC.



## 5. Creare il database

Avviare il servizio MariaDB/MySQL dal programma utilizzato (ad esempio Laragon).

Creare un database vuoto chiamato `archivia`, oppure scegliere un altro nome e riportarlo anche in `DB_DATABASE` nel file `.env`.

Non è necessario creare manualmente le tabelle: saranno generate dalle migration.

## 6. Creare le tabelle e inserire i dati iniziali

Eseguire le migration:

```bash
php artisan migrate
```

Poi eseguire i seeder:

```bash
php artisan db:seed
```

Nel progetto il `DatabaseSeeder` richiama `MetadatiSeeder` e `UserSeeder`. I seeder inseriscono i metadati iniziali e creano gli utenti, i ruoli e i permessi previsti.

## 7. Installare Node.js e le dipendenze frontend

Node.js e npm devono essere già installati al punto 1.

Dalla cartella del progetto eseguire:

```bash
npm install
npm run build
```

`npm install` installa le dipendenze dichiarate in `package.json` (tra cui Vue, Inertia, Vite e i relativi plugin). `npm run build` genera gli asset frontend ottimizzati.

## 8. Avviare ArchivIA

Avviare il server Laravel:

```bash
php artisan serve
```

Aprire il browser all'indirizzo:

**http://127.0.0.1:8000/admin**

Per lavorare agli asset frontend in modalità sviluppo, aprire un secondo terminale nella cartella del progetto ed eseguire:

```bash
npm run dev
```

## 9. Account iniziali

Il `UserSeeder` crea i seguenti account di test:

| Ruolo | Email | Password iniziale |
|---|---|---|
| Amministratore | `admin@admin.com` | `12345678` |
| Operatore | `operatore@operatore.com` | `12345678` |
| Visualizzatore | `visualizzatore@visualizzatore.com` | `12345678` |

I permessi disponibili variano in base al ruolo. Cambiare le password prima di utilizzare l'applicazione in un ambiente condiviso o reale.

> Attenzione: eseguire nuovamente `php artisan db:seed` può aggiornare gli account creati dal seeder e reimpostarne le password ai valori iniziali.

## 10. Comandi utili in caso di problemi

Dopo aver modificato il file `.env`:

```bash
php artisan config:clear
```

Per svuotare le cache dell'applicazione:

```bash
php artisan optimize:clear
```

Se le dipendenze frontend devono essere ricostruite:

```bash
npm install
npm run build
```

Se si verifica un errore relativo a una tabella mancante, verificare la configurazione del database e lo stato delle migration:

```bash
php artisan migrate:status
```

Non utilizzare `php artisan migrate:fresh` su un database con dati da conservare: elimina tutte le tabelle e i relativi dati.

## 11. Aggiornare ArchivIA dal repository

Quando sono disponibili modifiche su GitHub, dalla cartella del progetto eseguire:

```bash
git pull
composer install
npm install
php artisan migrate
npm run build
php artisan optimize:clear
```

Eseguire `php artisan db:seed` solo se è necessario ricaricare i dati iniziali e dopo aver verificato gli effetti dei seeder.
