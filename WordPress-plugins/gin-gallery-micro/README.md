# GIN-Gallery-Micro (`gin-gallery-micro`)

Ultra-lightweight, zero-bloat WordPress photo gallery with proportional uncropped thumbnails, optional hover captions, and a native fullscreen lightbox with bottom captions.

## Features
- **Zero Bloat**: No custom DB tables, no external JS/CSS libraries; frontend assets load only on pages containing `[gin_gallery]`.
- **Optional Captions**: Empty by default. When set, captions appear smoothly on thumbnail hover and at the bottom in fullscreen lightbox view.
- **Shortcodes**:
  - `[gin_gallery id="123" columns="4"]` (managed via **GIN Galleries** in wp-admin)
  - `[gin_gallery ids="1,2,3,4" columns="4"]` (direct Media Library IDs)
