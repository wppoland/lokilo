<?php
/**
 * PRO upsell content, generated from the plogins.com registry by
 * scripts/gen-pro-upsell.mjs. The admin upsell renders this; curate the
 * feature list to fit this plugin's settings screen (do not invent features).
 *
 * @package lokilo-pro
 */

defined('ABSPATH') || exit;

return [
    'name'       => 'Lokilo Pro',
    'url'        => 'https://plogins.com/lokilo-pro/pricing/',
    'campaign'   => 'lokilo',
    'locales'    => ['pl', 'de', 'es'],
    'sellable'   => true,
    'price_from' => 29,
    'currency'   => 'EUR',
    'lead'       => [
        'en' => 'Interactive map, region grouping and bulk CSV import. Feature-complete PRO.',
        'pl' => 'Interaktywna mapa, grupowanie po regionach i import zbiorczy z CSV. Kompletna wersja PRO.',
    ],
    'features'   => [
        [
            'en' => ['title' => 'Interactive map', 'desc' => 'An embedded map with pins for every location with a latitude and longitude entered, via [locator_map], built on OpenStreetMap tiles.'],
            'pl' => ['title' => 'Interaktywna mapa', 'desc' => 'Osadzona mapa z pinezkami dla każdej lokalizacji z wpisanymi współrzędnymi, przez shortcode [locator_map], na kafelkach OpenStreetMap.'],
        ],
        [
            'en' => ['title' => 'Region grouping', 'desc' => 'Group [lokilo] list entries by a Region (Pro) field, with country fallback for unlabelled stores.'],
            'pl' => ['title' => 'Grupowanie po regionach', 'desc' => 'Grupuj lokalizacje po regionie lub kraju na liście [lokilo], aby duże katalogi pozostały czytelne.'],
        ],
        [
            'en' => ['title' => 'Bulk import', 'desc' => 'Import or update locations from CSV on WooCommerce > Lokilo Import instead of adding each store by hand.'],
            'pl' => ['title' => 'Import zbiorczy', 'desc' => 'Importuj lub aktualizuj lokalizacje z pliku CSV na ekranie WooCommerce > Lokilo Import.'],
        ],
    ],
];
