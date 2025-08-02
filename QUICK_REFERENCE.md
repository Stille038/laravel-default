# 🚀 Quick Reference Card

## Essential Commands
```bash
# Start development
npm run dev              # Watch for changes (keep running)
php artisan serve        # Start Laravel server

# Build for production  
npm run build           # Compile assets

# Laravel helpers
php artisan make:controller MyController
php artisan make:model MyModel
php artisan route:list  # See all routes
```

## Most Used Tailwind Classes
```html
<!-- Colors -->
bg-blue-500 text-white bg-gray-100 text-gray-900

<!-- Spacing -->
p-4 m-4 px-6 py-2 mt-8 mb-4

<!-- Layout -->
flex justify-center items-center
grid grid-cols-3 gap-4
container mx-auto

<!-- Responsive -->
sm:text-lg md:text-xl lg:text-2xl
sm:flex-row md:grid-cols-2 lg:grid-cols-4

<!-- Interactions -->
hover:bg-blue-600 focus:ring-2 transition-colors
```

## Custom Classes (Your Variables)
```html
<!-- Buttons -->
<button class="btn-primary">Primary</button>
<button class="btn-secondary">Secondary</button>
<button class="btn-tertiary">Tertiary</button>

<!-- Card -->
<div class="card">Content here</div>

<!-- Container -->
<div class="custom-container">Responsive container</div>
```

## File Locations
- **Pages**: `resources/views/*.blade.php`
- **Routes**: `routes/web.php`
- **CSS Variables**: `resources/css/variables.css`
- **Main CSS**: `resources/css/app.css`
- **Config**: `tailwind.config.js`

## URLs
- **Main Site**: http://localhost:8000
- **Demo Page**: http://localhost:8000/demo
- **Vite Server**: http://localhost:5173 (auto-opens)

---
**Keep this handy while coding! 📌**
