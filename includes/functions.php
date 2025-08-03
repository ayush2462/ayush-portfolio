<?php
// Helper functions for the portfolio

/**
 * Get GitHub user data
 */
function getGitHubData($username)
{
    $cache_file = CACHE_DIR . "github_{$username}.json";

    // Check if cache exists and is still valid
    if (file_exists($cache_file) && (time() - filemtime($cache_file)) < CACHE_DURATION) {
        return json_decode(file_get_contents($cache_file), true);
    }

    $user_url = GITHUB_API_URL . "/users/{$username}";
    $repos_url = GITHUB_API_URL . "/users/{$username}/repos?sort=updated&per_page=10";

    $user_data = fetchJsonData($user_url);
    $repos_data = fetchJsonData($repos_url);

    $github_data = [
        'user' => $user_data,
        'repositories' => $repos_data,
        'last_updated' => date('Y-m-d H:i:s')
    ];

    // Cache the data
    if (!is_dir(CACHE_DIR)) {
        mkdir(CACHE_DIR, 0755, true);
    }
    file_put_contents($cache_file, json_encode($github_data, JSON_PRETTY_PRINT));

    return $github_data;
}

/**
 * Fetch JSON data from URL
 */
function fetchJsonData($url)
{
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => [
                'User-Agent: Ayush-Portfolio-Site/1.0',
                'Accept: application/json'
            ],
            'timeout' => 10
        ]
    ]);

    $data = @file_get_contents($url, false, $context);

    if ($data === false) {
        return null;
    }

    return json_decode($data, true);
}

/**
 * Get portfolio data from local file or cache
 */
function getPortfolioData()
{
    $data_file = __DIR__ . '/../data/portfolio.json';

    if (file_exists($data_file)) {
        return json_decode(file_get_contents($data_file), true);
    }

    return null;
}

/**
 * Save portfolio data
 */
function savePortfolioData($data)
{
    $data_file = __DIR__ . '/../data/portfolio.json';
    $data_dir = dirname($data_file);

    if (!is_dir($data_dir)) {
        mkdir($data_dir, 0755, true);
    }

    return file_put_contents($data_file, json_encode($data, JSON_PRETTY_PRINT));
}

/**
 * Format date for display
 */
function formatDate($date)
{
    if (!$date) return 'N/A';
    return date('M j, Y', strtotime($date));
}

/**
 * Get time ago format
 */
function timeAgo($date)
{
    if (!$date) return 'Unknown';

    $time = time() - strtotime($date);

    if ($time < 60) return 'just now';
    if ($time < 3600) return floor($time / 60) . ' minutes ago';
    if ($time < 86400) return floor($time / 3600) . ' hours ago';
    if ($time < 604800) return floor($time / 86400) . ' days ago';
    if ($time < 2629746) return floor($time / 604800) . ' weeks ago';
    if ($time < 31556952) return floor($time / 2629746) . ' months ago';
    return floor($time / 31556952) . ' years ago';
}

/**
 * Sanitize output
 */
function sanitize($string)
{
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Get programming language colors
 */
function getLanguageColor($language)
{
    $colors = [
        'JavaScript' => '#f1e05a',
        'HTML' => '#e34c26',
        'CSS' => '#1572B6',
        'PHP' => '#4F5D95',
        'Python' => '#3572A5',
        'Java' => '#b07219',
        'C++' => '#f34b7d',
        'C' => '#555555',
        'TypeScript' => '#2b7489',
        'React' => '#61dafb',
        'Vue' => '#2c3e50'
    ];

    return $colors[$language] ?? '#666666';
}

/**
 * Generate meta tags
 */
function generateMetaTags($title = '', $description = '', $image = '')
{
    $site_name = SITE_NAME;
    $full_title = $title ? "{$title} - {$site_name}" : $site_name;
    $default_description = "Portfolio of Ayush Vishwakarma - CSE Student & Web Developer at Krishna Engineering College, Ghaziabad";
    $meta_description = $description ?: $default_description;
    $og_image = $image ?: SITE_URL . '/assets/images/og-image.jpg';

    return [
        'title' => $full_title,
        'description' => $meta_description,
        'image' => $og_image
    ];
}

/**
 * Check if string is valid URL
 */
function isValidUrl($url)
{
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

/**
 * Get file size in human readable format
 */
function formatBytes($size, $precision = 2)
{
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];

    for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
        $size /= 1024;
    }

    return round($size, $precision) . ' ' . $units[$i];
}
