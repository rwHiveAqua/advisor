<?php
session_start();

// Check if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

// Google OAuth configuration - Add your credentials
$google_client_id = ''; // Add your Google Client ID
$google_redirect_uri = 'http://localhost/advisor/login.php'; // Update with your domain

// Handle Google OAuth callback
if (isset($_GET['code'])) {
    // TODO: Exchange code for access token and get user info
    // For now, simulate successful login
    $_SESSION['user_id'] = 1;
    $_SESSION['user_name'] = 'Demo User';
    $_SESSION['user_email'] = 'demo@example.com';
    header('Location: index.php');
    exit();
}

// Logout handler
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Advisor</title>
    <link rel="stylesheet" href="_inc/style.css">
    <style>
        /* Page-specific styles */
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 110px 42px;
            position: relative;
            z-index: 1;
        }

        .login-card {
            background: #FEFBF3;
            border-radius: 4px;
            padding: 68px;
            max-width: 618px;
            margin: 0 auto;
            box-shadow:
                0 2px 4px rgba(0,0,0,0.08),
                0 8px 16px rgba(0,0,0,0.06);
            transform: rotate(-0.3deg);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
        }

        .login-card:hover {
            transform: rotate(0deg);
            box-shadow:
                0 4px 8px rgba(0,0,0,0.1),
                0 12px 24px rgba(0,0,0,0.08);
        }

        /* Subtle paper fold effect at top */
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 30px;
            background: linear-gradient(to bottom, rgba(0,0,0,0.02), transparent);
            border-radius: 4px 4px 0 0;
        }

        .brand-header {
            text-align: center;
            margin-bottom: 68px;
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 42px;
        }

        .brand-logo-icon {
            width: 68px;
            height: 68px;
            background: #3D5A80;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            transform: rotate(-2deg);
            box-shadow: 0 4px 12px rgba(61, 90, 128, 0.2);
        }

        .brand-logo-text {
            font-size: 42px;
            font-weight: 300;
            color: #2B2D42;
            letter-spacing: -0.02em;
        }

        .sticker-badge {
            display: inline-block;
            padding: 8px 20px;
            background: #FF6B6B;
            color: white;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            box-shadow:
                0 2px 8px rgba(255,107,107,0.3),
                inset 0 1px 0 rgba(255,255,255,0.2);
            transform: rotate(-2deg);
            margin-bottom: 26px;
        }

        .login-title {
            font-size: 42px;
            font-weight: 300;
            color: #2B2D42;
            margin-bottom: 16px;
            letter-spacing: -0.01em;
            position: relative;
            display: inline-block;
        }

        /* Highlighter mark behind title */
        .login-title::before {
            content: '';
            position: absolute;
            left: -8px;
            right: -8px;
            top: 50%;
            height: 45%;
            background: #FFEB3B;
            opacity: 0.3;
            z-index: -1;
            transform: rotate(-1deg);
            border-radius: 2px;
        }

        .login-subtitle {
            font-size: 16px;
            line-height: 1.618;
            color: rgba(43, 45, 66, 0.75);
            font-weight: 300;
            margin-bottom: 68px;
        }

        .google-btn {
            background: white;
            border: 2px solid #2E5EAA;
            border-radius: 50px;
            padding: 18px 42px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            width: 100%;
            text-decoration: none;
            color: #2E5EAA;
            transform: rotate(-0.5deg);
            box-shadow: 0 4px 12px rgba(46, 94, 170, 0.15);
            margin-bottom: 42px;
        }

        .google-btn:hover {
            background: #2E5EAA;
            color: white;
            transform: rotate(0deg) translateY(-2px);
            box-shadow: 0 8px 20px rgba(46, 94, 170, 0.25);
        }

        .google-btn:hover .google-icon path {
            fill: white;
        }

        .google-icon {
            width: 20px;
            height: 20px;
        }

        .features-section {
            margin-top: 68px;
            padding-top: 42px;
            border-top: 1px solid rgba(43, 45, 66, 0.1);
        }

        .features-title {
            font-size: 14px;
            font-weight: 600;
            color: rgba(43, 45, 66, 0.6);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 26px;
            text-align: center;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 26px;
        }

        .feature-card {
            background: #D4E4FF;
            padding: 20px;
            border-radius: 2px;
            transform: rotate(-1deg);
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }

        .feature-card:nth-child(2) {
            transform: rotate(0.5deg);
            background: #DFFFDF;
        }

        .feature-card:nth-child(3) {
            transform: rotate(0.8deg);
            background: #FFE4CC;
        }

        .feature-card:nth-child(4) {
            transform: rotate(-0.7deg);
            background: #FFD0E0;
        }

        .feature-card:hover {
            transform: rotate(0deg) translateY(-4px);
            box-shadow:
                0 8px 16px rgba(0,0,0,0.12),
                0 12px 24px rgba(0,0,0,0.08);
        }

        .feature-icon {
            font-size: 24px;
            margin-bottom: 12px;
        }

        .feature-text {
            font-size: 14px;
            line-height: 1.5;
            color: rgba(43, 45, 66, 0.85);
            font-weight: 500;
        }

        .footer-note {
            text-align: center;
            margin-top: 42px;
            color: rgba(43, 45, 66, 0.5);
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .security-icon {
            width: 14px;
            height: 14px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 68px 26px;
            }

            .login-card {
                padding: 42px 26px;
            }

            .login-title {
                font-size: 32px;
            }

            .brand-logo-text {
                font-size: 32px;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-card">
            <div class="brand-header">
                <div class="brand-logo">
                    <div class="brand-logo-icon">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2L2 7L12 12L22 7L12 2Z" fill="white" opacity="0.9"/>
                            <path d="M2 17L12 22L22 17" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" opacity="0.9"/>
                            <path d="M2 12L12 17L22 12" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" opacity="0.9"/>
                        </svg>
                    </div>
                    <span class="brand-logo-text">Advisor</span>
                </div>

                <div class="sticker-badge">Professional Platform</div>

                <h1 class="login-title">Welcome Back</h1>
                <p class="login-subtitle">
                    Your personal mentorship journey continues here. Sign in to access your progress, insights, and personalized guidance.
                </p>
            </div>

            <?php if ($google_client_id): ?>
                <a href="https://accounts.google.com/o/oauth2/v2/auth?client_id=<?php echo htmlspecialchars($google_client_id); ?>&redirect_uri=<?php echo urlencode($google_redirect_uri); ?>&response_type=code&scope=email profile&access_type=offline" class="google-btn">
                    <svg class="google-icon" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    Sign in with Google
                </a>
            <?php else: ?>
                <button class="google-btn" onclick="alert('Please configure Google OAuth credentials in login.php')">
                    <svg class="google-icon" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    Sign in with Google
                </button>
            <?php endif; ?>

            <div class="features-section">
                <h3 class="features-title">What's Included</h3>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" stroke="#2B2D42" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="9" cy="7" r="4" stroke="#2B2D42" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87" stroke="#2B2D42" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" stroke="#2B2D42" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="feature-text">Personal mentorship & guidance</div>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 3v18h18" stroke="#2B2D42" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M18.7 8l-5.1 5.2-2.8-2.7L7 14.3" stroke="#2B2D42" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="feature-text">Progress tracking & analytics</div>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="12" r="10" stroke="#2B2D42" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M12 6v6l4 2" stroke="#2B2D42" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="feature-text">Daily life organization tools</div>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" stroke="#2B2D42" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M13 8h.01M9 8h.01M13 12h.01M9 12h.01" stroke="#2B2D42" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="feature-text">Smart recommendations</div>
                    </div>
                </div>
            </div>

            <div class="footer-note">
                <svg class="security-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Secured with enterprise-grade encryption</span>
            </div>
        </div>
    </div>
</body>
</html>
