# TUHIN.DEV — Personal Portfolio & CV Web App

A responsive dark-glass personal portfolio and printable CV web application built with PHP, vanilla JavaScript, and modern CSS.

## Project Structure

```text
tuhin-portfolio/
├── index.php               # Main portfolio landing page
├── favicon.svg             # Website favicon
├── robots.txt              # Search engine crawler rules
├── README.md               # Project documentation
├── app/
│   ├── config.php          # Profile info, projects, skills, experience & links
│   ├── functions.php       # Helper utilities, escaping & security functions
│   ├── pages/              # Sub-pages
│   │   ├── 404.php
│   │   ├── contact.php
│   │   ├── cv.php
│   │   └── inbox.php
│   └── partials/           # Shared layout components
│       ├── head.php
│       ├── navbar.php
│       └── footer.php
├── assets/
│   ├── css/style.css       # Theme variables, responsive layouts & print styles
│   ├── js/main.js          # UI interactions, project search/filter & animations
│   └── img/                # Images and visual assets
└── data/
    └── messages.json       # Stored contact form messages