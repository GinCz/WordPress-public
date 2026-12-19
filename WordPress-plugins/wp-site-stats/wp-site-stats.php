<?php
/**
 * Plugin Name: Site Traffic & Visitor Analytics (VladiMIR+AI✅)
 * Plugin URI:  https://github.com/GinCz/WordPress-public/tree/main/WordPress-plugins/wp-site-stats
 * Description: Ultra-lightweight, privacy-friendly, self-hosted web analytics dashboard. Zero cookies, zero third-party tracking, zero bloat. Dedicated admin-only statistics.
 * Version:     2026-12__1.09
 * Author:      VladiMIR (GinCz) + AI
 * Author URI:  https://github.com/GinCz
 * License:     GPL-2.0-or-later
 * Update URI:  https://vladimir-ai.updates/wp-site-stats
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Text Domain: wp-site-stats
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( file_exists( __DIR__ . '/vladimir-ai-updater.php' ) ) {
    require_once __DIR__ . '/vladimir-ai-updater.php';
}

if ( file_exists( __DIR__ . '/vladimir-ai-i18n.php' ) ) {
    require_once __DIR__ . '/vladimir-ai-i18n.php';
}

// ─────────────────────────────────────────────
// 0. NATIVE MULTILINGUAL ENGINE (9 LANGUAGES)
// ─────────────────────────────────────────────

function vladimir_ss_t( $key, $lang = null ) {
    static $dict = null;
    if ( null === $dict ) {
        $dict = array(
            'menu_title' => array(
                'en' => 'Site Stats',
                'ru' => 'Статистика',
                'uk' => 'Статистика',
                'cs' => 'Statistika',
                'de' => 'Statistik',
                'fr' => 'Statistiques',
                'es' => 'Estadísticas',
                'it' => 'Statistiche',
                'pl' => 'Statystyki',
            ),
            'page_title' => array(
                'en' => 'Site Traffic & Visitor Analytics (VladiMIR+AI)',
                'ru' => 'Статистика посещаемости (VladiMIR+AI)',
                'uk' => 'Статистика відвідуваності (VladiMIR+AI)',
                'cs' => 'Statistika návštěvnosti (VladiMIR+AI)',
                'de' => 'Besucher- & Traffic-Statistiken (VladiMIR+AI)',
                'fr' => 'Statistiques de trafic et visites (VladiMIR+AI)',
                'es' => 'Estadísticas de tráfico y visitas (VladiMIR+AI)',
                'it' => 'Statistiche di traffico e visite (VladiMIR+AI)',
                'pl' => 'Statystyki ruchu i odwiedzin (VladiMIR+AI)',
            ),
            'desc' => array(
                'en' => 'Ultra-lightweight, privacy-friendly analytics without cookies or third-party tracking. Admin-only access.',
                'ru' => 'Легковесная, конфиденциальная аналитика без cookies и сторонних серверов. Доступно только администраторам.',
                'uk' => 'Легковажна, конфіденційна аналітика без cookies та сторонніх серверів. Доступно тільки адміністраторам.',
                'cs' => 'Ultralehká, diskrétní analytika bez cookies a externích služeb. Přístup pouze pro administrátory.',
                'de' => 'Ultraschlanke, datenschutzfreundliche Analyse ohne Cookies oder Drittanbieter. Nur für Administratoren.',
                'fr' => 'Analytique ultra-légère et respectueuse de la vie privée sans cookies ni traceurs tiers. Réservé aux administrateurs.',
                'es' => 'Analítica ultraligera y respetuosa con la privacidad sin cookies ni seguimiento externo. Solo para administradores.',
                'it' => 'Analisi ultraleggera e rispettosa della privacy senza cookie né tracciamento esterno. Solo per amministratori.',
                'pl' => 'Ultralekka, bezpieczna analityka bez plików cookie i zewnętrznych trackerów. Dostęp wyłącznie dla administratorów.',
            ),
            'today' => array(
                'en' => 'Today',
                'ru' => 'Сегодня',
                'uk' => 'Сьогодні',
                'cs' => 'Dnes',
                'de' => 'Heute',
                'fr' => "Aujourd'hui",
                'es' => 'Hoy',
                'it' => 'Oggi',
                'pl' => 'Dzisiaj',
            ),
            'yesterday' => array(
                'en' => 'Yesterday',
                'ru' => 'Вчера',
                'uk' => 'Вчора',
                'cs' => 'Včera',
                'de' => 'Gestern',
                'fr' => 'Hier',
                'es' => 'Ayer',
                'it' => 'Ieri',
                'pl' => 'Wczoraj',
            ),
            '7d' => array(
                'en' => '7 days',
                'ru' => '7 дней',
                'uk' => '7 днів',
                'cs' => '7 dní',
                'de' => '7 Tage',
                'fr' => '7 jours',
                'es' => '7 días',
                'it' => '7 giorni',
                'pl' => '7 dni',
            ),
            '30d' => array(
                'en' => '30 days',
                'ru' => '30 дней',
                'uk' => '30 днів',
                'cs' => '30 dní',
                'de' => '30 Tage',
                'fr' => '30 jours',
                'es' => '30 días',
                'it' => '30 giorni',
                'pl' => '30 dni',
            ),
            'last_7_days' => array(
                'en' => 'Last 7 days',
                'ru' => 'Последние 7 дней',
                'uk' => 'Останні 7 днів',
                'cs' => 'Posledních 7 dní',
                'de' => 'Letzte 7 Tage',
                'fr' => '7 derniers jours',
                'es' => 'Últimos 7 días',
                'it' => 'Ultimi 7 giorni',
                'pl' => 'Ostatnie 7 dni',
            ),
            'last_30_days' => array(
                'en' => 'Last 30 days',
                'ru' => 'Последние 30 дней',
                'uk' => 'Останні 30 днів',
                'cs' => 'Posledních 30 dní',
                'de' => 'Letzte 30 Tage',
                'fr' => '30 derniers jours',
                'es' => 'Últimos 30 días',
                'it' => 'Ultimi 30 giorni',
                'pl' => 'Ostatnie 30 dni',
            ),
            'unique_visitors' => array(
                'en' => '👥 Unique Visitors',
                'ru' => '👥 Уникальные посетители',
                'uk' => '👥 Унікальні відвідувачі',
                'cs' => '👥 Unikátní návštěvníci',
                'de' => '👥 Eindeutige Besucher',
                'fr' => '👥 Visiteurs uniques',
                'es' => '👥 Visitantes únicos',
                'it' => '👥 Visitatori unici',
                'pl' => '👥 Unikalni użytkownicy',
            ),
            'page_views' => array(
                'en' => '👁️ Pageviews',
                'ru' => '👁️ Просмотры страниц',
                'uk' => '👁️ Перегляди сторінок',
                'cs' => '👁️ Zobrazení stránek',
                'de' => '👁️ Seitenaufrufe',
                'fr' => '👁️ Pages vues',
                'es' => '👁️ Páginas vistas',
                'it' => '👁️ Pagine viste',
                'pl' => '👁️ Odsłony stron',
            ),
            'depth' => array(
                'en' => '📄 Depth (pages/visit)',
                'ru' => '📄 Глубина (стр./посетитель)',
                'uk' => '📄 Глибина (стор./відвідувач)',
                'cs' => '📄 Hloubka (str./návštěva)',
                'de' => '📄 Tiefe (Seiten/Besuch)',
                'fr' => '📄 Profondeur (pages/visite)',
                'es' => '📄 Profundidad (págs./visita)',
                'it' => '📄 Profondità (pag./visita)',
                'pl' => '📄 Głębokość (str./odwiedziny)',
            ),
            'top_source' => array(
                'en' => '🚀 Top Source',
                'ru' => '🚀 Главный источник',
                'uk' => '🚀 Головне джерело',
                'cs' => '🚀 Hlavní zdroj',
                'de' => '🚀 Top-Quelle',
                'fr' => '🚀 Source principale',
                'es' => '🚀 Fuente principal',
                'it' => '🚀 Fonte principale',
                'pl' => '🚀 Główne źródło',
            ),
            'direct' => array(
                'en' => 'Direct Traffic',
                'ru' => 'Прямые заходы',
                'uk' => 'Прямі заходи',
                'cs' => 'Přímé návštěvy',
                'de' => 'Direkter Traffic',
                'fr' => 'Trafic direct',
                'es' => 'Tráfico directo',
                'it' => 'Traffico diretto',
                'pl' => 'Ruch bezpośredni',
            ),
            'transitions' => array(
                'en' => 'visits',
                'ru' => 'переходов',
                'uk' => 'переходів',
                'cs' => 'přechodů',
                'de' => 'Besuche',
                'fr' => 'visites',
                'es' => 'visitas',
                'it' => 'visite',
                'pl' => 'przejść',
            ),
            'avg_engagement' => array(
                'en' => 'Average engagement',
                'ru' => 'Среднее вовлечение',
                'uk' => 'Середнє залучення',
                'cs' => 'Průměrné zapojení',
                'de' => 'Durchschnittliches Engagement',
                'fr' => 'Engagement moyen',
                'es' => 'Compromiso medio',
                'it' => 'Coinvolgimento medio',
                'pl' => 'Średnie zaangażowanie',
            ),
            'traffic_trend' => array(
                'en' => '📈 Traffic Trend',
                'ru' => '📈 Динамика трафика',
                'uk' => '📈 Динаміка трафіку',
                'cs' => '📈 Vývoj návštěvnosti',
                'de' => '📈 Traffic-Verlauf',
                'fr' => '📈 Évolution du trafic',
                'es' => '📈 Evolución del tráfico',
                'it' => '📈 Andamento del traffico',
                'pl' => '📈 Dynamika ruchu',
            ),
            'views_legend' => array(
                'en' => 'Pageviews',
                'ru' => 'Просмотры',
                'uk' => 'Перегляди',
                'cs' => 'Zobrazení',
                'de' => 'Seitenaufrufe',
                'fr' => 'Pages vues',
                'es' => 'Vistas',
                'it' => 'Pagine viste',
                'pl' => 'Odsłony',
            ),
            'visitors_legend' => array(
                'en' => 'Unique Visitors',
                'ru' => 'Посетители',
                'uk' => 'Відвідувачі',
                'cs' => 'Návštěvníci',
                'de' => 'Besucher',
                'fr' => 'Visiteurs',
                'es' => 'Visitantes',
                'it' => 'Visitatori',
                'pl' => 'Użytkownicy',
            ),
            'top_pages' => array(
                'en' => '📄 Top Pages',
                'ru' => '📄 Популярные страницы',
                'uk' => '📄 Популярні сторінки',
                'cs' => '📄 Oblíbené stránky',
                'de' => '📄 Beliebteste Seiten',
                'fr' => '📄 Pages populaires',
                'es' => '📄 Páginas populares',
                'it' => '📄 Pagine più visitate',
                'pl' => '📄 Najpopularniejsze strony',
            ),
            'page' => array(
                'en' => 'Page',
                'ru' => 'Страница',
                'uk' => 'Сторінка',
                'cs' => 'Stránka',
                'de' => 'Seite',
                'fr' => 'Page',
                'es' => 'Página',
                'it' => 'Pagina',
                'pl' => 'Strona',
            ),
            'hits' => array(
                'en' => 'Hits',
                'ru' => 'Хиты',
                'uk' => 'Хіти',
                'cs' => 'Zobrazení',
                'de' => 'Aufrufe',
                'fr' => 'Vues',
                'es' => 'Vistas',
                'it' => 'Viste',
                'pl' => 'Wyświetlenia',
            ),
            'uniques' => array(
                'en' => 'Uniques',
                'ru' => 'Уники',
                'uk' => 'Унікальні',
                'cs' => 'Unikáty',
                'de' => 'Eindeutig',
                'fr' => 'Uniques',
                'es' => 'Únicos',
                'it' => 'Unici',
                'pl' => 'Unikalne',
            ),
            'referrers' => array(
                'en' => '🔗 Traffic Sources (Referrers)',
                'ru' => '🔗 Источники трафика (Referrers)',
                'uk' => '🔗 Джерела трафіку (Referrers)',
                'cs' => '🔗 Zdroje návštěvnosti (Referrers)',
                'de' => '🔗 Traffic-Quellen (Referrer)',
                'fr' => '🔗 Sources de trafic (Référents)',
                'es' => '🔗 Fuentes de tráfico (Referentes)',
                'it' => '🔗 Fonti di traffico (Referrer)',
                'pl' => '🔗 Źródła ruchu (Referrers)',
            ),
            'source' => array(
                'en' => 'Source',
                'ru' => 'Источник',
                'uk' => 'Джерело',
                'cs' => 'Zdroj',
                'de' => 'Quelle',
                'fr' => 'Source',
                'es' => 'Fuente',
                'it' => 'Fonte',
                'pl' => 'Źródło',
            ),
            'geography' => array(
                'en' => '🌍 Visitor Geography',
                'ru' => '🌍 География посетителей',
                'uk' => '🌍 Географія відвідувачів',
                'cs' => '🌍 Geografie návštěvníků',
                'de' => '🌍 Besucher-Geografie',
                'fr' => '🌍 Géographie des visiteurs',
                'es' => '🌍 Geografía de visitantes',
                'it' => '🌍 Geografia dei visitatori',
                'pl' => '🌍 Geografia odwiedzających',
            ),
            'country' => array(
                'en' => 'Country',
                'ru' => 'Страна',
                'uk' => 'Країна',
                'cs' => 'Země',
                'de' => 'Land',
                'fr' => 'Pays',
                'es' => 'País',
                'it' => 'Paese',
                'pl' => 'Kraj',
            ),
            'views' => array(
                'en' => 'Views',
                'ru' => 'Просмотры',
                'uk' => 'Перегляди',
                'cs' => 'Zobrazení',
                'de' => 'Aufrufe',
                'fr' => 'Vues',
                'es' => 'Vistas',
                'it' => 'Viste',
                'pl' => 'Odsłony',
            ),
            'devices_browsers' => array(
                'en' => '📱 Devices & Browsers',
                'ru' => '📱 Устройства и браузеры',
                'uk' => '📱 Пристрої та браузери',
                'cs' => '📱 Zařízení a prohlížeče',
                'de' => '📱 Geräte & Browser',
                'fr' => '📱 Appareils & Navigateurs',
                'es' => '📱 Dispositivos y navegadores',
                'it' => '📱 Dispositivi e browser',
                'pl' => '📱 Urządzenia i przeglądarki',
            ),
            'devices' => array(
                'en' => 'Devices:',
                'ru' => 'Устройства:',
                'uk' => 'Пристрої:',
                'cs' => 'Zařízení:',
                'de' => 'Geräte:',
                'fr' => 'Appareils :',
                'es' => 'Dispositivos:',
                'it' => 'Dispositivi:',
                'pl' => 'Urządzenia:',
            ),
            'browsers' => array(
                'en' => 'Browsers:',
                'ru' => 'Браузеры:',
                'uk' => 'Браузери:',
                'cs' => 'Prohlížeče:',
                'de' => 'Browser:',
                'fr' => 'Navigateurs :',
                'es' => 'Navegadores:',
                'it' => 'Browser:',
                'pl' => 'Przeglądarki:',
            ),
            'operating_systems' => array(
                'en' => '💻 Operating Systems (OS)',
                'ru' => '💻 Операционные системы (ОС)',
                'uk' => '💻 Операційні системи (ОС)',
                'cs' => '💻 Operační systémy (OS)',
                'de' => '💻 Betriebssysteme (OS)',
                'fr' => '💻 Systèmes d’exploitation (OS)',
                'es' => '💻 Sistemas operativos (SO)',
                'it' => '💻 Sistemi operativi (OS)',
                'pl' => '💻 Systemy operacyjne (OS)',
            ),
            'os_col' => array(
                'en' => 'OS',
                'ru' => 'ОС',
                'uk' => 'ОС',
                'cs' => 'OS',
                'de' => 'OS',
                'fr' => 'OS',
                'es' => 'SO',
                'it' => 'OS',
                'pl' => 'OS',
            ),
            'peak_hours' => array(
                'en' => '🕒 Activity by Hour',
                'ru' => '🕒 Активность по часам',
                'uk' => '🕒 Активність по годинах',
                'cs' => '🕒 Aktivita podle hodin',
                'de' => '🕒 Aktivität nach Stunden',
                'fr' => '🕒 Activité par heure',
                'es' => '🕒 Actividad por horas',
                'it' => '🕒 Attività per ora',
                'pl' => '🕒 Aktywność godzinowa',
            ),
            'recent_visits' => array(
                'en' => '⚡ Recent Visits',
                'ru' => '⚡ Последние визиты',
                'uk' => '⚡ Останні візити',
                'cs' => '⚡ Poslední návštěvy',
                'de' => '⚡ Letzte Besuche',
                'fr' => '⚡ Visites récentes',
                'es' => '⚡ Visitas recientes',
                'it' => '⚡ Visite recenti',
                'pl' => '⚡ Ostatnie wizyty',
            ),
            'time_col' => array(
                'en' => 'Time',
                'ru' => 'Время',
                'uk' => 'Час',
                'cs' => 'Čas',
                'de' => 'Zeit',
                'fr' => 'Heure',
                'es' => 'Hora',
                'it' => 'Ora',
                'pl' => 'Czas',
            ),
            'no_data_period' => array(
                'en' => 'No pageviews recorded for this period yet.',
                'ru' => 'Пока нет зафиксированных переходов за выбранный период.',
                'uk' => 'Поки що немає зафіксованих переходів за вибраний період.',
                'cs' => 'Za vybrané období zatím nebyly zaznamenány žádné návštěvy.',
                'de' => 'Für diesen Zeitraum wurden noch keine Aufrufe erfasst.',
                'fr' => 'Aucune visite enregistrée pour cette période pour le moment.',
                'es' => 'Aún no se han registrado visitas para este período.',
                'it' => 'Nessuna visita registrata per questo periodo al momento.',
                'pl' => 'Brak zarejestrowanych odwiedzin w wybranym okresie.',
            ),
            'no_referrers' => array(
                'en' => 'No external referrers recorded yet (Direct / Internal traffic).',
                'ru' => 'Внешних рефереров пока не зафиксировано (прямой трафик / Direct).',
                'uk' => 'Зовнішніх реферерів поки що не зафіксовано (прямий трафік / Direct).',
                'cs' => 'Zatím nebyly zaznamenány žádné externí zdroje (přímý provoz / Direct).',
                'de' => 'Bisher wurden keine externen Referrer erfasst (Direkter Traffic).',
                'fr' => 'Aucun référent externe enregistré pour le moment (Trafic direct).',
                'es' => 'Aún no se han registrado referentes externos (Tráfico directo).',
                'it' => 'Nessun referrer esterno registrato al momento (Traffico diretto).',
                'pl' => 'Brak zewnętrznych źródeł odsyłających (ruch bezpośredni / Direct).',
            ),
            'no_countries' => array(
                'en' => 'No country data available yet.',
                'ru' => 'Данных о странах пока нет.',
                'uk' => 'Даних про країни поки що немає.',
                'cs' => 'Zatím nejsou k dispozici žádná data o zemích.',
                'de' => 'Noch keine Länderdaten verfügbar.',
                'fr' => 'Aucune donnée de pays disponible pour le moment.',
                'es' => 'Aún no hay datos de países disponibles.',
                'it' => 'Nessun dato sul paese ancora disponibile.',
                'pl' => 'Brak danych o krajach.',
            ),
            'no_data' => array(
                'en' => 'No data.',
                'ru' => 'Нет данных.',
                'uk' => 'Немає даних.',
                'cs' => 'Žádná data.',
                'de' => 'Keine Daten.',
                'fr' => 'Aucune donnée.',
                'es' => 'Sin datos.',
                'it' => 'Nessun dato.',
                'pl' => 'Brak danych.',
            ),
            'reset_btn' => array(
                'en' => '🗑️ Reset All Statistics',
                'ru' => '🗑️ Сбросить всю статистику',
                'uk' => '🗑️ Скинути всю статистику',
                'cs' => '🗑️ Resetovat veškeré statistiky',
                'de' => '🗑️ Alle Statistiken zurücksetzen',
                'fr' => '🗑️ Réinitialiser toutes les statistiques',
                'es' => '🗑️ Restablecer todas las estadísticas',
                'it' => '🗑️ Azzera tutte le statistiche',
                'pl' => '🗑️ Zresetuj wszystkie statystyki',
            ),
            'ga4_clicks_title' => array(
                'en' => 'Google Ads / GA4 Conversion Clicks',
                'ru' => 'Конверсии Google Ads / GA4 (клики)',
                'uk' => 'Конверсії Google Ads / GA4 (кліки)',
                'cs' => 'Konverze Google Ads / GA4 (kliky)',
                'de' => 'Google Ads / GA4 Conversion-Klicks',
                'fr' => 'Clics de conversion Google Ads / GA4',
                'es' => 'Clics de conversión Google Ads / GA4',
                'it' => 'Clic di conversione Google Ads / GA4',
                'pl' => 'Kliknięcia konwersji Google Ads / GA4',
            ),
            'ga4_clicks_label' => array(
                'en' => 'Track Phone, WhatsApp, Google Maps & Contacts page as GA4 events (phone_click, whatsapp_click, maps_click, contact_page_view)',
                'ru' => 'Отслеживать телефон, WhatsApp, Google Карты и страницу контактов в GA4 (phone_click, whatsapp_click, maps_click, contact_page_view)',
                'uk' => 'Відстежувати телефон, WhatsApp, Google Карти та сторінку контактів у GA4 (phone_click, whatsapp_click, maps_click, contact_page_view)',
                'cs' => 'Sledovat telefon, WhatsApp, Google Mapy a stránku kontaktů v GA4 (phone_click, whatsapp_click, maps_click, contact_page_view)',
                'de' => 'Telefon, WhatsApp, Google Maps & Kontaktseite als GA4-Ereignisse erfassen (phone_click, whatsapp_click, maps_click, contact_page_view)',
                'fr' => 'Suivre téléphone, WhatsApp, Google Maps et page contacts dans GA4 (phone_click, whatsapp_click, maps_click, contact_page_view)',
                'es' => 'Registrar teléfono, WhatsApp, Google Maps y página de contactos en GA4 (phone_click, whatsapp_click, maps_click, contact_page_view)',
                'it' => 'Traccia telefono, WhatsApp, Google Maps e pagina contatti in GA4 (phone_click, whatsapp_click, maps_click, contact_page_view)',
                'pl' => 'Śledź telefon, WhatsApp, Mapy Google i stronę kontaktów w GA4 (phone_click, whatsapp_click, maps_click, contact_page_view)',
            ),
            'ga4_clicks_desc' => array(
                'en' => 'Disabled by default. Enable only on sites running Google Ads / GA4 conversion tracking via gtag/Site Kit.',
                'ru' => 'По умолчанию выключено. Включайте только на сайтах с активной рекламой Google Ads / GA4.',
                'uk' => 'За замовчуванням вимкнено. Вмикайте лише на сайтах з активною рекламою Google Ads / GA4.',
                'cs' => 'Ve výchozím nastavení vypnuto. Zapínejte pouze na webech s aktivní reklamou Google Ads / GA4.',
                'de' => 'Standardmäßig deaktiviert. Nur auf Websites mit aktivem Google Ads / GA4 Tracking aktivieren.',
                'fr' => 'Désactivé par défaut. Activer uniquement sur les sites utilisant Google Ads / GA4.',
                'es' => 'Desactivado por defecto. Activar solo en sitios con Google Ads / GA4 activo.',
                'it' => 'Disattivato per impostazione predefinita. Attiva solo sui siti con Google Ads / GA4.',
                'pl' => 'Domyślnie wyłączone. Włącz tylko na stronach z aktywnym Google Ads / GA4.',
            ),
            'save_settings' => array(
                'en' => 'Save Settings',
                'ru' => 'Сохранить настройки',
                'uk' => 'Зберегти налаштування',
                'cs' => 'Uložit nastavení',
                'de' => 'Einstellungen speichern',
                'fr' => 'Enregistrer',
                'es' => 'Guardar ajustes',
                'it' => 'Salva impostazioni',
                'pl' => 'Zapisz ustawienia',
            ),
            'settings_saved' => array(
                'en' => 'Settings saved.',
                'ru' => 'Настройки сохранены.',
                'uk' => 'Налаштування збережено.',
                'cs' => 'Nastavení uloženo.',
                'de' => 'Einstellungen gespeichert.',
                'fr' => 'Paramètres enregistrés.',
                'es' => 'Ajustes guardados.',
                'it' => 'Impostazioni salvate.',
                'pl' => 'Ustawienia zapisane.',
            ),
            'ga4_guide_title' => array(
                'en' => 'Quick 4-step setup (for Site Kit + GA4 + Google Ads):',
                'ru' => 'Простая пошаговая настройка (Site Kit + GA4 + Google Ads):',
                'uk' => 'Просте покрокове налаштування (Site Kit + GA4 + Google Ads):',
                'cs' => 'Jednoduché nastavení ve 4 krocích (Site Kit + GA4 + Google Ads):',
                'de' => 'Einfache 4-Schritte-Einrichtung (Site Kit + GA4 + Google Ads):',
                'fr' => 'Configuration simple en 4 étapes (Site Kit + GA4 + Google Ads) :',
                'es' => 'Configuración rápida en 4 pasos (Site Kit + GA4 + Google Ads):',
                'it' => 'Configurazione rapida in 4 passaggi (Site Kit + GA4 + Google Ads):',
                'pl' => 'Prosta konfiguracja w 4 krokach (Site Kit + GA4 + Google Ads):',
            ),
            'ga4_guide_step0' => array(
                'en' => 'Connect GA4 & Search Console in Google Site Kit first (button below).',
                'ru' => 'Сначала подключите GA4 и Search Console в плагине Google Site Kit (кнопка ниже).',
                'uk' => 'Спочатку підключіть GA4 і Search Console у плагіні Google Site Kit (кнопка нижче).',
                'cs' => 'Nejprve propojte GA4 a Search Console v pluginu Google Site Kit (tlačítko níže).',
                'de' => 'Verbinden Sie zuerst GA4 & Search Console im Plugin Google Site Kit (Button unten).',
                'fr' => 'Connectez d’abord GA4 et Search Console dans Google Site Kit (bouton ci-dessous).',
                'es' => 'Primero conecte GA4 y Search Console en Google Site Kit (botón abajo).',
                'it' => 'Collega prima GA4 e Search Console in Google Site Kit (pulsante qui sotto).',
                'pl' => 'Najpierw połącz GA4 i Search Console w Google Site Kit (przycisk poniżej).',
            ),
            'ga4_guide_step1' => array(
                'en' => 'Find AW-ID: open Google Ads → Data Manager → Google Tag → Configure → Install manually → copy "AW-XXXXXXXXXX", paste above and Save.',
                'ru' => 'Где взять AW-ID: Google Ads → Менеджер данных → Тег Google → Настроить → Установить вручную → скопируйте "AW-XXXXXXXXXX", вставьте выше и сохраните.',
                'uk' => 'Де взяти AW-ID: Google Ads → Менеджер даних → Тег Google → Налаштувати → Встановити вручну → скопіюйте "AW-XXXXXXXXXX", вставте вище і збережіть.',
                'cs' => 'Kde najít AW-ID: Google Ads → Správce dat → Značka Google → Nastavit → Instalovat ručně → zkopírujte "AW-XXXXXXXXXX", vložte výše a uložte.',
                'de' => 'AW-ID finden: Google Ads → Datenmanager → Google-Tag → Konfigurieren → Manuell installieren → "AW-XXXXXXXXXX" kopieren, oben einfügen & speichern.',
                'fr' => 'Trouver AW-ID : Google Ads → Gestionnaire de données → Balise Google → Configurer → Installer manuellement → copier "AW-XXXXXXXXXX", coller ci-dessus.',
                'es' => 'Buscar AW-ID: Google Ads → Gestor de datos → Etiqueta de Google → Configurar → Instalar manualmente → copie "AW-XXXXXXXXXX", pegue arriba y guarde.',
                'it' => 'Trova AW-ID: Google Ads → Gestione dati → Tag Google → Configura → Installa manualmente → copia "AW-XXXXXXXXXX", incolla sopra e salva.',
                'pl' => 'Znajdź AW-ID: Google Ads → Menedżer danych → Tag Google → Konfiguruj → Zainstaluj ręcznie → skopiuj "AW-XXXXXXXXXX", wklej wyżej i zapisz.',
            ),
            'ga4_guide_step2' => array(
                'en' => 'Link GA4 ↔ Google Ads (Data Manager → Link GA4) and star "phone_click", "whatsapp_click", "maps_click", "contact_page_view" in GA4 → Admin → Events → Recent events.',
                'ru' => 'Свяжите GA4 ↔ Google Ads (Менеджер данных → Подключить GA4) и отметьте звёздочкой (★) "phone_click", "whatsapp_click", "maps_click", "contact_page_view" в GA4 → Администратор → События → Recent events.',
                'uk' => 'Звʼяжіть GA4 ↔ Google Ads (Менеджер даних → Підключити GA4) і позначте зірочкою (★) "phone_click", "whatsapp_click", "maps_click", "contact_page_view" у GA4 → Адміністратор → Події → Recent events.',
                'cs' => 'Propojte GA4 ↔ Google Ads (Správce dat → Připojit GA4) a označte hvězdičkou (★) "phone_click", "whatsapp_click", "maps_click", "contact_page_view" v GA4 → Správce → Události → Recent events.',
                'de' => 'Verknüpfen Sie GA4 ↔ Google Ads (Datenmanager → GA4 verknüpfen) und markieren Sie "phone_click", "whatsapp_click", "maps_click", "contact_page_view" in GA4 → Verwaltung → Ereignisse mit ★.',
                'fr' => 'Liez GA4 ↔ Google Ads (Gestionnaire de données) et marquez d’une étoile (★) "phone_click", "whatsapp_click", "maps_click", "contact_page_view" dans GA4 → Admin → Événements.',
                'es' => 'Vincule GA4 ↔ Google Ads (Gestor de datos) y marque con estrella (★) "phone_click", "whatsapp_click", "maps_click", "contact_page_view" en GA4 → Administrar → Eventos.',
                'it' => 'Collega GA4 ↔ Google Ads (Gestione dati) e contrassegna con stella (★) "phone_click", "whatsapp_click", "maps_click", "contact_page_view" in GA4 → Amministrazione → Eventi.',
                'pl' => 'Połącz GA4 ↔ Google Ads (Menedżer danych) i oznacz gwiazdką (★) "phone_click", "whatsapp_click", "maps_click", "contact_page_view" w GA4 → Administracja → Zdarzenia.',
            ),
            'ga4_guide_step3' => array(
                'en' => 'Import those 4 Key Events into Google Ads → Goals → Conversions → + New → Import → GA4 (Web) as Primary.',
                'ru' => 'Импортируйте эти 4 события в Google Ads → Цели → Конверсии → + Новое → Импорт → GA4 (Веб) как Основные.',
                'uk' => 'Імпортуйте ці 4 події в Google Ads → Цілі → Конверсії → + Нова → Імпорт → GA4 (Веб) як Основні.',
                'cs' => 'Importujte tyto 4 události do Google Ads → Cíle → Konverze → + Nová → Import → GA4 (Web) jako Primární.',
                'de' => 'Importieren Sie diese 4 Ereignisse in Google Ads → Zielvorhaben → Conversions → + Neu → Importieren → GA4 (Web) als Primär.',
                'fr' => 'Importez ces 4 événements dans Google Ads → Objectifs → Conversions → + Nouveau → Importer → GA4 (Web) en Principal.',
                'es' => 'Importe esos 4 eventos en Google Ads → Objetivos → Conversiones → + Nueva → Importar → GA4 (Web) como Principal.',
                'it' => 'Importa questi 4 eventi in Google Ads → Obiettivi → Conversioni → + Nuovo → Importa → GA4 (Web) come Principale.',
                'pl' => 'Zaimportuj te 4 zdarzenia do Google Ads → Cele → Konwersje → + Nowe → Importuj → GA4 (Web) jako Podstawowe.',
            ),
            'ga4_btn_analytics' => array(
                'en' => 'Open Google Analytics',
                'ru' => 'Открыть Google Analytics',
                'uk' => 'Відкрити Google Analytics',
                'cs' => 'Otevřít Google Analytics',
                'de' => 'Google Analytics öffnen',
                'fr' => 'Ouvrir Google Analytics',
                'es' => 'Abrir Google Analytics',
                'it' => 'Apri Google Analytics',
                'pl' => 'Otwórz Google Analytics',
            ),
            'ga4_btn_ads_link' => array(
                'en' => 'Google Ads: Data Manager',
                'ru' => 'Google Ads: Менеджер данных',
                'uk' => 'Google Ads: Менеджер даних',
                'cs' => 'Google Ads: Správce dat',
                'de' => 'Google Ads: Datenmanager',
                'fr' => 'Google Ads : Gestionnaire',
                'es' => 'Google Ads: Gestor de datos',
                'it' => 'Google Ads: Gestione dati',
                'pl' => 'Google Ads: Menedżer danych',
            ),
            'ga4_btn_ads_conv' => array(
                'en' => 'Google Ads: Conversions',
                'ru' => 'Google Ads: Конверсии',
                'uk' => 'Google Ads: Конверсії',
                'cs' => 'Google Ads: Konverze',
                'de' => 'Google Ads: Conversions',
                'fr' => 'Google Ads : Conversions',
                'es' => 'Google Ads: Conversiones',
                'it' => 'Google Ads: Conversioni',
                'pl' => 'Google Ads: Konwersje',
            ),
            'ga4_aw_id_label' => array(
                'en' => 'Google Ads Tag ID (optional, e.g. AW-123456789):',
                'ru' => 'ID тега Google Ads (необязательно, напр. AW-123456789):',
                'uk' => 'ID тегу Google Ads (необовʼязково, напр. AW-123456789):',
                'cs' => 'ID značky Google Ads (volitelné, např. AW-123456789):',
                'de' => 'Google Ads-Tag-ID (optional, z. B. AW-123456789):',
                'fr' => 'ID balise Google Ads (optionnel, ex. AW-123456789) :',
                'es' => 'ID etiqueta Google Ads (opcional, ej. AW-123456789):',
                'it' => 'ID tag Google Ads (opzionale, es. AW-123456789):',
                'pl' => 'ID tagu Google Ads (opcjonalnie, np. AW-123456789):',
            ),
            'ga4_btn_google_tag' => array(
                'en' => 'Google Tag (Find AW-ID)',
                'ru' => 'Тег Google (Найти AW-ID)',
                'uk' => 'Тег Google (Знайти AW-ID)',
                'cs' => 'Značka Google (Najít AW-ID)',
                'de' => 'Google-Tag (AW-ID finden)',
                'fr' => 'Balise Google (Trouver AW-ID)',
                'es' => 'Etiqueta Google (Buscar AW-ID)',
                'it' => 'Tag Google (Trova AW-ID)',
                'pl' => 'Tag Google (Znajdź AW-ID)',
            ),
            'reset_confirm' => array(
                'en' => 'Are you sure you want to permanently clear all site statistics history?',
                'ru' => 'Вы уверены, что хотите полностью очистить всю историю статистики?',
                'uk' => 'Ви впевнені, що хочете повністю очистити всю історію статистики?',
                'cs' => 'Opravdu chcete trvale smazat celou historii statistik?',
                'de' => 'Sind Sie sicher, dass Sie den gesamten Statistikverlauf unwiderruflich löschen möchten?',
                'fr' => "Êtes-vous sûr de vouloir effacer définitivement tout l'historique des statistiques ?",
                'es' => '¿Está seguro de que desea eliminar permanentemente todo el historial de estadísticas?',
                'it' => 'Sei sicuro di voler cancellare definitivamente tutta la cronologia delle statistiche?',
                'pl' => 'Czy na pewno chcesz trwale wyczyścić całą historię statystyk?',
            ),
            'reset_success' => array(
                'en' => 'Statistics successfully reset.',
                'ru' => 'Статистика успешно сброшена.',
                'uk' => 'Статистику успішно скинуто.',
                'cs' => 'Statistika byla úspěšně resetována.',
                'de' => 'Statistiken erfolgreich zurückgesetzt.',
                'fr' => 'Statistiques réinitialisées avec succès.',
                'es' => 'Estadísticas restablecidas con éxito.',
                'it' => 'Statistiche azzerate con successo.',
                'pl' => 'Statystyki zostały pomyślnie zresetowane.',
            ),
            'access_denied' => array(
                'en' => 'Access restricted to administrators.',
                'ru' => 'Доступ ограничен администратором.',
                'uk' => 'Доступ обмежено адміністратором.',
                'cs' => 'Přístup omezen pouze pro administrátory.',
                'de' => 'Zugriff auf Administratoren beschränkt.',
                'fr' => 'Accès restreint aux administrateurs.',
                'es' => 'Acceso restringido a administradores.',
                'it' => 'Accesso riservato agli amministratori.',
                'pl' => 'Dostęp ograniczony do administratorów.',
            ),
            'footer' => array(
                'en' => 'Developed by: VladiMIR (GinCz) + AI | Retention: 90 days (auto-purge) | Cookieless GDPR',
                'ru' => 'Разработано: VladiMIR (GinCz) + AI | Хранение: 90 дней (автоочистка) | Cookieless GDPR',
                'uk' => 'Розроблено: VladiMIR (GinCz) + AI | Зберігання: 90 днів (автоочищення) | Cookieless GDPR',
                'cs' => 'Vyvinuto: VladiMIR (GinCz) + AI | Uchovávání: 90 dní (automatické čištění) | Cookieless GDPR',
                'de' => 'Entwickelt von: VladiMIR (GinCz) + AI | Speicherung: 90 Tage (Auto-Bereinigung) | Cookieless DSGVO',
                'fr' => 'Développé par : VladiMIR (GinCz) + AI | Rétention : 90 jours (purged auto) | RGPD sans cookies',
                'es' => 'Desarrollado por: VladiMIR (GinCz) + AI | Retención: 90 días (auto-limpieza) | RGPD sin cookies',
                'it' => 'Sviluppato da: VladiMIR (GinCz) + AI | Conservazione: 90 giorni (pulizia automatica) | GDPR senza cookie',
                'pl' => 'Opracowane przez: VladiMIR (GinCz) + AI | Przechowywanie: 90 dni (autoczyszczenie) | RODO bez plików cookie',
            ),
        );
    }

    if ( null === $lang ) {
        if ( function_exists( 'vladimir_ai_i18n_lang' ) ) {
            $lang = vladimir_ai_i18n_lang();
        } else {
            $locale = function_exists( 'get_user_locale' ) ? get_user_locale() : get_locale();
            $lang = strtolower( substr( (string) $locale, 0, 2 ) );
        }
    }

    if ( isset( $dict[$key][$lang] ) ) {
        return $dict[$key][$lang];
    }
    if ( isset( $dict[$key]['en'] ) ) {
        return $dict[$key]['en'];
    }
    return $key;
}

// ─────────────────────────────────────────────
// 1. ACTIVATION & DATABASE MIGRATION
// ─────────────────────────────────────────────

register_activation_hook( __FILE__, 'vladimir_ss_activate' );
function vladimir_ss_activate() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'site_stats';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        hit_date DATE NOT NULL,
        hit_time INT UNSIGNED NOT NULL,
        page_url VARCHAR(255) NOT NULL,
        page_title VARCHAR(255) DEFAULT '',
        visitor_hash CHAR(32) NOT NULL,
        referrer VARCHAR(255) DEFAULT '',
        referrer_domain VARCHAR(100) DEFAULT '',
        device_type VARCHAR(20) NOT NULL DEFAULT 'desktop',
        browser VARCHAR(50) DEFAULT '',
        os VARCHAR(50) DEFAULT '',
        country CHAR(2) DEFAULT 'XX',
        PRIMARY KEY (id),
        KEY idx_date_page (hit_date, page_url(191)),
        KEY idx_date_visitor (hit_date, visitor_hash),
        KEY idx_hit_date (hit_date),
        KEY idx_referrer (referrer_domain)
    ) $charset_collate;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );

    if ( ! wp_next_scheduled( 'vladimir_ss_daily_cleanup_cron' ) ) {
        wp_schedule_event( time() + 3600, 'daily', 'vladimir_ss_daily_cleanup_cron' );
    }
}

register_deactivation_hook( __FILE__, 'vladimir_ss_deactivate' );
function vladimir_ss_deactivate() {
    $timestamp = wp_next_scheduled( 'vladimir_ss_daily_cleanup_cron' );
    if ( $timestamp ) {
        wp_unschedule_event( $timestamp, 'vladimir_ss_daily_cleanup_cron' );
    }
}

// Daily retention purge (retain 90 days)
add_action( 'vladimir_ss_daily_cleanup_cron', 'vladimir_ss_purge_old_data' );
function vladimir_ss_purge_old_data() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'site_stats';
    $cutoff = gmdate( 'Y-m-d', strtotime( '-90 days' ) );
    $wpdb->query( $wpdb->prepare( "DELETE FROM $table_name WHERE hit_date < %s", $cutoff ) );
}

// ─────────────────────────────────────────────
// 2. FRONTEND TRACKING BEACON
// ─────────────────────────────────────────────

add_action( 'wp_footer', 'vladimir_ss_render_tracking_script', 999 );
function vladimir_ss_render_tracking_script() {
    // Exclude logged in admins from skewing traffic statistics
    if ( is_user_logged_in() && current_user_can( 'manage_options' ) ) {
        return;
    }

    $ajax_url = admin_url( 'admin-ajax.php?action=vladimir_ss_track' );
    $nonce    = wp_create_nonce( 'vladimir_ss_track_nonce' );
    $ga4_clicks_enabled = ( get_option( 'vladimir_ss_ga4_clicks_enabled', '0' ) === '1' );
    $ads_aw_id          = preg_replace( '/[^A-Z0-9\-]/', '', strtoupper( (string) get_option( 'vladimir_ss_ads_aw_id', '' ) ) );
    if ( 0 !== strpos( $ads_aw_id, 'AW-' ) ) {
        $ads_aw_id = '';
    }
    ?>
    <script id="vladimir-ss-tracker">
    (function(){
        try {
            if (navigator.webdriver) return;
            var path = window.location.pathname + window.location.search;
            var ref  = document.referrer || '';
            var title = (document.title || '').substring(0, 150);
            var payload = JSON.stringify({
                action: 'vladimir_ss_track',
                nonce: '<?php echo esc_js( $nonce ); ?>',
                url: path,
                title: title,
                ref: ref,
                screen: (window.screen ? window.screen.width + 'x' + window.screen.height : '')
            });
            var endpoint = '<?php echo esc_url( $ajax_url ); ?>';
            if (navigator.sendBeacon) {
                var blob = new Blob([payload], {type: 'application/json'});
                navigator.sendBeacon(endpoint, blob);
            } else {
                var xhr = new XMLHttpRequest();
                xhr.open('POST', endpoint, true);
                xhr.setRequestHeader('Content-Type', 'application/json');
                xhr.send(payload);
            }
<?php if ( $ga4_clicks_enabled ) : ?>
<?php if ( ! empty( $ads_aw_id ) ) : ?>
            if (typeof window.gtag === 'function') {
                window.gtag('config', '<?php echo esc_js( $ads_aw_id ); ?>');
            } else {
                window.dataLayer = window.dataLayer || [];
                window.dataLayer.push(['config', '<?php echo esc_js( $ads_aw_id ); ?>']);
            }
<?php endif; ?>
            if (/\/(kontakt|kontakty|contact|contacts)(\/|$)/i.test(window.location.pathname || '')) {
                var cParams = { page_path: window.location.pathname || '/' };
                if (typeof window.gtag === 'function') {
                    window.gtag('event', 'contact_page_view', cParams);
                } else if (Array.isArray(window.dataLayer)) {
                    window.dataLayer.push(Object.assign({ event: 'contact_page_view' }, cParams));
                }
            }
            document.addEventListener('click', function(e) {
                var el = e.target && e.target.closest ? e.target.closest('a[href]') : null;
                if (!el) return;
                var href = el.getAttribute('href') || '';
                var ev = null;
                var params = {
                    link_url: href,
                    page_path: window.location.pathname || '/'
                };
                if (/^tel:/i.test(href)) {
                    ev = 'phone_click';
                    params.phone_number = href.replace(/^tel:/i, '').trim();
                } else if (/^whatsapp:|wa\.me\/|api\.whatsapp\.com|chat\.whatsapp\.com|web\.whatsapp\.com/i.test(href)) {
                    ev = 'whatsapp_click';
                } else if (/maps\.google\.|google\.com\/maps|goo\.gl\/maps|maps\.app\.goo\.gl/i.test(href)) {
                    ev = 'maps_click';
                }
                if (!ev) return;
                if (typeof window.gtag === 'function') {
                    window.gtag('event', ev, params);
                } else if (Array.isArray(window.dataLayer)) {
                    window.dataLayer.push(Object.assign({ event: ev }, params));
                }
            }, true);
<?php endif; ?>
        } catch(e) {}
    })();
    </script>
    <?php
}

// ─────────────────────────────────────────────
// 3. TRACKING HANDLER (AJAX BEACON)
// ─────────────────────────────────────────────

add_action( 'wp_ajax_nopriv_vladimir_ss_track', 'vladimir_ss_handle_hit' );
add_action( 'wp_ajax_vladimir_ss_track', 'vladimir_ss_handle_hit' );

function vladimir_ss_handle_hit() {
    $raw = file_get_contents( 'php://input' );
    $data = json_decode( $raw, true );
    if ( ! is_array( $data ) ) {
        $data = $_POST;
    }

    $nonce = isset( $data['nonce'] ) ? sanitize_text_field( $data['nonce'] ) : '';
    if ( ! wp_verify_nonce( $nonce, 'vladimir_ss_track_nonce' ) ) {
        wp_send_json_error( 'invalid_nonce', 403 );
    }

    $ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( $_SERVER['HTTP_USER_AGENT'] ) : '';

    // Filter out bots and crawlers
    if ( vladimir_ss_is_bot( $ua ) ) {
        wp_send_json_success( array( 'status' => 'bot_ignored' ) );
    }

    // IP Extraction (Cloudflare / Reverse Proxy aware)
    $ip = vladimir_ss_get_client_ip();

    // Rotating anonymized salt (GDPR cookieless identity)
    $salt = get_option( 'vladimir_ss_salt' );
    if ( ! $salt ) {
        $salt = wp_generate_password( 32, true, true );
        update_option( 'vladimir_ss_salt', $salt, false );
    }
    $visitor_hash = md5( $ip . $ua . gmdate('Y-m') . $salt );

    // Country extraction (Cloudflare / Server GeoIP)
    $country = 'XX';
    if ( ! empty( $_SERVER['HTTP_CF_IPCOUNTRY'] ) ) {
        $country = strtoupper( substr( sanitize_text_field( $_SERVER['HTTP_CF_IPCOUNTRY'] ), 0, 2 ) );
    } elseif ( ! empty( $_SERVER['GEOIP_COUNTRY_CODE'] ) ) {
        $country = strtoupper( substr( sanitize_text_field( $_SERVER['GEOIP_COUNTRY_CODE'] ), 0, 2 ) );
    }

    // Device, OS, Browser parsing
    $device  = vladimir_ss_detect_device( $ua );
    $browser = vladimir_ss_detect_browser( $ua );
    $os      = vladimir_ss_detect_os( $ua );

    // Page URL & Title
    $raw_url = isset( $data['url'] ) ? sanitize_text_field( $data['url'] ) : '/';
    $page_url = substr( $raw_url, 0, 255 );
    $page_title = isset( $data['title'] ) ? sanitize_text_field( substr( $data['title'], 0, 255 ) ) : '';

    // Referrer & Domain parsing
    $raw_ref = isset( $data['ref'] ) ? esc_url_raw( $data['ref'] ) : '';
    $ref_domain = '';
    if ( ! empty( $raw_ref ) ) {
        $parsed = parse_url( $raw_ref, PHP_URL_HOST );
        $ref_domain = $parsed ? preg_replace( '/^www\./i', '', strtolower( $parsed ) ) : '';
        $site_host  = parse_url( home_url(), PHP_URL_HOST );
        if ( $ref_domain === $site_host ) {
            $ref_domain = '';
        }
    }
    if ( empty( $ref_domain ) ) {
        $ref_domain = 'Direct / Internal';
    }

    global $wpdb;
    $table_name = $wpdb->prefix . 'site_stats';
    $now = current_time( 'timestamp' );
    $today = gmdate( 'Y-m-d', $now );

    $wpdb->insert(
        $table_name,
        array(
            'hit_date'        => $today,
            'hit_time'        => $now,
            'page_url'        => $page_url,
            'page_title'      => $page_title,
            'visitor_hash'    => $visitor_hash,
            'referrer'        => substr( $raw_ref, 0, 255 ),
            'referrer_domain' => substr( $ref_domain, 0, 100 ),
            'device_type'     => $device,
            'browser'         => $browser,
            'os'              => $os,
            'country'         => $country,
        ),
        array( '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
    );

    wp_send_json_success( array( 'status' => 'tracked' ) );
}

function vladimir_ss_get_client_ip() {
    $headers = array(
        'HTTP_CF_CONNECTING_IP',
        'HTTP_X_REAL_IP',
        'HTTP_X_FORWARDED_FOR',
        'REMOTE_ADDR'
    );
    foreach ( $headers as $h ) {
        if ( ! empty( $_SERVER[$h] ) ) {
            $val = explode( ',', $_SERVER[$h] );
            $ip = trim( $val[0] );
            if ( filter_var( $ip, FILTER_VALIDATE_IP ) ) {
                return $ip;
            }
        }
    }
    return '127.0.0.1';
}

function vladimir_ss_is_bot( $ua ) {
    if ( empty( $ua ) ) return true;
    $bots = array(
        'bot', 'crawl', 'spider', 'slurp', 'yandex', 'googlebot', 'bingbot',
        'duckduckbot', 'baiduspider', 'facebookexternalhit', 'twitterbot',
        'telegrambot', 'whatsapp', 'semrush', 'ahrefs', 'mj12bot', 'dotbot',
        'uptime', 'curl', 'wget', 'python', 'headlesschrome', 'phantomjs'
    );
    $pattern = '/' . implode( '|', $bots ) . '/i';
    return (bool) preg_match( $pattern, $ua );
}

function vladimir_ss_detect_device( $ua ) {
    if ( preg_match( '/tablet|ipad/i', $ua ) ) return 'tablet';
    if ( preg_match( '/mobile|iphone|android|ipod|blackberry|iemobile|opera mini/i', $ua ) ) return 'mobile';
    return 'desktop';
}

function vladimir_ss_detect_browser( $ua ) {
    if ( preg_match( '/edg/i', $ua ) ) return 'Edge';
    if ( preg_match( '/opr|opera/i', $ua ) ) return 'Opera';
    if ( preg_match( '/chrome|crios/i', $ua ) ) return 'Chrome';
    if ( preg_match( '/firefox|fxios/i', $ua ) ) return 'Firefox';
    if ( preg_match( '/safari/i', $ua ) && ! preg_match( '/chrome|crios/i', $ua ) ) return 'Safari';
    if ( preg_match( '/msie|trident/i', $ua ) ) return 'IE';
    return 'Other';
}

function vladimir_ss_detect_os( $ua ) {
    if ( preg_match( '/windows nt 10/i', $ua ) ) return 'Windows 10/11';
    if ( preg_match( '/windows nt/i', $ua ) ) return 'Windows';
    if ( preg_match( '/iphone|ipad|ipod/i', $ua ) ) return 'iOS';
    if ( preg_match( '/android/i', $ua ) ) return 'Android';
    if ( preg_match( '/macintosh|mac os x/i', $ua ) ) return 'macOS';
    if ( preg_match( '/linux/i', $ua ) ) return 'Linux';
    return 'Other';
}

// ─────────────────────────────────────────────
// 4. ADMIN DASHBOARD & MENU
// ─────────────────────────────────────────────

add_action( 'admin_menu', 'vladimir_ss_add_admin_menu' );
function vladimir_ss_add_admin_menu() {
    add_menu_page(
        vladimir_ss_t( 'page_title' ),
        vladimir_ss_t( 'menu_title' ),
        'manage_options',
        'site-stats',
        'vladimir_ss_render_dashboard',
        'dashicons-chart-area',
        3
    );
}

/**
 * Format referrer domain for compact Traffic Sources display:
 * - Preserves root domain (including multi-part TLDs like .co.uk, .com.au).
 * - Keeps at most 1 short subdomain (<= 16 chars, total <= 30 chars).
 * - Masks deep sub-sub-subdomains or long hash prefixes with "*." prefix.
 */
function vladimir_ss_format_referrer_domain( $domain ) {
    $domain = strtolower( trim( (string) $domain ) );
    $domain = preg_replace( '/^www\./i', '', $domain );

    if ( $domain === '' || $domain === 'direct / internal' || filter_var( $domain, FILTER_VALIDATE_IP ) ) {
        return $domain;
    }

    $parts = explode( '.', $domain );
    $count = count( $parts );
    if ( $count <= 2 ) {
        return $domain;
    }

    // Detect common 2-level public suffixes so root domain stays intact
    $multi_tlds = array(
        'co.uk', 'org.uk', 'ac.uk', 'gov.uk',
        'com.au', 'net.au', 'org.au',
        'com.br', 'com.tr', 'com.ua', 'co.jp', 'ne.jp',
        'co.kr', 'com.cn', 'com.pl', 'com.mx', 'co.in',
        'com.sg', 'co.za', 'co.il', 'com.es', 'com.ar',
    );
    $last_two = $parts[ $count - 2 ] . '.' . $parts[ $count - 1 ];
    $root_len = ( $count >= 3 && in_array( $last_two, $multi_tlds, true ) ) ? 3 : 2;

    $root_domain = implode( '.', array_slice( $parts, -$root_len ) );
    $sub_parts   = array_slice( $parts, 0, $count - $root_len );

    if ( empty( $sub_parts ) ) {
        return $domain;
    }

    // 1 subdomain: keep if compact, otherwise mask with *.root.tld
    if ( count( $sub_parts ) === 1 ) {
        if ( strlen( $sub_parts[0] ) <= 16 && strlen( $domain ) <= 30 ) {
            return $domain;
        }
        return '*.' . $root_domain;
    }

    // 2+ subdomains: mask deep prefix with "*." and keep nearest subdomain only if compact
    $last_sub     = end( $sub_parts );
    $with_one_sub = '*.' . $last_sub . '.' . $root_domain;
    if ( strlen( $last_sub ) <= 12 && strlen( $with_one_sub ) <= 28 ) {
        return $with_one_sub;
    }

    return '*.' . $root_domain;
}

/**
 * Classify a hit into a paid ADS channel or organic/referral display source.
 */
function vladimir_ss_classify_traffic_source( $page_url, $referrer_domain ) {
    $url = strtolower( (string) $page_url );
    $ref = strtolower( (string) $referrer_domain );

    $is_paid_utm = (bool) preg_match( '/(?:^|[?&])utm_medium=(?:cpc|ppc|paid|display|cpm)(?:&|$)/i', $url );
    $utm_source  = '';
    if ( preg_match( '/(?:^|[?&])utm_source=([^&#]+)/i', $url, $m ) ) {
        $utm_source = strtolower( urldecode( $m[1] ) );
    }

    // 1. Google ADS
    if (
        preg_match( '/(?:^|[?&])(gclid|gad_source|wbraid|gbraid|gclsrc)=/i', $url ) ||
        false !== strpos( $ref, 'googlesyndication.com' ) ||
        false !== strpos( $ref, 'doubleclick.net' ) ||
        false !== strpos( $ref, 'googleadservices.com' ) ||
        ( $is_paid_utm && false !== strpos( $utm_source, 'google' ) )
    ) {
        return array( 'label' => 'Google', 'is_ads' => true );
    }

    // 2. Seznam ADS (Sklik)
    if (
        preg_match( '/(?:^|[?&])sznclid=/i', $url ) ||
        false !== strpos( $ref, 'sklik.cz' ) ||
        ( $is_paid_utm && ( false !== strpos( $utm_source, 'seznam' ) || false !== strpos( $utm_source, 'sklik' ) ) )
    ) {
        return array( 'label' => 'Seznam', 'is_ads' => true );
    }

    // 3. Yandex ADS
    if (
        preg_match( '/(?:^|[?&])yclid=/i', $url ) ||
        false !== strpos( $ref, 'yabs.yandex' ) ||
        ( $is_paid_utm && false !== strpos( $utm_source, 'yandex' ) )
    ) {
        return array( 'label' => 'Yandex', 'is_ads' => true );
    }

    // 4. Instagram ADS vs Facebook ADS
    $has_fbclid = (bool) preg_match( '/(?:^|[?&])fbclid=/i', $url );
    if (
        ( false !== strpos( $ref, 'instagram.com' ) && ( $has_fbclid || $is_paid_utm ) ) ||
        ( $is_paid_utm && ( 'instagram' === $utm_source || 'ig' === $utm_source ) )
    ) {
        return array( 'label' => 'Instagram', 'is_ads' => true );
    }
    if (
        ( ( false !== strpos( $ref, 'facebook.com' ) || false !== strpos( $ref, 'fb.com' ) ) && ( $has_fbclid || $is_paid_utm ) ) ||
        ( $is_paid_utm && ( false !== strpos( $utm_source, 'facebook' ) || 'fb' === $utm_source || 'meta' === $utm_source ) )
    ) {
        return array( 'label' => 'Facebook', 'is_ads' => true );
    }
    if ( $has_fbclid ) {
        return array( 'label' => 'Facebook / IG', 'is_ads' => true );
    }

    // 5. Any other paid UTM source
    if ( $is_paid_utm && '' !== $utm_source ) {
        return array( 'label' => ucfirst( $utm_source ), 'is_ads' => true );
    }

    // 6. Organic / Referral
    if ( '' === $ref || 'direct / internal' === $ref ) {
        return null;
    }

    return array(
        'label'  => vladimir_ss_format_referrer_domain( $referrer_domain ),
        'is_ads' => false,
    );
}

/**
 * Aggregate raw hit rows into top traffic sources (including ADS channels) with unique visitors.
 */
function vladimir_ss_aggregate_traffic_sources( $rows, $limit = 10 ) {
    if ( empty( $rows ) || ! is_array( $rows ) ) {
        return array();
    }

    $grouped = array();
    foreach ( $rows as $row ) {
        $url  = isset( $row['page_url'] ) ? (string) $row['page_url'] : '';
        $raw  = isset( $row['referrer_domain'] ) ? (string) $row['referrer_domain'] : '';
        $hash = isset( $row['visitor_hash'] ) ? (string) $row['visitor_hash'] : '';

        $classified = vladimir_ss_classify_traffic_source( $url, $raw );
        if ( null === $classified ) {
            continue;
        }

        $key = ( $classified['is_ads'] ? 'ADS:' : 'ORG:' ) . $classified['label'];
        if ( ! isset( $grouped[ $key ] ) ) {
            $grouped[ $key ] = array(
                'referrer_domain' => $classified['label'] . ( $classified['is_ads'] ? ' ADS' : '' ),
                'display_name'    => $classified['label'],
                'is_ads'          => $classified['is_ads'],
                'views'           => 0,
                'visitors_map'    => array(),
                'raw_domains'     => array(),
            );
        }
        $grouped[ $key ]['views']++;
        if ( '' !== $hash ) {
            $grouped[ $key ]['visitors_map'][ $hash ] = true;
        }
        if ( '' !== $raw && count( $grouped[ $key ]['raw_domains'] ) < 5 && ! in_array( $raw, $grouped[ $key ]['raw_domains'], true ) ) {
            $grouped[ $key ]['raw_domains'][] = $raw;
        }
    }

    usort( $grouped, function( $a, $b ) {
        return $b['views'] <=> $a['views'];
    } );

    $result = array_slice( $grouped, 0, $limit );
    foreach ( $result as &$item ) {
        $item['visitors']  = count( $item['visitors_map'] );
        $item['raw_title'] = ! empty( $item['raw_domains'] ) ? implode( ', ', $item['raw_domains'] ) : $item['referrer_domain'];
        unset( $item['visitors_map'] );
    }
    unset( $item );

    return $result;
}

/**
 * Aggregate raw referrer rows by formatted display domain and sum views.
 */
function vladimir_ss_aggregate_referrers( $rows, $limit = 10 ) {
    if ( empty( $rows ) || ! is_array( $rows ) ) {
        return array();
    }

    $grouped = array();
    foreach ( $rows as $row ) {
        $raw   = isset( $row['referrer_domain'] ) ? (string) $row['referrer_domain'] : '';
        $views = isset( $row['views'] ) ? (int) $row['views'] : 0;
        if ( $raw === '' ) {
            continue;
        }

        $display = vladimir_ss_format_referrer_domain( $raw );
        if ( ! isset( $grouped[ $display ] ) ) {
            $grouped[ $display ] = array(
                'referrer_domain' => $display,
                'views'           => 0,
                'raw_domains'     => array(),
            );
        }
        $grouped[ $display ]['views'] += $views;
        if ( count( $grouped[ $display ]['raw_domains'] ) < 5 && ! in_array( $raw, $grouped[ $display ]['raw_domains'], true ) ) {
            $grouped[ $display ]['raw_domains'][] = $raw;
        }
    }

    usort( $grouped, function( $a, $b ) {
        return $b['views'] <=> $a['views'];
    } );

    $result = array_slice( $grouped, 0, $limit );
    foreach ( $result as &$item ) {
        $item['raw_title'] = implode( ', ', $item['raw_domains'] );
        unset( $item['raw_domains'] );
    }

    return $result;
}

function vladimir_ss_render_dashboard() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html( vladimir_ss_t( 'access_denied' ) ) );
    }

    global $wpdb;
    $table_name = $wpdb->prefix . 'site_stats';

    // Handle settings save if requested
    if ( isset( $_POST['vladimir_ss_save_settings'] ) && check_admin_referer( 'vladimir_ss_settings_nonce' ) ) {
        $ga4_clicks_val = isset( $_POST['vladimir_ss_ga4_clicks_enabled'] ) ? '1' : '0';
        update_option( 'vladimir_ss_ga4_clicks_enabled', $ga4_clicks_val, true );
        $raw_aw = isset( $_POST['vladimir_ss_ads_aw_id'] ) ? sanitize_text_field( wp_unslash( $_POST['vladimir_ss_ads_aw_id'] ) ) : '';
        $clean_aw = preg_replace( '/[^A-Z0-9\-]/', '', strtoupper( trim( $raw_aw ) ) );
        if ( '' !== $clean_aw && 0 !== strpos( $clean_aw, 'AW-' ) ) {
            $clean_aw = 'AW-' . ltrim( $clean_aw, '-' );
        }
        update_option( 'vladimir_ss_ads_aw_id', $clean_aw, true );
        echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( vladimir_ss_t( 'settings_saved' ) ) . '</p></div>';
    }

    // Handle stats reset if requested
    if ( isset( $_POST['vladimir_ss_reset_action'] ) && check_admin_referer( 'vladimir_ss_reset_nonce' ) ) {
        $wpdb->query( "TRUNCATE TABLE $table_name" );
        echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( vladimir_ss_t( 'reset_success' ) ) . '</p></div>';
    }

    $range = isset( $_GET['range'] ) ? sanitize_text_field( $_GET['range'] ) : '7d';
    $today = gmdate( 'Y-m-d', current_time( 'timestamp' ) );

    switch ( $range ) {
        case 'today':
            $start_date = $today;
            $range_title = vladimir_ss_t( 'today' ) . ' (' . date_i18n( 'j F Y' ) . ')';
            $days_count = 1;
            break;
        case 'yesterday':
            $start_date = gmdate( 'Y-m-d', strtotime( '-1 day', current_time( 'timestamp' ) ) );
            $today = $start_date;
            $range_title = vladimir_ss_t( 'yesterday' ) . ' (' . date_i18n( 'j F Y', strtotime( '-1 day' ) ) . ')';
            $days_count = 1;
            break;
        case '30d':
            $start_date = gmdate( 'Y-m-d', strtotime( '-29 days', current_time( 'timestamp' ) ) );
            $range_title = vladimir_ss_t( 'last_30_days' );
            $days_count = 30;
            break;
        case '7d':
        default:
            $range = '7d';
            $start_date = gmdate( 'Y-m-d', strtotime( '-6 days', current_time( 'timestamp' ) ) );
            $range_title = vladimir_ss_t( 'last_7_days' );
            $days_count = 7;
            break;
    }

    // High level metrics
    $total_views = (int) $wpdb->get_var( $wpdb->prepare(
        "SELECT COUNT(*) FROM $table_name WHERE hit_date >= %s AND hit_date <= %s",
        $start_date, $today
    ) );

    $unique_visitors = (int) $wpdb->get_var( $wpdb->prepare(
        "SELECT COUNT(DISTINCT visitor_hash) FROM $table_name WHERE hit_date >= %s AND hit_date <= %s",
        $start_date, $today
    ) );

    $pages_per_visit = $unique_visitors > 0 ? round( $total_views / $unique_visitors, 2 ) : 0;

    // Daily breakdown for SVG chart
    $daily_stats = $wpdb->get_results( $wpdb->prepare(
        "SELECT hit_date, COUNT(*) as views, COUNT(DISTINCT visitor_hash) as visitors
         FROM $table_name
         WHERE hit_date >= %s AND hit_date <= %s
         GROUP BY hit_date
         ORDER BY hit_date ASC",
        $start_date, $today
    ), ARRAY_A );

    $chart_map = array();
    if ( is_array( $daily_stats ) ) {
        foreach ( $daily_stats as $row ) {
            $chart_map[$row['hit_date']] = array(
                'views' => (int) $row['views'],
                'visitors' => (int) $row['visitors']
            );
        }
    }

    // Top Pages
    $top_pages = $wpdb->get_results( $wpdb->prepare(
        "SELECT page_url, page_title, COUNT(*) as views, COUNT(DISTINCT visitor_hash) as visitors
         FROM $table_name
         WHERE hit_date >= %s AND hit_date <= %s
         GROUP BY page_url
         ORDER BY views DESC
         LIMIT 10",
        $start_date, $today
    ), ARRAY_A );

    // Top Referrers & Paid ADS Channels (Google / Seznam / Yandex / Facebook / Instagram)
    $raw_hits_for_sources = $wpdb->get_results( $wpdb->prepare(
        "SELECT page_url, referrer_domain, visitor_hash
         FROM $table_name
         WHERE hit_date >= %s AND hit_date <= %s
           AND (
               (referrer_domain != '' AND referrer_domain != 'Direct / Internal')
               OR page_url LIKE '%%gclid=%%'
               OR page_url LIKE '%%gad_source=%%'
               OR page_url LIKE '%%wbraid=%%'
               OR page_url LIKE '%%gbraid=%%'
               OR page_url LIKE '%%sznclid=%%'
               OR page_url LIKE '%%yclid=%%'
               OR page_url LIKE '%%fbclid=%%'
               OR page_url LIKE '%%utm_medium=%%'
           )",
        $start_date, $today
    ), ARRAY_A );
    $top_referrers = vladimir_ss_aggregate_traffic_sources( $raw_hits_for_sources, 10 );

    // Top Countries
    $top_countries = $wpdb->get_results( $wpdb->prepare(
        "SELECT country, COUNT(*) as views, COUNT(DISTINCT visitor_hash) as visitors
         FROM $table_name
         WHERE hit_date >= %s AND hit_date <= %s
         GROUP BY country
         ORDER BY views DESC
         LIMIT 8",
        $start_date, $today
    ), ARRAY_A );

    // Devices & Browsers
    $devices = $wpdb->get_results( $wpdb->prepare(
        "SELECT device_type, COUNT(*) as count
         FROM $table_name
         WHERE hit_date >= %s AND hit_date <= %s
         GROUP BY device_type
         ORDER BY count DESC",
        $start_date, $today
    ), ARRAY_A );

    $browsers = $wpdb->get_results( $wpdb->prepare(
        "SELECT browser, COUNT(*) as count
         FROM $table_name
         WHERE hit_date >= %s AND hit_date <= %s
         GROUP BY browser
         ORDER BY count DESC
         LIMIT 5",
        $start_date, $today
    ), ARRAY_A );

    // Operating Systems
    $top_os = $wpdb->get_results( $wpdb->prepare(
        "SELECT os, COUNT(*) as count
         FROM $table_name
         WHERE hit_date >= %s AND hit_date <= %s
         GROUP BY os
         ORDER BY count DESC
         LIMIT 8",
        $start_date, $today
    ), ARRAY_A );

    // Hourly Activity (0-23)
    $hourly_raw = $wpdb->get_results( $wpdb->prepare(
        "SELECT FLOOR((hit_time % 86400) / 3600) as hr, COUNT(*) as views
         FROM $table_name
         WHERE hit_date >= %s AND hit_date <= %s
         GROUP BY hr
         ORDER BY hr ASC",
        $start_date, $today
    ), ARRAY_A );
    $hourly_map = array_fill( 0, 24, 0 );
    if ( is_array( $hourly_raw ) ) {
        foreach ( $hourly_raw as $hrow ) {
            $hr_idx = (int) $hrow['hr'];
            if ( $hr_idx >= 0 && $hr_idx < 24 ) {
                $hourly_map[$hr_idx] = (int) $hrow['views'];
            }
        }
    }
    $hourly_max = max( 1, max( $hourly_map ) );
    $peak_hr = array_search( max( $hourly_map ), $hourly_map, true );

    // Recent Visits
    $recent_visits = $wpdb->get_results( $wpdb->prepare(
        "SELECT hit_time, page_url, country, device_type
         FROM $table_name
         WHERE hit_date >= %s AND hit_date <= %s
         ORDER BY hit_time DESC, id DESC
         LIMIT 8",
        $start_date, $today
    ), ARRAY_A );

    $flag_names = array(
        'CZ' => '🇨🇿 Czech Republic (Česko)',
        'SK' => '🇸🇰 Slovakia (Slovensko)',
        'DE' => '🇩🇪 Germany (Deutschland)',
        'UA' => '🇺🇦 Ukraine (Україна)',
        'PL' => '🇵🇱 Poland (Polska)',
        'AT' => '🇦🇹 Austria (Österreich)',
        'RU' => '🇷🇺 Russia (Россия)',
        'US' => '🇺🇸 United States',
        'GB' => '🇬🇧 United Kingdom',
        'FR' => '🇫🇷 France',
        'IT' => '🇮🇹 Italy (Italia)',
        'ES' => '🇪🇸 Spain (España)',
        'NL' => '🇳🇱 Netherlands',
        'CH' => '🇨🇭 Switzerland',
        'XX' => '🌐 Direct / Unknown'
    );
    ?>
    <div class="wrap vladimir-ss-wrap">
        <div class="vladimir-ss-header">
            <div class="vladimir-ss-header-title">
                <h1>📊 <?php echo esc_html( vladimir_ss_t( 'page_title' ) ); ?></h1>
                <p class="description"><?php echo esc_html( vladimir_ss_t( 'desc' ) ); ?></p>
            </div>
            <div class="vladimir-ss-range-nav">
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=site-stats&range=today' ) ); ?>" class="button <?php echo $range === 'today' ? 'button-primary' : ''; ?>"><?php echo esc_html( vladimir_ss_t( 'today' ) ); ?></a>
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=site-stats&range=yesterday' ) ); ?>" class="button <?php echo $range === 'yesterday' ? 'button-primary' : ''; ?>"><?php echo esc_html( vladimir_ss_t( 'yesterday' ) ); ?></a>
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=site-stats&range=7d' ) ); ?>" class="button <?php echo $range === '7d' ? 'button-primary' : ''; ?>"><?php echo esc_html( vladimir_ss_t( '7d' ) ); ?></a>
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=site-stats&range=30d' ) ); ?>" class="button <?php echo $range === '30d' ? 'button-primary' : ''; ?>"><?php echo esc_html( vladimir_ss_t( '30d' ) ); ?></a>
            </div>
        </div>

        <!-- KPI SUMMARY CARDS -->
        <div class="vladimir-ss-cards">
            <div class="vladimir-ss-card">
                <div class="card-label"><?php echo esc_html( vladimir_ss_t( 'unique_visitors' ) ); ?></div>
                <div class="card-val"><?php echo number_format_i18n( $unique_visitors ); ?></div>
                <div class="card-sub"><?php echo esc_html( $range_title ); ?></div>
            </div>
            <div class="vladimir-ss-card">
                <div class="card-label"><?php echo esc_html( vladimir_ss_t( 'page_views' ) ); ?></div>
                <div class="card-val"><?php echo number_format_i18n( $total_views ); ?></div>
                <div class="card-sub"><?php echo esc_html( $range_title ); ?></div>
            </div>
            <div class="vladimir-ss-card">
                <div class="card-label"><?php echo esc_html( vladimir_ss_t( 'depth' ) ); ?></div>
                <div class="card-val"><?php echo esc_html( $pages_per_visit ); ?></div>
                <div class="card-sub"><?php echo esc_html( vladimir_ss_t( 'avg_engagement' ) ); ?></div>
            </div>
            <div class="vladimir-ss-card">
                <div class="card-label"><?php echo esc_html( vladimir_ss_t( 'top_source' ) ); ?></div>
                <?php
                $top_ref_label = ! empty( $top_referrers[0]['referrer_domain'] ) ? $top_referrers[0]['referrer_domain'] : vladimir_ss_t( 'direct' );
                $top_ref_title = ! empty( $top_referrers[0]['raw_title'] ) ? $top_referrers[0]['raw_title'] : $top_ref_label;
                ?>
                <div class="card-val" style="font-size: 20px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?php echo esc_attr( $top_ref_title ); ?>">
                    <?php echo esc_html( $top_ref_label ); ?>
                </div>
                <div class="card-sub"><?php echo ! empty( $top_referrers[0]['views'] ) ? esc_html( $top_referrers[0]['views'] . ' ' . vladimir_ss_t( 'transitions' ) ) : '100% Direct'; ?></div>
            </div>
        </div>

        <!-- TIMELINE CHART (SVG) -->
        <div class="vladimir-ss-box">
            <h2><?php echo esc_html( vladimir_ss_t( 'traffic_trend' ) ); ?> (<?php echo esc_html( $range_title ); ?>)</h2>
            <div class="vladimir-ss-chart-container">
                <?php
                // Generate chronological days list
                $chart_labels = array();
                $chart_views  = array();
                $chart_users  = array();
                $max_val = 1;

                for ( $i = $days_count - 1; $i >= 0; $i-- ) {
                    $d = gmdate( 'Y-m-d', strtotime( "-$i days", strtotime( $today ) ) );
                    $v = isset( $chart_map[$d] ) ? $chart_map[$d]['views'] : 0;
                    $u = isset( $chart_map[$d] ) ? $chart_map[$d]['visitors'] : 0;
                    $chart_labels[] = date_i18n( 'd.m', strtotime( $d ) );
                    $chart_views[]  = $v;
                    $chart_users[]  = $u;
                    if ( $v > $max_val ) $max_val = $v;
                    if ( $u > $max_val ) $max_val = $u;
                }

                $svg_w = 900;
                $svg_h = 220;
                $pad_l = 40;
                $pad_r = 20;
                $pad_t = 20;
                $pad_b = 35;
                $plot_w = $svg_w - $pad_l - $pad_r;
                $plot_h = $svg_h - $pad_t - $pad_b;
                $count = count( $chart_labels );
                $step_x = $count > 1 ? $plot_w / ( $count - 1 ) : $plot_w;

                $pts_views = array();
                $pts_users = array();
                for ( $idx = 0; $idx < $count; $idx++ ) {
                    $x = $pad_l + ( $idx * $step_x );
                    $y_v = $pad_t + $plot_h - ( ( $chart_views[$idx] / $max_val ) * $plot_h );
                    $y_u = $pad_t + $plot_h - ( ( $chart_users[$idx] / $max_val ) * $plot_h );
                    $pts_views[] = "$x,$y_v";
                    $pts_users[] = "$x,$y_u";
                }
                $polyline_views = implode( ' ', $pts_views );
                $polyline_users = implode( ' ', $pts_users );
                ?>
                <svg viewBox="0 0 <?php echo $svg_w; ?> <?php echo $svg_h; ?>" class="vladimir-ss-svg">
                    <!-- Grid Lines -->
                    <line x1="<?php echo $pad_l; ?>" y1="<?php echo $pad_t; ?>" x2="<?php echo $svg_w - $pad_r; ?>" y2="<?php echo $pad_t; ?>" stroke="#eee" stroke-dasharray="4"/>
                    <line x1="<?php echo $pad_l; ?>" y1="<?php echo $pad_t + ($plot_h/2); ?>" x2="<?php echo $svg_w - $pad_r; ?>" y2="<?php echo $pad_t + ($plot_h/2); ?>" stroke="#eee" stroke-dasharray="4"/>
                    <line x1="<?php echo $pad_l; ?>" y1="<?php echo $pad_t + $plot_h; ?>" x2="<?php echo $svg_w - $pad_r; ?>" y2="<?php echo $pad_t + $plot_h; ?>" stroke="#ccc"/>

                    <!-- Y-Axis labels -->
                    <text x="<?php echo $pad_l - 8; ?>" y="<?php echo $pad_t + 4; ?>" text-anchor="end" font-size="11" fill="#888"><?php echo $max_val; ?></text>
                    <text x="<?php echo $pad_l - 8; ?>" y="<?php echo $pad_t + ($plot_h/2) + 4; ?>" text-anchor="end" font-size="11" fill="#888"><?php echo round($max_val/2); ?></text>
                    <text x="<?php echo $pad_l - 8; ?>" y="<?php echo $pad_t + $plot_h + 4; ?>" text-anchor="end" font-size="11" fill="#888">0</text>

                    <!-- Views Polyline (Blue) -->
                    <polyline points="<?php echo $polyline_views; ?>" fill="none" stroke="#2271b1" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    <!-- Visitors Polyline (Green) -->
                    <polyline points="<?php echo $polyline_users; ?>" fill="none" stroke="#00a32a" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>

                    <!-- Data dots and X labels -->
                    <?php for ( $idx = 0; $idx < $count; $idx++ ):
                        $x = $pad_l + ( $idx * $step_x );
                        $y_v = $pad_t + $plot_h - ( ( $chart_views[$idx] / $max_val ) * $plot_h );
                        $y_u = $pad_t + $plot_h - ( ( $chart_users[$idx] / $max_val ) * $plot_h );
                    ?>
                        <circle cx="<?php echo $x; ?>" cy="<?php echo $y_v; ?>" r="4" fill="#2271b1"/>
                        <circle cx="<?php echo $x; ?>" cy="<?php echo $y_u; ?>" r="4" fill="#00a32a"/>
                        <text x="<?php echo $x; ?>" y="<?php echo $svg_h - 10; ?>" text-anchor="middle" font-size="11" fill="#666"><?php echo $chart_labels[$idx]; ?></text>
                    <?php endfor; ?>
                </svg>
                <div class="vladimir-ss-chart-legend">
                    <span class="legend-item"><span class="legend-color" style="background: #2271b1;"></span> <?php echo esc_html( vladimir_ss_t( 'views_legend' ) ); ?></span>
                    <span class="legend-item"><span class="legend-color" style="background: #00a32a;"></span> <?php echo esc_html( vladimir_ss_t( 'visitors_legend' ) ); ?></span>
                </div>
            </div>
        </div>

        <!-- DETAILS GRID -->
        <div class="vladimir-ss-grid">
            <!-- 1. Devices & Browsers (Leftmost Square) -->
            <div class="vladimir-ss-box">
                <h2><?php echo esc_html( vladimir_ss_t( 'devices_browsers' ) ); ?></h2>
                <div style="margin-bottom: 10px;">
                    <h4 style="margin: 0 0 6px 0; font-size: 12px; color: #646970; text-transform: uppercase;"><?php echo esc_html( vladimir_ss_t( 'devices' ) ); ?></h4>
                    <?php if ( empty( $devices ) ): ?>
                        <p class="description"><?php echo esc_html( vladimir_ss_t( 'no_data' ) ); ?></p>
                    <?php else: ?>
                        <?php foreach ( $devices as $dev ):
                            $icon = $dev['device_type'] === 'mobile' ? '📱 Mobile' : ( $dev['device_type'] === 'tablet' ? '📟 Tablet' : '💻 Desktop' );
                        ?>
                            <div class="vladimir-ss-kv-row">
                                <span><?php echo esc_html( $icon ); ?></span>
                                <span style="font-weight: 600;"><?php echo number_format_i18n( $dev['count'] ); ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div>
                    <h4 style="margin: 10px 0 6px 0; font-size: 12px; color: #646970; text-transform: uppercase;"><?php echo esc_html( vladimir_ss_t( 'browsers' ) ); ?></h4>
                    <?php if ( empty( $browsers ) ): ?>
                        <p class="description"><?php echo esc_html( vladimir_ss_t( 'no_data' ) ); ?></p>
                    <?php else: ?>
                        <?php foreach ( $browsers as $b ): ?>
                            <div class="vladimir-ss-kv-row">
                                <span>🌐 <?php echo esc_html( $b['browser'] ); ?></span>
                                <span style="font-weight: 600;"><?php echo number_format_i18n( $b['count'] ); ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- 2. Top Referrers -->
            <div class="vladimir-ss-box">
                <h2><?php echo esc_html( vladimir_ss_t( 'referrers' ) ); ?></h2>
                <?php if ( empty( $top_referrers ) ): ?>
                    <p class="description"><?php echo esc_html( vladimir_ss_t( 'no_referrers' ) ); ?></p>
                <?php else: ?>
                    <table class="widefat striped vladimir-ss-compact-table vladimir-ss-referrers-table">
                        <thead>
                            <tr>
                                <th><?php echo esc_html( vladimir_ss_t( 'source' ) ); ?></th>
                                <th style="width: 70px; text-align: right;"><?php echo esc_html( vladimir_ss_t( 'views' ) ); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ( $top_referrers as $r ): ?>
                            <tr>
                                <td class="vladimir-ss-ref-cell" title="<?php echo esc_attr( ! empty( $r['raw_title'] ) ? $r['raw_title'] : $r['referrer_domain'] ); ?>">
                                    <?php if ( ! empty( $r['is_ads'] ) ): ?>
                                        <strong><?php echo esc_html( $r['display_name'] ); ?></strong> <span class="vladimir-ss-ads-badge">ADS</span>
                                    <?php else: ?>
                                        <strong><?php echo esc_html( $r['referrer_domain'] ); ?></strong>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: right; font-weight: 600; color: #2271b1; white-space: nowrap;" title="<?php echo ! empty( $r['visitors'] ) ? esc_attr( $r['visitors'] . ' uniq' ) : ''; ?>">
                                    <?php echo number_format_i18n( $r['views'] ); ?><?php if ( ! empty( $r['visitors'] ) ): ?> <span style="font-weight: 400; color: #646970; font-size: 11px;">(<?php echo number_format_i18n( $r['visitors'] ); ?>)</span><?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

            <!-- 3. Countries -->
            <div class="vladimir-ss-box">
                <h2><?php echo esc_html( vladimir_ss_t( 'geography' ) ); ?></h2>
                <?php if ( empty( $top_countries ) ): ?>
                    <p class="description"><?php echo esc_html( vladimir_ss_t( 'no_countries' ) ); ?></p>
                <?php else: ?>
                    <table class="widefat striped vladimir-ss-compact-table">
                        <thead>
                            <tr>
                                <th><?php echo esc_html( vladimir_ss_t( 'country' ) ); ?></th>
                                <th style="width: 80px; text-align: right;"><?php echo esc_html( vladimir_ss_t( 'views' ) ); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ( $top_countries as $c ):
                                $c_name = isset( $flag_names[$c['country']] ) ? $flag_names[$c['country']] : '🏳️ ' . $c['country'];
                            ?>
                            <tr>
                                <td><strong><?php echo esc_html( $c_name ); ?></strong></td>
                                <td style="text-align: right; font-weight: 600;"><?php echo number_format_i18n( $c['views'] ); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

            <!-- 4. Operating Systems -->
            <div class="vladimir-ss-box">
                <h2><?php echo esc_html( vladimir_ss_t( 'operating_systems' ) ); ?></h2>
                <?php if ( empty( $top_os ) ): ?>
                    <p class="description"><?php echo esc_html( vladimir_ss_t( 'no_data' ) ); ?></p>
                <?php else:
                    $os_icons = array(
                        'Windows' => '🪟',
                        'Android' => '🤖',
                        'iOS'     => '🍎',
                        'macOS'   => '🍏',
                        'Linux'   => '🐧',
                        'ChromeOS'=> '💻',
                    );
                ?>
                    <table class="widefat striped vladimir-ss-compact-table">
                        <thead>
                            <tr>
                                <th><?php echo esc_html( vladimir_ss_t( 'os_col' ) ); ?></th>
                                <th style="width: 80px; text-align: right;"><?php echo esc_html( vladimir_ss_t( 'views' ) ); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ( $top_os as $o ):
                                $os_name = ! empty( $o['os'] ) ? $o['os'] : 'Other';
                                $os_icon = isset( $os_icons[$os_name] ) ? $os_icons[$os_name] : '🖥️';
                            ?>
                            <tr>
                                <td><strong><?php echo esc_html( $os_icon . ' ' . $os_name ); ?></strong></td>
                                <td style="text-align: right; font-weight: 600; color: #2271b1;"><?php echo number_format_i18n( $o['count'] ); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

            <!-- 5. Top Pages (Span 2 Squares) -->
            <div class="vladimir-ss-box vladimir-ss-span-2">
                <h2><?php echo esc_html( vladimir_ss_t( 'top_pages' ) ); ?></h2>
                <?php if ( empty( $top_pages ) ): ?>
                    <p class="description"><?php echo esc_html( vladimir_ss_t( 'no_data_period' ) ); ?></p>
                <?php else: ?>
                    <table class="widefat striped vladimir-ss-compact-table vladimir-ss-pages-table">
                        <thead>
                            <tr>
                                <th><?php echo esc_html( vladimir_ss_t( 'page' ) ); ?></th>
                                <th style="width: 80px; text-align: right;"><?php echo esc_html( vladimir_ss_t( 'hits' ) ); ?></th>
                                <th style="width: 80px; text-align: right;"><?php echo esc_html( vladimir_ss_t( 'uniques' ) ); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ( $top_pages as $p ): ?>
                            <tr>
                                <td class="vladimir-ss-page-cell">
                                    <a href="<?php echo esc_url( home_url( $p['page_url'] ) ); ?>" target="_blank" class="vladimir-ss-page-title" title="<?php echo esc_attr( ! empty( $p['page_title'] ) ? $p['page_title'] : $p['page_url'] ); ?>">
                                        <?php echo esc_html( ! empty( $p['page_title'] ) ? $p['page_title'] : $p['page_url'] ); ?>
                                    </a>
                                    <span class="vladimir-ss-page-slug"><?php echo esc_html( $p['page_url'] ); ?></span>
                                </td>
                                <td style="text-align: right; font-weight: 600; color: #2271b1;"><?php echo number_format_i18n( $p['views'] ); ?></td>
                                <td style="text-align: right; color: #00a32a;"><?php echo number_format_i18n( $p['visitors'] ); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

            <!-- 6. Hourly Activity -->
            <div class="vladimir-ss-box">
                <h2><?php echo esc_html( vladimir_ss_t( 'peak_hours' ) ); ?></h2>
                <?php if ( array_sum( $hourly_map ) === 0 ): ?>
                    <p class="description"><?php echo esc_html( vladimir_ss_t( 'no_data' ) ); ?></p>
                <?php else:
                    $buckets = array(
                        array( 'label' => '🌅 06–12', 'sum' => array_sum( array_slice( $hourly_map, 6, 6 ) ) ),
                        array( 'label' => '☀️ 12–18', 'sum' => array_sum( array_slice( $hourly_map, 12, 6 ) ) ),
                        array( 'label' => '🌆 18–24', 'sum' => array_sum( array_slice( $hourly_map, 18, 6 ) ) ),
                        array( 'label' => '🌙 00–06', 'sum' => array_sum( array_slice( $hourly_map, 0, 6 ) ) ),
                    );
                ?>
                    <div class="vladimir-ss-hourly-bars" title="00:00 – 23:59">
                        <?php for ( $h = 0; $h < 24; $h++ ):
                            $val = $hourly_map[$h];
                            $pct = round( ( $val / $hourly_max ) * 100 );
                            $is_peak = ( $h === $peak_hr && $val > 0 );
                        ?>
                        <div class="vladimir-ss-hbar-col" title="<?php echo esc_attr( sprintf( '%02d:00 — %d', $h, $val ) ); ?>">
                            <div class="vladimir-ss-hbar <?php echo $is_peak ? 'is-peak' : ''; ?>" style="height: <?php echo max( 4, $pct ); ?>%;"></div>
                        </div>
                        <?php endfor; ?>
                    </div>
                    <div class="vladimir-ss-hourly-axis">
                        <span>00h</span><span>06h</span><span>12h</span><span>18h</span><span>23h</span>
                    </div>
                    <div style="margin-top: 10px;">
                        <?php foreach ( $buckets as $bk ): ?>
                            <div class="vladimir-ss-kv-row">
                                <span><?php echo esc_html( $bk['label'] ); ?></span>
                                <span style="font-weight: 600;"><?php echo number_format_i18n( $bk['sum'] ); ?></span>
                            </div>
                        <?php endforeach; ?>
                        <div class="vladimir-ss-kv-row" style="border-bottom: none; color: #2271b1; font-weight: 600; margin-top: 4px;">
                            <span>🔥 Peak</span>
                            <span><?php echo esc_html( sprintf( '%02d:00 (%d)', (int) $peak_hr, (int) $hourly_map[$peak_hr] ) ); ?></span>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- 7. Recent Visits -->
            <div class="vladimir-ss-box">
                <h2><?php echo esc_html( vladimir_ss_t( 'recent_visits' ) ); ?></h2>
                <?php if ( empty( $recent_visits ) ): ?>
                    <p class="description"><?php echo esc_html( vladimir_ss_t( 'no_data' ) ); ?></p>
                <?php else: ?>
                    <table class="widefat striped vladimir-ss-compact-table">
                        <thead>
                            <tr>
                                <th style="width: 52px;"><?php echo esc_html( vladimir_ss_t( 'time_col' ) ); ?></th>
                                <th><?php echo esc_html( vladimir_ss_t( 'page' ) ); ?></th>
                                <th style="width: 46px; text-align: right;">#</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ( $recent_visits as $rv ):
                                $rv_time = gmdate( 'H:i', (int) $rv['hit_time'] );
                                $rv_dev  = $rv['device_type'] === 'mobile' ? '📱' : ( $rv['device_type'] === 'tablet' ? '📟' : '💻' );
                                $rv_cc   = ! empty( $rv['country'] ) ? $rv['country'] : 'XX';
                            ?>
                            <tr>
                                <td style="color: #646970; font-size: 12px;"><?php echo esc_html( $rv_time ); ?></td>
                                <td class="vladimir-ss-recent-url" title="<?php echo esc_attr( $rv['page_url'] ); ?>"><?php echo esc_html( $rv['page_url'] ); ?></td>
                                <td style="text-align: right; white-space: nowrap; font-size: 12px;"><?php echo esc_html( $rv_dev . ' ' . $rv_cc ); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

        <!-- GOOGLE ADS / GA4 CONVERSION SETTINGS -->
        <?php
        $ga4_clicks_enabled = ( get_option( 'vladimir_ss_ga4_clicks_enabled', '0' ) === '1' );
        $ads_aw_id          = (string) get_option( 'vladimir_ss_ads_aw_id', '' );
        ?>
        <div class="vladimir-ss-box" style="margin-top: 20px;">
            <h2><?php echo esc_html( vladimir_ss_t( 'ga4_clicks_title' ) ); ?></h2>
            <form method="post" style="display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <?php wp_nonce_field( 'vladimir_ss_settings_nonce' ); ?>
                <input type="hidden" name="vladimir_ss_save_settings" value="1">
                <div style="flex: 1; min-width: 300px;">
                    <label style="font-weight: 600; display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="vladimir_ss_ga4_clicks_enabled" value="1" <?php checked( $ga4_clicks_enabled ); ?>>
                        <?php echo esc_html( vladimir_ss_t( 'ga4_clicks_label' ) ); ?>
                    </label>
                    <p class="description" style="margin: 6px 0 10px 24px;"><?php echo esc_html( vladimir_ss_t( 'ga4_clicks_desc' ) ); ?></p>
                    <div style="margin-left: 24px; display: flex; align-items: center; flex-wrap: wrap; gap: 8px;">
                        <label for="vladimir_ss_ads_aw_id" style="font-size: 13px; font-weight: 500;"><?php echo esc_html( vladimir_ss_t( 'ga4_aw_id_label' ) ); ?></label>
                        <input type="text" id="vladimir_ss_ads_aw_id" name="vladimir_ss_ads_aw_id" value="<?php echo esc_attr( $ads_aw_id ); ?>" placeholder="AW-XXXXXXXXXX" style="width: 170px;" class="regular-text">
                    </div>
                </div>
                <button type="submit" class="button button-primary"><?php echo esc_html( vladimir_ss_t( 'save_settings' ) ); ?></button>
            </form>
            <div style="margin-top: 14px; padding-top: 12px; border-top: 1px solid #f0f0f1; font-size: 13px; color: #3c434a;">
                <strong><?php echo esc_html( vladimir_ss_t( 'ga4_guide_title' ) ); ?></strong>
                <ol style="margin: 6px 0 10px 20px; line-height: 1.6;">
                    <li><?php echo esc_html( vladimir_ss_t( 'ga4_guide_step0' ) ); ?></li>
                    <li><?php echo esc_html( vladimir_ss_t( 'ga4_guide_step1' ) ); ?></li>
                    <li><?php echo esc_html( vladimir_ss_t( 'ga4_guide_step2' ) ); ?></li>
                    <li><?php echo esc_html( vladimir_ss_t( 'ga4_guide_step3' ) ); ?></li>
                </ol>
                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                    <?php if ( is_plugin_active( 'google-site-kit/google-site-kit.php' ) ) : ?>
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=googlesitekit-dashboard' ) ); ?>" class="button button-secondary">🔌 Google Site Kit</a>
                    <?php endif; ?>
                    <a href="https://ads.google.com/aw/datamanager" target="_blank" rel="noopener" class="button button-secondary">🔗 <?php echo esc_html( vladimir_ss_t( 'ga4_btn_ads_link' ) ); ?> (AW-ID)</a>
                    <a href="https://analytics.google.com/analytics/web/" target="_blank" rel="noopener" class="button button-secondary">📊 <?php echo esc_html( vladimir_ss_t( 'ga4_btn_analytics' ) ); ?></a>
                    <a href="https://ads.google.com/aw/conversions/all" target="_blank" rel="noopener" class="button button-secondary">🎯 <?php echo esc_html( vladimir_ss_t( 'ga4_btn_ads_conv' ) ); ?></a>
                </div>
            </div>
        </div>

        <!-- MAINTENANCE & RESET -->
        <div class="vladimir-ss-footer">
            <form method="post" onsubmit="return confirm('<?php echo esc_js( vladimir_ss_t( 'reset_confirm' ) ); ?>');">
                <?php wp_nonce_field( 'vladimir_ss_reset_nonce' ); ?>
                <input type="hidden" name="vladimir_ss_reset_action" value="1">
                <button type="submit" class="button button-link-delete" style="color: #b32d2e; text-decoration: none;">
                    <?php echo esc_html( vladimir_ss_t( 'reset_btn' ) ); ?>
                </button>
            </form>
            <div style="font-size: 12px; color: #888;">
                <?php echo esc_html( vladimir_ss_t( 'footer' ) ); ?>
            </div>
        </div>
    </div>

    <style>
    .vladimir-ss-wrap { max-width: 1440px; margin-top: 20px; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif; }
    .vladimir-ss-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; flex-wrap: wrap; gap: 15px; }
    .vladimir-ss-header h1 { margin: 0 0 5px 0; font-size: 24px; font-weight: 700; color: #1d2327; }
    .vladimir-ss-range-nav .button { padding: 4px 14px; height: 34px; font-weight: 500; }
    .vladimir-ss-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; margin-bottom: 25px; }
    .vladimir-ss-card { background: #fff; border: 1px solid #c3c4c7; border-radius: 8px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); }
    .vladimir-ss-card .card-label { font-size: 13px; color: #646970; font-weight: 600; margin-bottom: 8px; }
    .vladimir-ss-card .card-val { font-size: 32px; font-weight: 700; color: #1d2327; line-height: 1.1; margin-bottom: 6px; }
    .vladimir-ss-card .card-sub { font-size: 12px; color: #8c8f94; }
    .vladimir-ss-box { background: #fff; border: 1px solid #c3c4c7; border-radius: 8px; padding: 18px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); }
    .vladimir-ss-box h2 { margin: 0 0 12px 0; font-size: 15px; font-weight: 600; color: #1d2327; border-bottom: 1px solid #f0f0f1; padding-bottom: 10px; }
    .vladimir-ss-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 20px; align-items: stretch; }
    .vladimir-ss-grid .vladimir-ss-box { margin-bottom: 0; display: flex; flex-direction: column; }
    .vladimir-ss-span-2 { grid-column: span 2; }
    .vladimir-ss-kv-row { display: flex; justify-content: space-between; align-items: center; padding: 5px 0; border-bottom: 1px solid #f0f0f1; font-size: 13px; }
    .vladimir-ss-compact-table th, .vladimir-ss-compact-table td { padding: 7px 10px; font-size: 13px; }
    .vladimir-ss-pages-table, .vladimir-ss-referrers-table { table-layout: fixed; width: 100%; }
    .vladimir-ss-ref-cell { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .vladimir-ss-ads-badge { display: inline-block; background: #00a32a; color: #fff; font-size: 10px; font-weight: 700; padding: 1px 5px; border-radius: 3px; vertical-align: middle; margin-left: 3px; letter-spacing: 0.3px; }
    .vladimir-ss-page-cell { overflow: hidden; }
    .vladimir-ss-page-title { display: block; font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; text-decoration: none; }
    .vladimir-ss-page-slug { display: block; font-size: 11px; color: #888; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .vladimir-ss-recent-url { max-width: 140px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-size: 12px; }
    .vladimir-ss-hourly-bars { display: flex; align-items: flex-end; gap: 2px; height: 64px; padding: 6px 2px 0; border-bottom: 1px solid #dcdcde; }
    .vladimir-ss-hbar-col { flex: 1; height: 100%; display: flex; align-items: flex-end; }
    .vladimir-ss-hbar { width: 100%; background: #9ec2e6; border-radius: 2px 2px 0 0; min-height: 2px; transition: background 0.15s; }
    .vladimir-ss-hbar.is-peak { background: #2271b1; }
    .vladimir-ss-hourly-axis { display: flex; justify-content: space-between; font-size: 10px; color: #8c8f94; margin-top: 3px; }
    @media (max-width: 1200px) { .vladimir-ss-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 782px) { .vladimir-ss-grid { grid-template-columns: 1fr; } .vladimir-ss-span-2 { grid-column: span 1; } }
    .vladimir-ss-chart-container { width: 100%; overflow-x: auto; }
    .vladimir-ss-svg { width: 100%; height: auto; max-height: 250px; }
    .vladimir-ss-chart-legend { display: flex; justify-content: center; gap: 25px; margin-top: 10px; font-size: 13px; font-weight: 500; }
    .vladimir-ss-chart-legend .legend-item { display: inline-flex; align-items: center; gap: 6px; }
    .vladimir-ss-chart-legend .legend-color { width: 12px; height: 12px; border-radius: 3px; display: inline-block; }
    .vladimir-ss-footer { display: flex; justify-content: space-between; align-items: center; padding: 15px 0; border-top: 1px solid #dcdcde; margin-top: 10px; }
    </style>
    <?php
}
