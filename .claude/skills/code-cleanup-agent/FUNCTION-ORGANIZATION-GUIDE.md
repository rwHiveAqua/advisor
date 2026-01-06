# Function Organization Guide

This guide provides detailed procedures for organizing PHP functions into the `_fun/` directory structure.

## Overview

Proper function organization:
- Makes code reusable across files
- Improves maintainability
- Enables better testing
- Follows separation of concerns
- Reduces code duplication

## Function Directory Structure

```
_fun/
├── function_auth.php       # Authentication & session management
├── function_logs.php       # Logging and activity tracking
├── function_analytics.php  # Analytics and metrics
├── function_ui.php         # UI helpers and HTML generation
├── function_validation.php # Input validation and sanitization
└── function_db.php         # Database operations (future)
```

## Function Categorization

### Authentication Functions ([_fun/function_auth.php](_fun/function_auth.php))

**Purpose**: Handle user authentication, sessions, and OAuth

**Functions to include**:
```php
<?php
/**
 * Authentication Functions
 * Handles user login, logout, session management, and OAuth
 *
 * @package Advisor
 * @author Advisor Team
 */

/**
 * Check if user is currently logged in
 *
 * @return bool True if user is logged in, false otherwise
 */
function isUserLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Redirect to login page if user is not authenticated
 *
 * @param string $redirect_url URL to redirect to after login
 * @return void Exits script if not logged in
 */
function requireLogin($redirect_url = 'index.php') {
    if (!isUserLoggedIn()) {
        $_SESSION['redirect_after_login'] = $redirect_url;
        header('Location: login.php');
        exit();
    }
}

/**
 * Handle Google OAuth callback
 * Exchange authorization code for access token and user info
 *
 * @param string $code OAuth authorization code
 * @param string $client_id Google Client ID
 * @param string $client_secret Google Client Secret
 * @param string $redirect_uri Redirect URI
 * @return array|false User data array or false on failure
 */
function handleGoogleOAuth($code, $client_id, $client_secret, $redirect_uri) {
    // TODO: Implement actual OAuth token exchange
    // Currently simulated for development

    // This would make API call to Google
    // $token = exchangeCodeForToken($code, $client_id, $client_secret, $redirect_uri);
    // $user_info = getUserInfo($token);

    // Simulation for now
    return [
        'id' => '1',
        'name' => 'Demo User',
        'email' => 'demo@example.com',
        'picture' => ''
    ];
}

/**
 * Create user session after successful authentication
 *
 * @param array $user_data User information array
 * @return void
 */
function createUserSession($user_data) {
    $_SESSION['user_id'] = $user_data['id'];
    $_SESSION['user_name'] = $user_data['name'];
    $_SESSION['user_email'] = $user_data['email'];
    $_SESSION['user_picture'] = $user_data['picture'] ?? '';
    $_SESSION['login_time'] = time();
}

/**
 * Destroy user session and log out
 *
 * @return void
 */
function logoutUser() {
    // Log the logout event before destroying session
    if (function_exists('logUserActivity')) {
        logUserActivity('logout');
    }

    session_destroy();
    session_start(); // Start fresh session
}

/**
 * Get current user data from session
 *
 * @return array|null User data array or null if not logged in
 */
function getCurrentUser() {
    if (!isUserLoggedIn()) {
        return null;
    }

    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'] ?? 'User',
        'email' => $_SESSION['user_email'] ?? '',
        'picture' => $_SESSION['user_picture'] ?? '',
        'login_time' => $_SESSION['login_time'] ?? null
    ];
}

/**
 * Check if session has expired (optional security feature)
 *
 * @param int $timeout Session timeout in seconds (default: 24 hours)
 * @return bool True if session expired, false otherwise
 */
function isSessionExpired($timeout = 86400) {
    if (!isset($_SESSION['login_time'])) {
        return false;
    }

    return (time() - $_SESSION['login_time']) > $timeout;
}
```

### Logging Functions ([_fun/function_logs.php](_fun/function_logs.php))

**Purpose**: Log user activities and system events

**Functions to include**:
```php
<?php
/**
 * Logging Functions
 * Handles user activity logging and system event tracking
 *
 * @package Advisor
 * @author Advisor Team
 */

/**
 * Log user activity to file
 *
 * @param string $action Action performed (e.g., 'login', 'logout', 'view_page')
 * @param array $additional_data Additional context data
 * @return bool True on success, false on failure
 */
function logUserActivity($action, $additional_data = []) {
    $log_dir = __DIR__ . '/../_logs/';

    // Ensure logs directory exists
    if (!is_dir($log_dir)) {
        mkdir($log_dir, 0755, true);
    }

    $user_id = $_SESSION['user_id'] ?? 'guest';
    $timestamp = date('Y-m-d H:i:s');
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

    $log_data = [
        'timestamp' => $timestamp,
        'user_id' => $user_id,
        'action' => $action,
        'ip' => $ip_address,
        'user_agent' => $user_agent,
        'data' => $additional_data
    ];

    $log_entry = json_encode($log_data) . PHP_EOL;
    $log_file = $log_dir . 'activity_' . date('Y-m-d') . '.log';

    return file_put_contents($log_file, $log_entry, FILE_APPEND | LOCK_EX) !== false;
}

/**
 * Write generic log message to file
 *
 * @param string $message Log message
 * @param string $level Log level (info, warning, error)
 * @param string $log_file Custom log file name (optional)
 * @return bool True on success, false on failure
 */
function writeLog($message, $level = 'info', $log_file = null) {
    $log_dir = __DIR__ . '/../_logs/';

    if (!is_dir($log_dir)) {
        mkdir($log_dir, 0755, true);
    }

    $timestamp = date('Y-m-d H:i:s');
    $log_entry = "[$timestamp] [$level] $message" . PHP_EOL;

    if ($log_file === null) {
        $log_file = 'system_' . date('Y-m-d') . '.log';
    }

    return file_put_contents($log_dir . $log_file, $log_entry, FILE_APPEND | LOCK_EX) !== false;
}

/**
 * Get activity logs for a specific user
 *
 * @param int $user_id User ID
 * @param int $limit Maximum number of entries to return
 * @param string $date Specific date (Y-m-d format) or null for all
 * @return array Array of log entries
 */
function getUserActivityLogs($user_id, $limit = 100, $date = null) {
    $log_dir = __DIR__ . '/../_logs/';
    $logs = [];

    if ($date) {
        $files = [$log_dir . 'activity_' . $date . '.log'];
    } else {
        $files = glob($log_dir . 'activity_*.log');
        rsort($files); // Most recent first
    }

    foreach ($files as $file) {
        if (!file_exists($file)) continue;

        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach (array_reverse($lines) as $line) {
            $entry = json_decode($line, true);

            if ($entry && $entry['user_id'] == $user_id) {
                $logs[] = $entry;

                if (count($logs) >= $limit) {
                    return $logs;
                }
            }
        }
    }

    return $logs;
}

/**
 * Clean up old log files
 *
 * @param int $days_to_keep Number of days to keep logs (default: 30)
 * @return int Number of files deleted
 */
function cleanupOldLogs($days_to_keep = 30) {
    $log_dir = __DIR__ . '/../_logs/';
    $cutoff_time = time() - ($days_to_keep * 86400);
    $deleted = 0;

    $files = glob($log_dir . '*.log');

    foreach ($files as $file) {
        if (filemtime($file) < $cutoff_time) {
            if (unlink($file)) {
                $deleted++;
            }
        }
    }

    return $deleted;
}
```

### UI Helper Functions ([_fun/function_ui.php](_fun/function_ui.php))

**Purpose**: Generate HTML components and UI elements

**Functions to include**:
```php
<?php
/**
 * UI Helper Functions
 * Generates HTML components and UI elements
 *
 * @package Advisor
 * @author Advisor Team
 */

/**
 * Safely escape output for HTML
 *
 * @param string $string String to escape
 * @return string Escaped string
 */
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Generate a card HTML element
 *
 * @param array $options Card options (icon, title, description)
 * @return string HTML for card
 */
function renderCard($options) {
    $defaults = [
        'icon' => '📋',
        'title' => 'Card Title',
        'description' => 'Card description',
        'class' => 'card',
        'onclick' => ''
    ];

    $opts = array_merge($defaults, $options);
    $onclick_attr = $opts['onclick'] ? ' onclick="' . e($opts['onclick']) . '"' : '';

    $html = '<div class="' . e($opts['class']) . '"' . $onclick_attr . '>';
    $html .= '<div class="card-icon">' . $opts['icon'] . '</div>';
    $html .= '<h3>' . e($opts['title']) . '</h3>';
    $html .= '<p>' . e($opts['description']) . '</p>';
    $html .= '</div>';

    return $html;
}

/**
 * Generate mentor item HTML
 *
 * @param array $mentor Mentor data (avatar, name, specialty)
 * @return string HTML for mentor item
 */
function renderMentorItem($mentor) {
    $defaults = [
        'avatar' => '👨‍💼',
        'name' => 'Mentor Name',
        'specialty' => 'Specialty description',
        'id' => ''
    ];

    $m = array_merge($defaults, $mentor);

    $html = '<div class="mentor-item">';
    $html .= '<div class="mentor-avatar">' . $m['avatar'] . '</div>';
    $html .= '<div class="mentor-info">';
    $html .= '<div class="mentor-name">' . e($m['name']) . '</div>';
    $html .= '<div class="mentor-specialty">' . e($m['specialty']) . '</div>';
    $html .= '</div>';
    $html .= '<button class="btn" onclick="connectToMentor(\'' . e($m['id']) . '\')">Connect</button>';
    $html .= '</div>';

    return $html;
}

/**
 * Generate helper item HTML
 *
 * @param array $helper Helper tool data
 * @return string HTML for helper item
 */
function renderHelperItem($helper) {
    $defaults = [
        'avatar' => '🔧',
        'name' => 'Helper Name',
        'description' => 'Helper description',
        'id' => ''
    ];

    $h = array_merge($defaults, $helper);

    $html = '<div class="helper-item">';
    $html .= '<div class="helper-avatar">' . $h['avatar'] . '</div>';
    $html .= '<div class="helper-info">';
    $html .= '<div class="helper-name">' . e($h['name']) . '</div>';
    $html .= '<div class="helper-description">' . e($h['description']) . '</div>';
    $html .= '</div>';
    $html .= '<button class="btn" onclick="useHelper(\'' . e($h['id']) . '\')">Use</button>';
    $html .= '</div>';

    return $html;
}

/**
 * Generate page header HTML
 *
 * @param string $title Page title
 * @param string $user_name Current user name
 * @return string HTML for header
 */
function renderHeader($title, $user_name) {
    $html = '<div class="header">';
    $html .= '<h1><span>🧭</span> ' . e($title) . '</h1>';
    $html .= '<div class="user-info">';
    $html .= '<span class="user-name">👋 ' . e($user_name) . '</span>';
    $html .= '<a href="login.php?logout=1" class="logout-btn">Logout</a>';
    $html .= '</div>';
    $html .= '</div>';

    return $html;
}

/**
 * Generate breadcrumb navigation
 *
 * @param array $items Breadcrumb items [['label' => 'Home', 'url' => '/']]
 * @return string HTML for breadcrumbs
 */
function renderBreadcrumbs($items) {
    if (empty($items)) return '';

    $html = '<nav class="breadcrumbs"><ol>';

    foreach ($items as $index => $item) {
        $is_last = ($index === count($items) - 1);

        $html .= '<li>';
        if (!$is_last && isset($item['url'])) {
            $html .= '<a href="' . e($item['url']) . '">' . e($item['label']) . '</a>';
        } else {
            $html .= '<span>' . e($item['label']) . '</span>';
        }
        $html .= '</li>';
    }

    $html .= '</ol></nav>';

    return $html;
}
```

### Validation Functions ([_fun/function_validation.php](_fun/function_validation.php))

**Purpose**: Validate and sanitize user input

**Functions to include**:
```php
<?php
/**
 * Validation Functions
 * Input validation and sanitization helpers
 *
 * @package Advisor
 * @author Advisor Team
 */

/**
 * Validate email address
 *
 * @param string $email Email to validate
 * @return bool True if valid, false otherwise
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Sanitize string input
 *
 * @param string $input Input string
 * @param bool $allow_html Whether to allow HTML tags
 * @return string Sanitized string
 */
function sanitizeString($input, $allow_html = false) {
    if ($allow_html) {
        return strip_tags($input, '<p><br><strong><em><a><ul><ol><li>');
    }

    return strip_tags($input);
}

/**
 * Validate and sanitize integer
 *
 * @param mixed $input Input value
 * @param int $min Minimum value
 * @param int $max Maximum value
 * @return int|false Sanitized integer or false if invalid
 */
function sanitizeInt($input, $min = null, $max = null) {
    $value = filter_var($input, FILTER_VALIDATE_INT);

    if ($value === false) {
        return false;
    }

    if ($min !== null && $value < $min) {
        return false;
    }

    if ($max !== null && $value > $max) {
        return false;
    }

    return $value;
}

/**
 * Validate URL
 *
 * @param string $url URL to validate
 * @return bool True if valid, false otherwise
 */
function isValidUrl($url) {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

/**
 * Sanitize filename for safe file operations
 *
 * @param string $filename Filename to sanitize
 * @return string Safe filename
 */
function sanitizeFilename($filename) {
    // Remove any path traversal attempts
    $filename = basename($filename);

    // Remove special characters
    $filename = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $filename);

    return $filename;
}
```

## Implementation Steps

### Step 1: Create Function Files

Create each function file with proper header:

```php
<?php
/**
 * [Function Category] Functions
 * [Brief description]
 *
 * @package Advisor
 * @author Advisor Team
 * @version 1.0
 */

// Prevent direct access
if (!defined('ADVISOR_APP')) {
    die('Direct access not permitted');
}

// Functions go here...
```

### Step 2: Extract Functions from Existing Files

Review [login.php](login.php) and [index.php](index.php) for:
- Authentication logic → `function_auth.php`
- Display helpers → `function_ui.php`
- Logging calls → `function_logs.php`

### Step 3: Add Includes to Main Files

Add to beginning of PHP files (after `session_start()`):

```php
<?php
session_start();

// Define app constant
define('ADVISOR_APP', true);

// Load function libraries
require_once '_fun/function_auth.php';
require_once '_fun/function_logs.php';
require_once '_fun/function_ui.php';
require_once '_fun/function_validation.php';

// Your code here...
```

### Step 4: Refactor Existing Code

**Before** (in [index.php](index.php)):
```php
<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_name = $_SESSION['user_name'] ?? 'User';
?>
```

**After**:
```php
<?php
session_start();
define('ADVISOR_APP', true);

require_once '_fun/function_auth.php';
require_once '_fun/function_ui.php';

// Check if user is logged in
requireLogin();

$user = getCurrentUser();
$user_name = $user['name'];
?>
```

## Function Documentation Standards

Use PHPDoc format for all functions:

```php
/**
 * Brief one-line description
 *
 * Longer description if needed, explaining the purpose,
 * behavior, and any important notes.
 *
 * @param string $param1 Description of first parameter
 * @param int $param2 Description of second parameter (optional, default: 100)
 * @return bool Description of return value
 * @throws Exception When something exceptional happens
 *
 * @example
 * $result = myFunction('test', 50);
 * if ($result) {
 *     echo "Success!";
 * }
 */
function myFunction($param1, $param2 = 100) {
    // Function body
}
```

## Testing Functions

Create simple test file `_fun/test_functions.php`:

```php
<?php
session_start();
define('ADVISOR_APP', true);

require_once 'function_auth.php';
require_once 'function_logs.php';
require_once 'function_ui.php';
require_once 'function_validation.php';

// Test authentication
echo "Testing authentication functions...\n";
echo "User logged in: " . (isUserLoggedIn() ? 'Yes' : 'No') . "\n";

// Test validation
echo "\nTesting validation functions...\n";
echo "Valid email (test@example.com): " . (isValidEmail('test@example.com') ? 'Yes' : 'No') . "\n";
echo "Valid email (invalid): " . (isValidEmail('invalid') ? 'Yes' : 'No') . "\n";

// Test UI helpers
echo "\nTesting UI helper...\n";
echo renderCard([
    'icon' => '🎯',
    'title' => 'Test Card',
    'description' => 'This is a test'
]);

echo "\nAll tests complete!\n";
```

Run tests:
```bash
php _fun/test_functions.php
```

## Best Practices

### DO:
✅ Group related functions together
✅ Use descriptive function names (verbs for actions)
✅ Document all parameters and return values
✅ Keep functions focused (single responsibility)
✅ Validate input parameters
✅ Handle errors gracefully
✅ Use type hints where possible (PHP 7+)
✅ Return consistent data types

### DON'T:
❌ Create functions that do too many things
❌ Use global variables inside functions
❌ Forget to document functions
❌ Hardcode values (use constants or parameters)
❌ Ignore error conditions
❌ Mix HTML output with logic
❌ Create circular dependencies between files

## Autoloader (Future Enhancement)

Consider creating an autoloader to automatically load function files:

```php
<?php
// _fun/autoload.php

spl_autoload_register(function($function_name) {
    $function_files = [
        'function_auth.php',
        'function_logs.php',
        'function_ui.php',
        'function_validation.php',
        'function_analytics.php'
    ];

    foreach ($function_files as $file) {
        $path = __DIR__ . '/' . $file;
        if (file_exists($path)) {
            require_once $path;
        }
    }
});
```

Then in main files:
```php
require_once '_fun/autoload.php';
```

---

**Next Steps**: See [DEAD-CODE-REMOVAL-GUIDE.md](DEAD-CODE-REMOVAL-GUIDE.md) for removing unused code.
