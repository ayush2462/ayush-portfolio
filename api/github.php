<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

require_once '../config/config.php';
require_once '../includes/functions.php';

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

try {
    // Get GitHub username from config or parameter
    $username = $_GET['username'] ?? GITHUB_USERNAME;
    $refresh = isset($_GET['refresh']) && $_GET['refresh'] === 'true';
    
    if (empty($username)) {
        throw new Exception('GitHub username is required');
    }
    
    // Clear cache if refresh is requested
    if ($refresh) {
        $cache_file = CACHE_DIR . "github_{$username}.json";
        if (file_exists($cache_file)) {
            unlink($cache_file);
        }
    }
    
    // Get GitHub data
    $github_data = getGitHubData($username);
    
    if (!$github_data) {
        throw new Exception('Failed to fetch GitHub data');
    }
    
    // Format the response
    $response = [
        'success' => true,
        'data' => [
            'user' => [
                'login' => $github_data['user']['login'] ?? $username,
                'name' => $github_data['user']['name'] ?? 'Unknown',
                'avatar_url' => $github_data['user']['avatar_url'] ?? '',
                'bio' => $github_data['user']['bio'] ?? '',
                'location' => $github_data['user']['location'] ?? '',
                'company' => $github_data['user']['company'] ?? '',
                'blog' => $github_data['user']['blog'] ?? '',
                'public_repos' => $github_data['user']['public_repos'] ?? 0,
                'followers' => $github_data['user']['followers'] ?? 0,
                'following' => $github_data['user']['following'] ?? 0,
                'created_at' => $github_data['user']['created_at'] ?? '',
                'updated_at' => $github_data['user']['updated_at'] ?? '',
                'html_url' => $github_data['user']['html_url'] ?? "https://github.com/{$username}"
            ],
            'repositories' => array_map(function($repo) {
                return [
                    'id' => $repo['id'] ?? 0,
                    'name' => $repo['name'] ?? 'Unknown',
                    'full_name' => $repo['full_name'] ?? '',
                    'description' => $repo['description'] ?? null,
                    'html_url' => $repo['html_url'] ?? '',
                    'homepage' => $repo['homepage'] ?? null,
                    'language' => $repo['language'] ?? null,
                    'stargazers_count' => $repo['stargazers_count'] ?? 0,
                    'watchers_count' => $repo['watchers_count'] ?? 0,
                    'forks_count' => $repo['forks_count'] ?? 0,
                    'size' => $repo['size'] ?? 0,
                    'default_branch' => $repo['default_branch'] ?? 'main',
                    'topics' => $repo['topics'] ?? [],
                    'visibility' => $repo['visibility'] ?? 'public',
                    'pushed_at' => $repo['pushed_at'] ?? '',
                    'created_at' => $repo['created_at'] ?? '',
                    'updated_at' => $repo['updated_at'] ?? ''
                ];
            }, $github_data['repositories'] ?? []),
            'stats' => [
                'total_repos' => count($github_data['repositories'] ?? []),
                'total_stars' => array_sum(array_column($github_data['repositories'] ?? [], 'stargazers_count')),
                'total_forks' => array_sum(array_column($github_data['repositories'] ?? [], 'forks_count')),
                'languages' => getLanguageStats($github_data['repositories'] ?? []),
                'last_updated' => $github_data['last_updated'] ?? date('Y-m-d H:i:s')
            ]
        ],
        'cached' => !$refresh && file_exists(CACHE_DIR . "github_{$username}.json"),
        'cache_expires' => date('Y-m-d H:i:s', time() + CACHE_DURATION)
    ];
    
    echo json_encode($response, JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_PRETTY_PRINT);
}

/**
 * Get language statistics from repositories
 */
function getLanguageStats($repositories) {
    $languages = [];
    
    foreach ($repositories as $repo) {
        if (!empty($repo['language'])) {
            $lang = $repo['language'];
            if (!isset($languages[$lang])) {
                $languages[$lang] = [
                    'count' => 0,
                    'size' => 0,
                    'color' => getLanguageColor($lang)
                ];
            }
            $languages[$lang]['count']++;
            $languages[$lang]['size'] += $repo['size'] ?? 0;
        }
    }
    
    // Sort by count (descending)
    uasort($languages, function($a, $b) {
        return $b['count'] - $a['count'];
    });
    
    return $languages;
}

/**
 * Get GitHub repository languages (requires additional API call)
 */
function getRepositoryLanguages($username, $repo_name) {
    $url = GITHUB_API_URL . "/repos/{$username}/{$repo_name}/languages";
    $data = fetchJsonData($url);
    
    if (!$data) {
        return [];
    }
    
    $total = array_sum($data);
    $languages = [];
    
    foreach ($data as $language => $bytes) {
        $percentage = $total > 0 ? round(($bytes / $total) * 100, 2) : 0;
        $languages[] = [
            'name' => $language,
            'bytes' => $bytes,
            'percentage' => $percentage,
            'color' => getLanguageColor($language)
        ];
    }
    
    // Sort by bytes (descending)
    usort($languages, function($a, $b) {
        return $b['bytes'] - $a['bytes'];
    });
    
    return $languages;
}

/**
 * Get GitHub user events (recent activity)
 */
function getGitHubEvents($username, $limit = 10) {
    $url = GITHUB_API_URL . "/users/{$username}/events/public?per_page={$limit}";
    $events = fetchJsonData($url);
    
    if (!$events) {
        return [];
    }
    
    $formatted_events = [];
    
    foreach ($events as $event) {
        $formatted_event = [
            'type' => $event['type'],
            'repo' => $event['repo']['name'] ?? 'Unknown',
            'created_at' => $event['created_at'],
            'formatted_date' => timeAgo($event['created_at'])
        ];
        
        // Add event-specific data
        switch ($event['type']) {
            case 'PushEvent':
                $formatted_event['commits'] = count($event['payload']['commits'] ?? []);
                $formatted_event['message'] = 'Pushed ' . $formatted_event['commits'] . ' commit(s)';
                break;
                
            case 'CreateEvent':
                $ref_type = $event['payload']['ref_type'] ?? 'repository';
                $formatted_event['message'] = 'Created ' . $ref_type;
                break;
                
            case 'WatchEvent':
                $formatted_event['message'] = 'Starred repository';
                break;
                
            case 'ForkEvent':
                $formatted_event['message'] = 'Forked repository';
                break;
                
            case 'IssuesEvent':
                $action = $event['payload']['action'] ?? 'updated';
                $formatted_event['message'] = ucfirst($action) . ' issue';
                break;
                
            case 'PullRequestEvent':
                $action = $event['payload']['action'] ?? 'updated';
                $formatted_event['message'] = ucfirst($action) . ' pull request';
                break;
                
            default:
                $formatted_event['message'] = str_replace('Event', '', $event['type']);
        }
        
        $formatted_events[] = $formatted_event;
    }
    
    return $formatted_events;
}
?>