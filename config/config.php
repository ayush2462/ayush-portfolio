<?php
// Main configuration file for Ayush's Portfolio

// Site configuration
define('SITE_NAME', 'Ayush Vishwakarma - Portfolio');
define('SITE_URL', 'http://localhost/ayush-portfolio');
define('SITE_EMAIL', 'av6308151@gmail.com');

// GitHub configuration
define('GITHUB_USERNAME', 'ayush2462');
define('GITHUB_API_URL', 'https://api.github.com');

// LinkedIn configuration (public profile data)
define('LINKEDIN_PROFILE_ID', 'ayush-vishwakarma-294451226');

// Cache settings
define('CACHE_DURATION', 3600); // 1 hour in seconds
define('CACHE_DIR', __DIR__ . '/../cache/');

// Personal Information (fallback if APIs fail)
$personal_info = [
    'name' => 'Ayush Vishwakarma',
    'title' => 'CSE Student & Web Developer',
    'location' => 'Ghaziabad, Uttar Pradesh, India',
    'bio' => 'A vibrant and passionate at Sahaj Plastocon, thriving on problem-solving and actively excelling as a software engineer!',
    'education' => 'Krishna Egineering College, Ghaziabad, Uttar Pradesh, India',
    'interests' => [
        'Web Development',
        'Problem Solving',
        'Software Engineering',
        'Coding',
        'Presenting new ideas into real life experiments'
    ],
    'skills' => [
        'HTML', 'CSS', 'JavaScript', 'PHP', 'Web Development', 'Software Engineering', 'Problem Solving','React', 'Node.js', 'Angular', 'MongoDB', 'MySQL'
    ],
    'contact' => [
        'github' => 'https://github.com/ayush2462',
        'linkedin' => 'https://www.linkedin.com/in/ayush-vishwakarma-294451226/'
    ]
];

// Database configuration (if needed for advanced features)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ayush_portfolio');

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>