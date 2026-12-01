# IRDownload | ایران دانلود

A Persian, RTL game-download directory built with Vue 3, Vite, Tailwind CSS v4 and Lucide icons.

## Features
- Responsive light/dark interface, game discovery, search and category filters
- Game details, ratings and local demo comments
- Admin dashboard demo for adding/removing games and moderating demo comments
- Production JavaScript obfuscation
- GitHub Actions build and GitHub Pages deployment

## Run locally
```bash
npm install
npm run dev
```

Production build:
```bash
npm run build
npm run preview
```

## GitHub Pages
The workflow in `.github/workflows/deploy.yml` builds and deploys the site when changes are pushed to `main` or `feature/irdownload-vue-site`. In repository Settings → Pages, select **GitHub Actions** as the build and deployment source. The Vite base path is configured for `/IRDownload/`.

## Important: demo data and admin security
This repository currently ships as a static GitHub Pages site. Game entries, ratings, comments and demo admin changes are stored in the visitor's browser via localStorage; they are not shared between visitors and can be cleared by the browser. The demo admin gate is **not authentication** and must not be used to protect real administrative data. Before public production use, connect a backend such as Supabase with row-level security, server-side role checks, moderation policies and protected download storage. Never put service-role keys or admin secrets in frontend code.

## Downloads
Sample game cards intentionally use placeholder download destinations. Replace each `downloadUrl` with a file you own or are authorized to distribute before publishing real downloads.
