<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel + Tailwind CSS Setup - Overzicht</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-6xl font-bold text-gray-900 mb-4">
                🚀 Laravel + Tailwind CSS
            </h1>
            <p class="text-xl text-gray-600 mb-2">Complete Setup met Custom Variabelen</p>
            <p class="text-sm text-gray-500">Gebouwd met Laravel {{ app()->version() }} en Tailwind CSS</p>
        </div>

        <!-- Wat is dit? -->
        <div class="card mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">🎯 Wat is dit project?</h2>
            <div class="space-y-3 text-gray-700">
                <p>Dit is een <strong>kant-en-klare Laravel + Tailwind CSS setup</strong> die je direct kunt gebruiken voor nieuwe projecten!</p>
                <ul class="list-disc list-inside space-y-2 ml-4">
                    <li><strong>Laravel 12</strong> - Nieuwste versie met alle moderne features</li>
                    <li><strong>Tailwind CSS</strong> - Utility-first CSS framework voor snelle styling</li>
                    <li><strong>Custom CSS Variabelen</strong> - Gemakkelijk aanpasbare kleuren en spacing</li>
                    <li><strong>Docker Support</strong> - One-click setup met Docker Compose</li>
                    <li><strong>Hot Reload</strong> - Directe updates tijdens development</li>
                </ul>
            </div>
        </div>

        <!-- Hoe te gebruiken -->
        <div class="card mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">🛠 Hoe gebruik je dit?</h2>
            <div class="bg-gray-100 rounded-lg p-4 mb-4">
                <h3 class="font-semibold mb-2">Stap 1: Clone het project</h3>
                <code class="bg-gray-800 text-green-400 px-3 py-1 rounded text-sm">
                    git clone https://github.com/jouw-username/laravel-tailwind-default.git
                </code>
            </div>
            <div class="bg-gray-100 rounded-lg p-4 mb-4">
                <h3 class="font-semibold mb-2">Stap 2: Kopieer environment bestand</h3>
                <code class="bg-gray-800 text-green-400 px-3 py-1 rounded text-sm">
                    copy .env.example .env
                </code>
            </div>
            <div class="bg-gray-100 rounded-lg p-4">
                <h3 class="font-semibold mb-2">Stap 3: Run het setup script</h3>
                <code class="bg-gray-800 text-green-400 px-3 py-1 rounded text-sm">
                    .\setup.bat
                </code>
                <p class="text-sm text-gray-600 mt-2">Het script doet automatisch alles voor je!</p>
            </div>
        </div>

        <!-- Custom Kleuren -->
        <div class="card mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">🎨 Custom Kleuren Systeem</h2>
            
            <!-- Test beide methodes -->
            <div class="mb-6 p-4 bg-gray-100 rounded-lg">
                <h3 class="font-semibold text-lg mb-3">🧪 Test: Tailwind vs CSS Variabelen</h3>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <h4 class="font-medium mb-2">Tailwind Classes:</h4>
                        <div class="space-y-2">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded bg-primary"></div>
                                <span class="text-sm">bg-primary</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded bg-secondary"></div>
                                <span class="text-sm">bg-secondary</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded bg-tertiary"></div>
                                <span class="text-sm">bg-tertiary</span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-medium mb-2">CSS Variabelen:</h4>
                        <div class="space-y-2">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded" style="background-color: var(--color-primary)"></div>
                                <span class="text-sm">var(--color-primary)</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded" style="background-color: var(--color-secondary)"></div>
                                <span class="text-sm">var(--color-secondary)</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded" style="background-color: var(--color-tertiary)"></div>
                                <span class="text-sm">var(--color-tertiary)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="grid md:grid-cols-3 gap-6">
                <!-- Primary Colors -->
                <div>
                    <h3 class="font-semibold text-lg mb-3">Primary (Turquoise)</h3>
                    <div class="space-y-2">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded bg-primary-300"></div>
                            <span class="text-sm">bg-primary-300</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded bg-primary"></div>
                            <span class="text-sm font-semibold">bg-primary (hoofd)</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded bg-primary-700"></div>
                            <span class="text-sm">bg-primary-700</span>
                        </div>
                    </div>
                </div>

                <!-- Secondary Colors -->
                <div>
                    <h3 class="font-semibold text-lg mb-3">Secondary (Light Green)</h3>
                    <div class="space-y-2">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded bg-secondary-300"></div>
                            <span class="text-sm">bg-secondary-300</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded bg-secondary"></div>
                            <span class="text-sm font-semibold">bg-secondary (hoofd)</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded bg-secondary-700"></div>
                            <span class="text-sm">bg-secondary-700</span>
                        </div>
                    </div>
                </div>

                <!-- Tertiary Colors -->
                <div>
                    <h3 class="font-semibold text-lg mb-3">Tertiary (Medium Green)</h3>
                    <div class="space-y-2">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded bg-tertiary-300"></div>
                            <span class="text-sm">bg-tertiary-300</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded bg-tertiary"></div>
                            <span class="text-sm font-semibold">bg-tertiary (hoofd)</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded bg-tertiary-700"></div>
                            <span class="text-sm">bg-tertiary-700</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                <p class="text-sm text-blue-800">
                    <strong>💡 Tip:</strong> Pas deze kleuren aan in <code class="bg-blue-200 px-2 py-1 rounded">resources/css/variables.css</code>
                </p>
            </div>
        </div>

        <!-- Custom Button Classes -->
        <div class="card mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">🔘 Custom Button Classes</h2>
            
            <div class="space-y-4">
                <div class="flex flex-wrap gap-4 items-center">
                    <button class="btn-primary">Primary Button</button>
                    <code class="bg-gray-100 px-3 py-1 rounded text-sm">class="btn-primary"</code>
                </div>
                
                <div class="flex flex-wrap gap-4 items-center">
                    <button class="btn-secondary">Secondary Button</button>
                    <code class="bg-gray-100 px-3 py-1 rounded text-sm">class="btn-secondary"</code>
                </div>
                
                <div class="flex flex-wrap gap-4 items-center">
                    <button class="btn-tertiary">Tertiary Button</button>
                    <code class="bg-gray-100 px-3 py-1 rounded text-sm">class="btn-tertiary"</code>
                </div>
            </div>

            <div class="mt-6 p-4 bg-green-50 rounded-lg">
                <p class="text-sm text-green-800">
                    <strong>✨ Features:</strong> Alle buttons hebben automatisch hover effects en zijn responsive!
                </p>
            </div>
        </div>

        <!-- Tailwind Utility Classes -->
        <div class="card mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">⚡ Meest Gebruikte Tailwind Classes</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-semibold text-lg mb-3">Layout & Spacing</h3>
                    <div class="space-y-2 text-sm">
                        <div><code class="bg-gray-100 px-2 py-1 rounded">flex justify-center items-center</code> - Centreer content</div>
                        <div><code class="bg-gray-100 px-2 py-1 rounded">grid grid-cols-3 gap-4</code> - 3-kolom grid</div>
                        <div><code class="bg-gray-100 px-2 py-1 rounded">p-4 m-4</code> - Padding en margin</div>
                        <div><code class="bg-gray-100 px-2 py-1 rounded">container mx-auto</code> - Gecentreerde container</div>
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-lg mb-3">Styling</h3>
                    <div class="space-y-2 text-sm">
                        <div><code class="bg-gray-100 px-2 py-1 rounded">bg-blue-500 text-white</code> - Background en text kleur</div>
                        <div><code class="bg-gray-100 px-2 py-1 rounded">rounded-lg shadow-md</code> - Afgeronde hoeken en schaduw</div>
                        <div><code class="bg-gray-100 px-2 py-1 rounded">hover:bg-blue-600</code> - Hover effect</div>
                        <div><code class="bg-gray-100 px-2 py-1 rounded">transition-colors</code> - Smooth animaties</div>
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-lg mb-3">Responsive Design</h3>
                    <div class="space-y-2 text-sm">
                        <div><code class="bg-gray-100 px-2 py-1 rounded">sm:text-lg md:text-xl</code> - Responsive tekst</div>
                        <div><code class="bg-gray-100 px-2 py-1 rounded">lg:grid-cols-4</code> - Desktop: 4 kolommen</div>
                        <div><code class="bg-gray-100 px-2 py-1 rounded">hidden md:block</code> - Alleen op desktop</div>
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-lg mb-3">Typography</h3>
                    <div class="space-y-2 text-sm">
                        <div><code class="bg-gray-100 px-2 py-1 rounded">text-4xl font-bold</code> - Grote vetgedrukte tekst</div>
                        <div><code class="bg-gray-100 px-2 py-1 rounded">text-gray-600</code> - Grijze tekst</div>
                        <div><code class="bg-gray-100 px-2 py-1 rounded">text-center</code> - Gecentreerde tekst</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Custom Variabelen -->
        <div class="card mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">📐 Custom CSS Variabelen</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-semibold text-lg mb-3">Container Widths</h3>
                    <div class="space-y-2 text-sm">
                        <div><code class="bg-gray-100 px-2 py-1 rounded">--container-max-width-sm: 640px</code></div>
                        <div><code class="bg-gray-100 px-2 py-1 rounded">--container-max-width-md: 768px</code></div>
                        <div><code class="bg-gray-100 px-2 py-1 rounded">--container-max-width-lg: 1024px</code></div>
                        <div><code class="bg-gray-100 px-2 py-1 rounded">--container-max-width-xl: 1280px</code></div>
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-lg mb-3">Spacing</h3>
                    <div class="space-y-2 text-sm">
                        <div><code class="bg-gray-100 px-2 py-1 rounded">--spacing-xs: 0.25rem</code></div>
                        <div><code class="bg-gray-100 px-2 py-1 rounded">--spacing-sm: 0.5rem</code></div>
                        <div><code class="bg-gray-100 px-2 py-1 rounded">--spacing-md: 1rem</code></div>
                        <div><code class="bg-gray-100 px-2 py-1 rounded">--spacing-lg: 1.5rem</code></div>
                        <div><code class="bg-gray-100 px-2 py-1 rounded">--spacing-xl: 2rem</code></div>
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-lg mb-3">Border Radius</h3>
                    <div class="space-y-2 text-sm">
                        <div><code class="bg-gray-100 px-2 py-1 rounded">--border-radius-sm: 0.125rem</code></div>
                        <div><code class="bg-gray-100 px-2 py-1 rounded">--border-radius-md: 0.375rem</code></div>
                        <div><code class="bg-gray-100 px-2 py-1 rounded">--border-radius-lg: 0.5rem</code></div>
                        <div><code class="bg-gray-100 px-2 py-1 rounded">--border-radius-xl: 0.75rem</code></div>
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-lg mb-3">Shadows & Transitions</h3>
                    <div class="space-y-2 text-sm">
                        <div><code class="bg-gray-100 px-2 py-1 rounded">--shadow-sm: 0 1px 2px 0 rgba(...)</code></div>
                        <div><code class="bg-gray-100 px-2 py-1 rounded">--shadow-md: 0 4px 6px -1px rgba(...)</code></div>
                        <div><code class="bg-gray-100 px-2 py-1 rounded">--transition-fast: 0.15s ease-in-out</code></div>
                        <div><code class="bg-gray-100 px-2 py-1 rounded">--transition-normal: 0.3s ease-in-out</code></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Voorbeelden -->
        <div class="card mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">💡 Live Voorbeelden</h2>
            
            <!-- Cards Voorbeeld -->
            <div class="mb-8">
                <h3 class="font-semibold text-lg mb-4">Card Components</h3>
                <div class="grid md:grid-cols-3 gap-4">
                    <div class="card">
                        <h4 class="font-semibold mb-2">Card 1</h4>
                        <p class="text-sm text-gray-600">Dit is een card component met custom variabelen.</p>
                    </div>
                    <div class="card">
                        <h4 class="font-semibold mb-2">Card 2</h4>
                        <p class="text-sm text-gray-600">Hover over deze cards om het effect te zien!</p>
                    </div>
                    <div class="card">
                        <h4 class="font-semibold mb-2">Card 3</h4>
                        <p class="text-sm text-gray-600">Alle cards zijn responsive en toegankelijk.</p>
                    </div>
                </div>
            </div>

            <!-- Tailwind Grid Voorbeeld -->
            <div class="mb-8">
                <h3 class="font-semibold text-lg mb-4">Responsive Grid (Tailwind)</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-blue-100 p-4 rounded-lg text-center">
                        <div class="w-8 h-8 bg-blue-500 rounded mx-auto mb-2"></div>
                        <span class="text-sm">Mobile: 1 kolom</span>
                    </div>
                    <div class="bg-green-100 p-4 rounded-lg text-center">
                        <div class="w-8 h-8 bg-green-500 rounded mx-auto mb-2"></div>
                        <span class="text-sm">Tablet: 2 kolommen</span>
                    </div>
                    <div class="bg-purple-100 p-4 rounded-lg text-center">
                        <div class="w-8 h-8 bg-purple-500 rounded mx-auto mb-2"></div>
                        <span class="text-sm">Desktop: 4 kolommen</span>
                    </div>
                    <div class="bg-yellow-100 p-4 rounded-lg text-center">
                        <div class="w-8 h-8 bg-yellow-500 rounded mx-auto mb-2"></div>
                        <span class="text-sm">Automatisch responsive!</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Development Commands -->
        <div class="card mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">🛠 Development Commands</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-semibold text-lg mb-3">Dagelijkse Commands</h3>
                    <div class="space-y-3">
                        <div class="bg-gray-100 rounded p-3">
                            <code class="text-sm">php artisan serve</code>
                            <p class="text-xs text-gray-600 mt-1">Start Laravel development server</p>
                        </div>
                        <div class="bg-gray-100 rounded p-3">
                            <code class="text-sm">npm run dev</code>
                            <p class="text-xs text-gray-600 mt-1">Watch voor file changes (hot reload)</p>
                        </div>
                        <div class="bg-gray-100 rounded p-3">
                            <code class="text-sm">npm run build</code>
                            <p class="text-xs text-gray-600 mt-1">Build assets voor productie</p>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-lg mb-3">Laravel Helpers</h3>
                    <div class="space-y-3">
                        <div class="bg-gray-100 rounded p-3">
                            <code class="text-sm">php artisan make:controller NaamController</code>
                            <p class="text-xs text-gray-600 mt-1">Maak nieuwe controller</p>
                        </div>
                        <div class="bg-gray-100 rounded p-3">
                            <code class="text-sm">php artisan route:list</code>
                            <p class="text-xs text-gray-600 mt-1">Bekijk alle routes</p>
                        </div>
                        <div class="bg-gray-100 rounded p-3">
                            <code class="text-sm">php artisan cache:clear</code>
                            <p class="text-xs text-gray-600 mt-1">Clear cache</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- File Locaties -->
        <div class="card mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">📁 Belangrijke Files</h2>
            
            <div class="space-y-4">
                <div class="flex items-start space-x-3">
                    <span class="text-2xl">🎨</span>
                    <div>
                        <code class="font-semibold">resources/css/variables.css</code>
                        <p class="text-sm text-gray-600">Hier pas je alle kleuren en variabelen aan</p>
                    </div>
                </div>
                
                <div class="flex items-start space-x-3">
                    <span class="text-2xl">🌐</span>
                    <div>
                        <code class="font-semibold">resources/views/*.blade.php</code>
                        <p class="text-sm text-gray-600">Je HTML templates (deze pagina is demo.blade.php)</p>
                    </div>
                </div>
                
                <div class="flex items-start space-x-3">
                    <span class="text-2xl">🛣️</span>
                    <div>
                        <code class="font-semibold">routes/web.php</code>
                        <p class="text-sm text-gray-600">Hier voeg je nieuwe routes toe</p>
                    </div>
                </div>
                
                <div class="flex items-start space-x-3">
                    <span class="text-2xl">⚙️</span>
                    <div>
                        <code class="font-semibold">tailwind.config.js</code>
                        <p class="text-sm text-gray-600">Tailwind configuratie (al ingesteld!)</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center py-8">
            <div class="space-y-2">
                <p class="text-lg font-semibold text-gray-900">🎉 Klaar om te beginnen?</p>
                <p class="text-gray-600">Bewerk <code class="bg-gray-100 px-2 py-1 rounded">resources/views/welcome.blade.php</code> om je homepage aan te passen!</p>
                <div class="flex justify-center space-x-4 mt-4">
                    <a href="{{ url('/') }}" class="btn-primary">← Terug naar Home</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
