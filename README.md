# TUHIN.DEV — Personal Portfolio & CV Web App

A responsive dark-glass personal portfolio and printable CV web application built with PHP, vanilla JavaScript, and modern CSS.

## Project Structure

```text
tuhin-portfolio/
├── index.php               # Main portfolio landing page
├── .htaccess               # Security rules, clean URLs & custom 404 fallback
├── favicon.svg             # Website favicon
├── robots.txt              # Search engine crawler rules
├── README.md               # Project documentation
├── app/
│   ├── config.php          # Profile info, stats, about, projects, skills & links
│   ├── functions.php       # Helper utilities, escaping & security functions
│   ├── pages/              # Dedicated pages
│   │   ├── about.php       # Full About Me page
│   │   ├── projects.php    # All Projects archive with search & filters
│   │   ├── cv.php          # Printable A4 CV / Résumé
│   │   ├── contact.php     # AJAX & fallback contact form handler
│   │   ├── inbox.php       # Password-protected contact inbox
│   │   ├── error.php       # Dynamic HTTP error page (400/403/404/500/503)
│   │   └── 404.php         # 404 entry point
│   └── partials/           # Shared layout components
│       ├── head.php
│       ├── navbar.php
│       ├── footer.php
│       ├── project-card.php
│       └── project-modal.php
├── assets/
│   ├── css/style.css       # Theme variables, responsive layouts & print styles
│   ├── js/main.js          # UI interactions, modals, counters & animations
│   └── img/                # Images and visual assets
└── data/
    ├── .htaccess           # Blocks direct HTTP access to stored messages
    └── messages.json       # Stored contact form messages
```
