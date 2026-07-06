<?php
// ===================================
// Portfolio Configuration
// ===================================

$config = [
    'name'          => 'Rana Harshiddh R.',
    'short_name'    => 'HARSHIDDH',
    'title'         => 'Full Stack Developer',
    'tagline'       => 'Building modern, responsive & scalable web applications using React.js, Node.js, Express.js and MySQL.',
    'email'         => 'ranaharshiddh1506@gmail.com',
    'phone'         => '',
    'location'      => 'AHMEDABAD, GUJARAT',
    'github'        => 'https://github.com/Harshiddh15',
    'linkedin'      => 'https://linkedin.com/in/rana-harshiddh-39358035b',
    'twitter'       => '#',
    'resume_link'   => 'assets/cv/Harshiddh_Rana_CV.pdf',
    'profile_image' => 'assets/images/profile.png',
];

// ── Skills (only real, honest skills) ──────────────────────────────────────
$skills = [
    'Frontend' => [
        ['name' => 'HTML5',                  'level' => 90],
        ['name' => 'CSS3',                   'level' => 85],
        ['name' => 'JavaScript (ES6+)',      'level' => 78],
        ['name' => 'Bootstrap',              'level' => 85],
        ['name' => 'Responsive Web Design',  'level' => 82],
    ],
    'Backend' => [
        ['name' => 'PHP',                    'level' => 85],
        ['name' => 'Node.js (Basic)',        'level' => 50],
        ['name' => 'Express.js (Basic)',     'level' => 45],
    ],
    'Database' => [
        ['name' => 'MySQL',                  'level' => 80],
    ],
    'Programming Languages' => [
        ['name' => 'PHP',                    'level' => 85],
        ['name' => 'Java',                   'level' => 65],
        ['name' => 'Python',                 'level' => 60],
        ['name' => 'JavaScript',             'level' => 78],
    ],
    'Tools & DevOps' => [
        ['name' => 'Git',                    'level' => 80],
        ['name' => 'GitHub',                 'level' => 80],
        ['name' => 'VS Code',                'level' => 90],
        ['name' => 'XAMPP',                  'level' => 85],
        ['name' => 'Postman',               'level' => 72],
    ],
    'Other Skills' => [
        ['name' => 'CRUD Operations',        'level' => 88],
        ['name' => 'REST API Basics',        'level' => 75],
        ['name' => 'Database Design',        'level' => 75],
        ['name' => 'Debugging',              'level' => 78],
        ['name' => 'Problem Solving',        'level' => 75],
        ['name' => 'Team Collaboration',     'level' => 80],
    ],
];

// ── Projects ───────────────────────────────────────────────────────────────
$projects = [
    [
        'title'       => 'Food Package Ordering System',
        'description' => 'Developed a Full Stack Food Ordering Web Application using React.js, Node.js, Express.js, MySQL, HTML, CSS, JavaScript, and Bootstrap. The application allows users to browse food packages, place orders, manage customer information, and perform CRUD operations. The system focuses on responsive design, efficient database management, and user-friendly functionality.',
        'tech'        => ['React.js', 'Node.js', 'Express.js', 'MySQL', 'JavaScript', 'Bootstrap'],
        'github'      => 'https://github.com/Harshiddh15',
        'live'        => '#',
        'icon'        => '🍽️',
        'color'       => '#6c63ff',
        'status'      => 'Testing & Final Optimization Phase',
        'status_color'=> '#ffa500',
    ],
];

// ── Experience ─────────────────────────────────────────────────────────────
// No professional experience — showing honest availability message
$experience = [];
$experience_note = 'Open to Internship and Entry-Level Software Developer Opportunities.';

// ── Education ──────────────────────────────────────────────────────────────
$education = [
    [
        'degree'  => 'Bachelor of Computer Applications (Honours)',
        'school'  => 'Currently Pursuing',
        'period'  => 'Ongoing',
        'desc'    => 'Currently pursuing BCA (Honours) to further strengthen my technical knowledge in computer science, software development, and modern web technologies.',
        'icon'    => '🎓',
        'badge'   => 'In Progress',
        'badge_color' => '#00d4aa',
    ],
    [
        'degree'  => 'Bachelor of Computer Applications (BCA)',
        'school'  => 'Completed',
        'period'  => 'Completed',
        'desc'    => 'Successfully completed my Bachelor of Computer Applications.',
        'icon'    => '📜',
        'badge'   => 'Completed',
        'badge_color' => '#6c63ff',
    ],
];
?>
