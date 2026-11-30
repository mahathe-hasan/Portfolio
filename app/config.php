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
    'photo_url'       => 'assets/img/Md. Mahathe Hasan Tuhin.png',

    'cv_url'          => '', // e.g. 'assets/cv.pdf' (empty = opens pages/cv.php)
    'typing_lines'    => [
        'Building Modern Websites',
        'Responsive Web Experiences',
        'Creative Frontend Solutions',
    ],
    'intro'           => "I'm a passionate Frontend Web Developer from Bangladesh who loves building modern, responsive, and user-friendly websites. I enjoy transforming creative ideas into functional digital experiences using modern web technologies.",
];

$experience = [
    [
        'role'        => 'Junior Developer Intern',
        'company'     => 'NextSphere Technologies',
        'period'      => 'Former Intern',
        'location'    => '',
        'description' => 'Worked as a Junior Developer Intern at NextSphere Technologies, gaining hands-on experience in modern frontend development workflows, responsive UI building, and collaborative problem-solving.',
        'highlights'  => [],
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
    'contact'    => 'Contact',
];

/* Contact form settings */
$contact_settings = [
    'notify_email'   => 'mrmehedi112024@gmail.com',
    'from_email'     => '',
    'inbox_password' => '',
    'cooldown'       => 60,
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
        'image'          => 'assets/img/crims-student.png',
        'tech'           => ['PHP', 'MySQL', 'HTML5', 'CSS3', 'JavaScript'],
        'url'            => 'https://crimsdgpi.infinityfreeapp.com/public_notice/index.php',
        'live'           => true,
        'featured'       => true,
        'featured_order' => 1,
    ],
    [
        'title'          => 'Tuhin.dev',
        'description'    => 'Personal developer portfolio showcasing frontend engineering, UI motion, education, services, and interactive contact.',
        'image'          => 'assets/img/tuhin-dev.png',
        'tech'           => ['PHP', 'HTML5', 'CSS3', 'JavaScript'],
        'url'            => 'https://md-mahathe-hasan-tuhin.infinityfreeapp.com/',
        'live'           => true,
        'featured'       => true,
        'featured_order' => 2,
    ],
    [
        'title'          => 'Fashion Zone',
        'description'    => 'Modern, responsive fashion storefront interface designed with clean product cards, mobile-first layout, and smooth UI interactions.',
        'image'          => 'assets/img/Fassion-zone.png',
        'tech'           => ['HTML5', 'CSS3', 'JavaScript', 'Bootstrap'],
        'url'            => '',
        'live'           => false,
        'featured'       => true,
        'featured_order' => 3,
    ],
    
];