# MK Zagreb Theme

WordPress theme for MK Zagreb built on Sage 11 (Roots).

## Tech Stack

- **PHP 8.2+** with Laravel Blade templating
- **Tailwind CSS 4** for styling
- **Vite** for asset bundling with HMR
- **Carbon Fields** for custom meta boxes
- **Alpine.js** for interactivity
- **Lenis** for smooth scrolling
- **Acorn** for Laravel functionality in WordPress

## Features

### Modular Content System

Flexible page builder for the home page with drag-and-drop modules:

- **Intro** - Rich text content with inline image placeholders
- **Animated Intro** - Scroll-reveal text animation
- **Posts** - Configurable news grid (count, columns, images toggle)
- **Image Break** - Side-by-side image gallery with captions
- **Schedule** - Training schedule with groups and time slots
- **Contact** - Address and contact information cards

### News Section

- Dedicated news page template with pagination
- Article cards with featured images and excerpts
- Category and date display

### Hero Section

- Featured posts carousel
- Announcement bar with dismissible notices

### Additional Features

- Favicon set with web manifest
- Croatian translations
- GitHub Actions deployment workflow (tag-based)
- CSS custom properties for theming
- Cut-corner button aesthetic via clip-path

## Commands

```bash
npm run dev              # Vite dev server with HMR
npm run build            # Production build
composer install         # PHP dependencies
./vendor/bin/pint        # PHP code formatting
npm run translate        # Generate translation files
npm run translate:compile # Compile MO/JSON files
```

## Project Structure

```
app/
├── Fields/              # Carbon Fields definitions
│   ├── AbstractFields.php
│   ├── ModulesFields.php
│   ├── HeroFields.php
│   └── AnnouncementFields.php
├── View/Composers/      # View data providers
└── Providers/           # Service providers

resources/
├── css/
│   ├── app.css          # Main stylesheet
│   ├── theme.css        # CSS custom properties
│   └── components/      # Component styles
├── views/
│   ├── modules/         # Page builder modules
│   ├── components/      # Blade components
│   ├── partials/        # Reusable partials
│   └── template-*.blade.php
└── js/
    └── app.js           # Main JavaScript entry
```

## Deployment

Push a version tag to trigger deployment:

```bash
git tag v1.0.0
git push origin v1.0.0
```

Requires GitHub secrets: `DEPLOY_HOST`, `DEPLOY_USER`, `DEPLOY_PATH`, `SSH_PRIVATE_KEY`

## Based On

[Sage](https://roots.io/sage/) by Roots
