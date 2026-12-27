# TUHIN.DEV — Personal Portfolio & CV Web App

A responsive dark-glass personal portfolio and printable CV web application built with PHP, vanilla JavaScript, and modern CSS.

**Author:** MD. MAHATHE HASAN TUHIN  
**License:** MIT License — see [LICENSE](LICENSE) (`Copyright (c) 2026 MD. MAHATHE HASAN TUHIN`)

## Project Structure

```text
tuhin-portfolio/
├── index.php                 # Home page
├── about.php                 # Full About Me page
├── projects.php              # All Projects archive with search & filters
├── cv.php                    # Printable A4 CV / Résumé
├── admin.php                 # Secure JSON-based Admin Panel (Analytics, Messages, Projects, Profile)
├── sitemap.xml               # Search engine sitemap
├── llms.txt                  # AI Search / LLM portfolio profile
├── .htaccess                 # Security rules, clean URLs & custom error routing
├── LICENSE                   # MIT License (MD. MAHATHE HASAN TUHIN)
├── favicon.svg               # Website favicon
├── robots.txt                # Search engine crawler rules
├── README.md                 # Project documentation
├── actions/
│   └── contact.php           # AJAX & fallback contact form handler
├── error/                    # Custom interactive error pages with mini-games
│   ├── error.css             # Shared editorial dark-glass error theme
│   ├── 403.php               # Access Restricted + Memory Matrix game
│   ├── 404.php               # Page Not Found + Neon Snake game
│   ├── 500.php               # Server Fault + Bug Catcher game
│   └── 503.php               # Service Unavailable + Reaction Pulse game
├── includes/
│   ├── .htaccess             # Blocks direct browser access
│   ├── config.php            # Profile info, stats, about, projects, skills & links
│   ├── functions.php         # Helper utilities, escaping, CSRF & icons
│   └── partials/             # Reusable UI components
│       ├── head.php
│       ├── navbar.php
│       ├── footer.php
│       ├── project-card.php
│       └── project-modal.php
├── assets/
│   ├── css/style.css         # Theme variables, responsive layouts & print styles
│   ├── js/main.js            # UI interactions, modals, counters & animations
│   └── img/
│       ├── profile.png       # Profile portrait photo
│       └── projects/         # Project screenshots folder
└── data/
    ├── .htaccess             # Blocks direct HTTP access to stored messages
    └── messages.json         # Stored contact form messages
```
