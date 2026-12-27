<?php
/**
 * TUHIN.DEV — Personal Portfolio Configuration
 * Edit this file to update your details. Empty strings ("") are automatically hidden.
 */

$profile = [
    'name'            => 'Md. Mahathe Hasan Tuhin',
    'logo'            => 'TUHIN.DEV',
    'title'           => 'Frontend Web Developer',
    'location'        => 'Dhaka, Bangladesh',
    'phone'           => '01570201997',
    'phone_intl'      => '+8801570201997',
    'linkedin'        => 'https://www.linkedin.com/in/md-mahathe-hasan-tuhin/',
    'linkedin_label'  => 'linkedin.com/in/md-mahathe-hasan-tuhin/',
    'email'           => 'mrmehedi112024@gmail.com',
    'github'          => 'https://github.com/mahathe-hasan',
    'github_username' => 'mahathe-hasan',

    // =========================================================================
    // [PHOTO ADD] Put your photo inside "assets/img/" (e.g., profile.jpg)
    // and write 'assets/img/profile.jpg' inside the quotes below:
    // =========================================================================
    'photo_url'       => 'assets/img/profile.png',

    'cv_url'          => '', // e.g. 'assets/cv.pdf' (empty = opens cv.php)
    'typing_lines'    => [
        'Building Modern Websites',
        'Responsive Web Experiences',
        'Creative Frontend Solutions',
    ],
    'intro'           => "I'm a passionate Frontend Web Developer from Bangladesh who loves building modern, responsive, and user-friendly websites. I enjoy transforming creative ideas into functional digital experiences using modern web technologies.",
    'footer_note'     => 'Frontend Web Developer crafting modern, responsive websites. This site is my personal portfolio showcase.',
];

$stats = [
    ['value' => '3+',   'label' => 'Featured Projects'],
    ['value' => '2',    'label' => 'Skill Certifications'],
    ['value' => '1',    'label' => 'Industry Internship'],
    ['value' => '100%', 'label' => 'Responsive Focus'],
];

$about = [
    'lead_prefix' => "I'm Md. Mahathe Hasan Tuhin, a Computer Science and Technology student and aspiring",
    'lead_em'     => 'Frontend Web Developer',
    'lead_suffix' => 'from Dhaka, Bangladesh.',
    'blocks'      => [
        [
            'heading' => 'The journey',
            'text'    => 'I have completed professional training in Web Design and Development for Freelancing (Level 3) and Android Mobile Application Development (Level 4), with past internship experience at NextSphere Technologies.',
        ],
        [
            'heading' => 'What I do',
            'text'    => 'My primary focus is frontend development, where I work with HTML, CSS, JavaScript, Bootstrap, and responsive web design.',
        ],
        [
            'heading' => "Where I'm heading",
            'text'    => 'I continuously work on improving my technical knowledge, developing practical projects, and learning new technologies — with the goal of growing into a frontend developer who builds fast, accessible, and genuinely useful websites.',
        ],
    ],
    'highlights'  => [
        ['cap',       'CST Diploma',            'Computer Science & Technology at Dhaka Polytechnic Institute'],
        ['award',     '2 Professional Courses', 'Web Design & Development (L3) and Android App Development (L4)'],
        ['briefcase', 'Internship Background',  'Former Junior Developer Intern at NextSphere Technologies'],
        ['target',    'Frontend Focus',         'HTML, CSS, JavaScript, Bootstrap & responsive design'],
    ],
];

$experience = [
    [
        'role'        => 'Junior Developer Intern',
        'company'     => 'NextSphere Technologies',
        'period'      => 'Former Intern',
        'location'    => '',
        'description' => 'Worked as a Junior Developer Intern at NextSphere Technologies, gaining hands-on experience in modern frontend development workflows, responsive UI building, and collaborative problem-solving.',
        'highlights'  => [
            'Built responsive user interfaces using HTML5, CSS3, JavaScript, and Bootstrap.',
            'Collaborated with senior developers on frontend workflows and UI bug fixes.',
            'Improved cross-device layout consistency and mobile usability across web pages.',
        ],
    ],
];

$education = [
    [
        'title'       => 'Diploma in Engineering',
        'detail'      => 'Computer Science and Technology (CST)',
        'institution' => 'Dhaka Polytechnic Institute',
    ],
    [
        'title'       => 'Higher Secondary Certificate (HSC)',
        'detail'      => 'Completed',
        'institution' => '',
    ],
];

$certifications = [
    [
        'title'  => 'Web Design and Development for Freelancing',
        'level'  => 'Level 3',
        'status' => 'Completed',
    ],
    [
        'title'  => 'Android Mobile Application Development',
        'level'  => 'Level 4',
        'status' => 'Completed',
    ],
];

function devicon($n) {
    return "https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/$n/$n-original.svg";
}

$primary_skills = [
    ['name' => 'HTML5',                 'icon' => devicon('html5'),      'note' => 'Semantic, accessible markup'],
    ['name' => 'CSS3',                  'icon' => devicon('css3'),       'note' => 'Layouts, Flexbox, Grid, animation'],
    ['name' => 'JavaScript',            'icon' => devicon('javascript'), 'note' => 'DOM, events, interactivity'],
    ['name' => 'Bootstrap',             'icon' => devicon('bootstrap'),  'note' => 'Rapid, consistent UI builds'],
    ['name' => 'Responsive Web Design', 'icon' => '',                    'note' => 'Mobile-first, every screen size'],
    ['name' => 'Frontend Development',  'icon' => '',                    'note' => 'From design to working website'],
];

$additional_skills = [
    ['name' => 'Android App Development', 'icon' => devicon('android')],
    ['name' => 'Java',                    'icon' => devicon('java')],
    ['name' => 'Kotlin',                  'icon' => devicon('kotlin')],
];

$services = [
    ['Responsive Website Design',      'Layouts that look and work great on phones, tablets and desktops.'],
    ['Frontend Web Development',       'Turning designs into clean, fast HTML, CSS and JavaScript.'],
    ['Landing Page Development',       'Focused single pages that present a product or idea clearly.'],
    ['Website Redesign',               'Refreshing outdated sites with a modern look and better usability.'],
    ['Bootstrap Website Development',  'Reliable, consistent websites built on the Bootstrap framework.'],
    ['Modern UI Implementation',       'Polished interfaces with thoughtful spacing, type and motion.'],
];

$nav_items = [
    'home'       => 'Home',
    'about'      => 'About',
    'skills'     => 'Skills',
    'experience' => 'Experience',
    'projects'   => 'Projects',
    'education'  => 'Education',
    'services'   => 'Services',
    'contact'    => 'Contact',
];

/* Contact form settings */
$contact_settings = [
    'notify_email' => 'mrmehedi112024@gmail.com',
    'from_email'   => '',
    'cooldown'     => 60,
];

/* Portfolio Projects
 * - 'featured' => true  : উপরের ৩টি প্রজেক্টে রাখতে চাইলে true দাও
 * - 'featured_order'    : উপরে ১, ২, ৩ নম্বর সিরিয়াল ঠিক করে
 * - 'live' => true/false: লাইভ হলে true, না হলে false
 */
$projects = [
    [
        'title'          => 'CRMIS Student Portal',
        'description'    => 'Class Record & Information Management System and student portal featuring routines, notices, task tracking, and attendance reporting.',
        'features'       => [
            'Centralized class routine, notice board, and daily academic updates.',
            'Student task tracking and attendance reporting dashboard.',
            'Responsive PHP & MySQL backend built for fast mobile and desktop access.',
        ],
        'image'          => 'assets/img/projects/crims-student.png',
        'tech'           => ['PHP', 'MySQL', 'HTML5', 'CSS3', 'JavaScript'],
        'url'            => 'https://crimsdgpi.infinityfreeapp.com/public_notice/index.php',
        'github'         => '',
        'live'           => true,
        'featured'       => true,
        'featured_order' => 1,
    ],
    [
        'title'          => 'Tuhin.dev',
        'description'    => 'Personal developer portfolio showcasing frontend engineering, UI motion, education, services, and interactive contact.',
        'features'       => [
            'Editorial dark obsidian glassmorphism with custom cursor and card spotlights.',
            'Dynamic PHP architecture with printable A4 CV and AJAX contact form.',
            'SEO structured data, responsive breakpoints, and accessible interactions.',
        ],
        'image'          => 'assets/img/projects/tuhin-dev.png',
        'tech'           => ['PHP', 'HTML5', 'CSS3', 'JavaScript'],
        'url'            => 'https://md-mahathe-hasan-tuhin.infinityfreeapp.com/',
        'github'         => '',
        'live'           => true,
        'featured'       => true,
        'featured_order' => 2,
    ],
    [
        'title'          => 'Fashion Zone',
        'description'    => 'Modern, responsive fashion storefront interface designed with clean product cards, mobile-first layout, and smooth UI interactions.',
        'features'       => [
            'Clean e-commerce product grid with clear visual hierarchy and pricing.',
            'Mobile-first Bootstrap & CSS3 layout tailored for smooth browsing.',
            'Interactive storefront sections designed for high-conversion UX.',
        ],
        'image'          => 'assets/img/projects/fashion-zone.png',
        'tech'           => ['HTML5', 'CSS3', 'JavaScript', 'Bootstrap'],
        'url'            => '',
        'github'         => '',
        'live'           => false,
        'featured'       => true,
        'featured_order' => 3,
    ],
];

/* Load overrides saved by Admin Panel (data/portfolio.json) */
$_portfolio_json = dirname(__DIR__) . '/data/portfolio.json';
if (is_file($_portfolio_json)) {
    $_saved = json_decode((string) @file_get_contents($_portfolio_json), true);
    if (is_array($_saved)) {
        if (!empty($_saved['profile']) && is_array($_saved['profile'])) {
            $profile = array_merge($profile, $_saved['profile']);
        }
        if (!empty($_saved['contact_settings']) && is_array($_saved['contact_settings'])) {
            $contact_settings = array_merge($contact_settings, $_saved['contact_settings']);
        }
        if (isset($_saved['stats']) && is_array($_saved['stats']) && count($_saved['stats']) > 0) {
            $stats = array_values($_saved['stats']);
        }
        if (!empty($_saved['about']) && is_array($_saved['about'])) {
            $about = array_merge($about, $_saved['about']);
        }
        if (isset($_saved['primary_skills']) && is_array($_saved['primary_skills'])) {
            $primary_skills = array_values($_saved['primary_skills']);
        }
        if (isset($_saved['additional_skills']) && is_array($_saved['additional_skills'])) {
            $additional_skills = array_values($_saved['additional_skills']);
        }
        if (isset($_saved['experience']) && is_array($_saved['experience'])) {
            $experience = array_values($_saved['experience']);
        }
        if (isset($_saved['education']) && is_array($_saved['education'])) {
            $education = array_values($_saved['education']);
        }
        if (isset($_saved['certifications']) && is_array($_saved['certifications'])) {
            $certifications = array_values($_saved['certifications']);
        }
        if (isset($_saved['services']) && is_array($_saved['services'])) {
            $services = array_values($_saved['services']);
        }
        if (isset($_saved['projects']) && is_array($_saved['projects'])) {
            $projects = array_values($_saved['projects']);
        }
    }
}
unset($_portfolio_json, $_saved);