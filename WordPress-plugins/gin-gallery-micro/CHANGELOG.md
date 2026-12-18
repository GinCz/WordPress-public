# Changelog — GIN-Gallery-Micro

## 2026-12__1.01
- Unified thumbnail card height in the grid using `aspect-ratio: 16 / 10` + `object-fit: cover` so photos with slightly different aspect ratios align evenly in a row while fullscreen lightbox still displays the full uncropped image.

## 2026-12__1.00
- Initial release of ultra-lightweight WordPress photo gallery plugin (`gin-gallery-micro`).
- Added `GIN Galleries` admin manager (`gin_gallery` CPT) with Media Library multi-select, drag/button reordering, and optional per-photo caption (empty by default).
- Added `[gin_gallery id="..."]` and `[gin_gallery ids="..."]` shortcodes with proportional uncropped thumbnails (`height: auto`), hover caption overlay (only when non-empty), and native vanilla JS fullscreen lightbox with bottom caption, keyboard navigation, and touch swipe.
- Integrated `vladimir-ai-updater.php` for automatic background updates.
