# Laravel + Tailwind CSS Setup

Een complete Laravel 12 project met Tailwind CSS integratie, custom CSS variabelen en Docker ondersteuning.

## Snelle Setup

**Eén commando setup:**
```bash
# Windows
setup.bat

# Mac/Linux  
chmod +x setup.sh && ./setup.sh
```

Het setup script regelt automatisch:
- Environment configuratie (.env)
- Composer dependencies
- NPM packages
- Database setup (SQLite lokaal / MySQL Docker)
- Asset building
- Laravel key generatie
- Database migraties

## Vereisten

**Voor Docker setup (aanbevolen):**
- Git
- Docker Desktop

**Voor lokale setup:**
- Git  
- PHP 8.2+ met extensions:
  - OpenSSL
  - PDO
  - Mbstring  
  - Tokenizer
  - XML
  - Ctype
  - JSON
  - BCMath (aanbevolen)
  - Fileinfo (aanbevolen)
- Composer
- Node.js 18+

*Het setup script controleert automatisch of alle vereisten aanwezig zijn!*
```bash
## Na Setup

### Docker (Automatisch werkend na setup)
Na het uitvoeren van `setup.bat` of `setup.sh`:
- **Laravel app**: http://localhost:8000
- **phpMyAdmin**: http://localhost:8080
  - Gebruiker: sail
  - Wachtwoord: password
  - Database: laravel_tailwind

### Lokaal (Na setup.bat/setup.sh)
Na het setup script start je development servers:
```bash
php artisan serve    # Laravel op http://localhost:8000
npm run dev         # Asset watching voor development
```

## Dagelijks Gebruik

**Met Docker:**
```bash
docker-compose up -d    # Start containers
docker-compose down     # Stop containers
```

**Lokaal:**
```bash
php artisan serve       # Start Laravel
npm run dev            # Watch assets (in andere terminal)
```

## Troubleshooting

**PHP Extension problemen:**
```bash
# Windows (XAMPP/WAMP)
# Bewerk php.ini en uncomment de benodigde extensions:
extension=openssl
extension=pdo_mysql
extension=pdo_sqlite
extension=mbstring
extension=tokenizer
extension=xml
extension=ctype
extension=json
extension=bcmath
extension=fileinfo

# Start webserver opnieuw op
```

**Docker problemen:**
```bash
# Reset containers
docker-compose down
docker system prune -f
docker-compose up -d --build

# Check container logs
docker-compose logs -f
```
```

### Stap 3: Setup uitvoeren
```bash
# Windows
.\setup.bat

# Mac/Linux
chmod +x setup.sh
./setup.sh
```

### Stap 4: Laravel starten
```bash
php artisan serve
```

### Stap 5: Website bezoeken
- Website: http://localhost:8000
- Info pagina: http://localhost:8000/info

## Kleuren aanpassen

Bewerk `resources/css/variables.css` om kleuren te wijzigen:

```css
:root {
  --color-primary: #jouw-kleur;
  --color-secondary: #jouw-kleur;
  --color-tertiary: #jouw-kleur;
}
```

Na wijzigingen uitvoeren:
```bash
npm run build
```

## Tailwind CSS gebruiken

### Basis classes
```html
<div class="bg-primary text-white p-4 rounded-lg">
    Content met custom kleuren
</div>

<div class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
    Button met standaard Tailwind kleuren
</div>
```

### Custom button classes
```html
<button class="btn-primary">Primary Button</button>
<button class="btn-secondary">Secondary Button</button>
<button class="btn-tertiary">Tertiary Button</button>
```

## Development commands

```bash
# Assets watched voor wijzigingen
npm run dev

# Assets compileren voor productie
npm run build

# Laravel server starten
php artisan serve

# Nieuwe controller maken
php artisan make:controller NaamController
```

## Project structuur

```
laravel-tailwind-default/
├── resources/css/
│   ├── app.css              # Hoofd CSS bestand
│   └── variables.css        # Custom kleuren en variabelen
├── resources/views/
│   ├── welcome.blade.php    # Homepage
│   └── info.blade.php       # Info pagina
├── routes/web.php           # Routes
└── tailwind.config.js       # Tailwind configuratie
```

## Docker ondersteuning

### Database toegang (optioneel)
Voor database functionaliteit heb je een paar opties:

**Optie 1: XAMPP (Gemakkelijkst)**
1. Download XAMPP van https://www.apachefriends.org/
2. Start Apache + MySQL
3. Ga naar http://localhost/phpmyadmin

**Optie 2: Docker (geavanceerd)**
- **phpMyAdmin**: http://localhost:8080 (alleen als Docker werkt)
- **MySQL direct**: localhost:3306

**Optie 3: Zonder database**
- Laravel werkt prima zonder database voor Tailwind CSS development
- Alle frontend functionaliteit werkt normaal

### Docker commands
```bash
# Services starten (als Docker werkt)
docker-compose up -d

# Services stoppen
docker-compose down

# Logs bekijken
docker-compose logs -f

# Database toegang via terminal (als Docker werkt)
docker-compose exec mysql mysql -u laravel_user -p laravel_database
```

## Problemen oplossen

**Docker werkt niet:**
- Controleer of Docker Desktop draait
- Probeer: `docker-compose down` en dan `docker-compose up -d`

**localhost:8080 werkt niet (phpMyAdmin):**
- Docker services zijn mogelijk niet gestart
- Probeer: `docker-compose ps` om te controleren welke services draaien
- Als Docker niet werkt, gebruik SQLite database (standaard ingesteld)

**Assets worden niet geladen:**
- Controleer of `npm run dev` of `npm run build` is uitgevoerd
- Hard refresh browser (Ctrl+F5)

**Laravel server start niet:**
- Controleer of poort 8000 vrij is
- Probeer: `php artisan serve --port=8001`

**Database toegang zonder Docker:**
- Gebruik SQLite (geen aparte database server nodig)
- Database bestand: `database/database.sqlite`
- Geen phpMyAdmin beschikbaar, gebruik DB Browser voor SQLite

## Licentie

MIT License
