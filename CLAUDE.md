# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

"Advisor" is a personal mentorship and daily life helper application built with PHP. The project aims to provide users with personalized guidance, progress tracking, and smart recommendations for various aspects of daily life.

## Project Structure

```
advisor/
├── index.php                  # Main application entry point (protected, requires login)
├── login.php                  # Google OAuth login page with modern UI
├── _css/                      # CSS files directory
│   └── style.css              # Main stylesheet with golden ratio design system
├── _inc/                      # Include files directory
│   └── include_log.php        # Included to all files to ensure activities by the end user are logged
├── _fun/                      # Functions directory that are included by the files
│   ├── function_analytics.php # Analytics functions
│   └── function_logs.php      # Logging functions
├── _logs/                     # Stores all the logs of the user activities
└── .claude/                   # Claude Code configuration and skills
    └── skills/
        ├── steve-blank-adviser/    # Steve Blank Customer Development methodology
        ├── lean-startup/           # Eric Ries Lean Startup methodology
        ├── startup-data-scientist/ # Startup analytics and metrics
        ├── code-cleanup-agent/     # Code organization and cleanup automation
        └── premium-layout-designer.md # Premium paper-style design system

## Key Features

### Authentication
- [login.php](login.php) provides Google OAuth 2.0 authentication
- Session-based user management
- Redirects to index.php after successful login
- Logout functionality via query parameter

### UI/UX
- Modern, gradient-based design with purple theme
- Responsive layout optimized for all devices
- Clean, professional interface following Apple-style design patterns

## Development Setup

### Requirements
- PHP 7.4 or higher
- Web server (Apache/Nginx) with PHP support
- Google OAuth credentials for authentication

### Google OAuth Configuration
1. Obtain Google Client ID from Google Cloud Console
2. Update `$google_client_id` in [login.php:11](login.php#L11)
3. Update `$google_redirect_uri` in [login.php:12](login.php#L12) with your domain

### Local Development
- Default redirect URI is set to `http://localhost/advisor/login.php`
- Sessions must be enabled in php.ini
- Document root should point to project directory

## Technology Stack

- **Backend:** PHP (session-based authentication)
- **Frontend:** Vanilla HTML/CSS with embedded styles
- **Authentication:** Google OAuth 2.0
- **Database:** Not yet configured
- **Dependencies:** None (no Composer setup yet)

## Current Status

**In Development** - Core authentication flow implemented, main application features pending.

### Completed
- Google OAuth login page with modern UI
- Session management and authentication flow
- Basic project structure with organized directories

### TODO
- Complete Google OAuth token exchange implementation
- Build main application interface (index.php)
- Implement analytics and logging functionality
- Add database layer for user data persistence
- Set up Composer for dependency management
- Implement core advisor/mentorship features
- Add progress tracking functionality
- Build recommendation engine

## Claude Code Skills

The project includes specialized skills for development assistance:

### Code Organization
- **code-cleanup-agent**: Automated code cleanup and organization
  - Extracts inline CSS to external files
  - Organizes PHP functions into `_fun/` directory
  - Removes unused code safely
  - Ensures code standards compliance
  - Usage: "Run full code cleanup" or "Extract CSS to external files"

### Startup Methodology
- **steve-blank-adviser**: Customer Development methodology guidance
- **lean-startup**: Eric Ries Lean Startup principles
- **startup-data-scientist**: Startup analytics and metrics analysis

### Design System
- **premium-layout-designer**: Golden ratio paper-style design system

## Code Organization Standards

### CSS Structure
- **Global styles**: `_css/style.css` - Foundation, variables, reusable components
- **Page-specific**: `_css/[page].css` - Page-unique styles (e.g., login.css, dashboard.css)
- **No inline styles**: Extract all `<style>` blocks to external files

### PHP Function Organization
Functions are organized by purpose in the `_fun/` directory:
- `function_auth.php` - Authentication and session management
- `function_logs.php` - Logging and activity tracking
- `function_analytics.php` - Analytics and metrics
- `function_ui.php` - UI helpers and HTML generation
- `function_validation.php` - Input validation and sanitization

### Code Quality
- Use the **code-cleanup-agent** skill to maintain code organization
- Extract inline CSS to external files
- Move standalone functions to appropriate `_fun/` files
- Document all functions with PHPDoc comments
- Follow separation of concerns (HTML, CSS, PHP logic in separate files)

## Development Notes

- No build tools, test frameworks, or linters configured yet
- No Composer dependencies currently used
- Sessions are used for authentication state management
- OAuth implementation includes placeholder simulation for development
- Use code-cleanup-agent skill for maintaining code organization
