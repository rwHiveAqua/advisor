<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_name = $_SESSION['user_name'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Personal Advisor</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #f5f7fa;
            color: #333;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-name {
            font-weight: 500;
        }

        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 8px 20px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .welcome {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .welcome h2 {
            color: #667eea;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #666;
            line-height: 1.6;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        }

        .card-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .card h3 {
            color: #333;
            margin-bottom: 10px;
            font-size: 20px;
        }

        .card p {
            color: #666;
            line-height: 1.5;
            font-size: 14px;
        }

        .section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .section h3 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 22px;
        }

        .mentor-list, .helper-list {
            display: grid;
            gap: 15px;
        }

        .mentor-item, .helper-item {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .mentor-avatar, .helper-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .mentor-info, .helper-info {
            flex: 1;
        }

        .mentor-name, .helper-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 3px;
        }

        .mentor-specialty, .helper-description {
            font-size: 13px;
            color: #666;
        }

        .btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background: #5568d3;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><span>🧭</span> Personal Advisor</h1>
        <div class="user-info">
            <span class="user-name">👋 <?php echo htmlspecialchars($user_name); ?></span>
            <a href="login.php?logout=1" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="welcome">
            <h2>Welcome back, <?php echo htmlspecialchars($user_name); ?>!</h2>
            <p>Your personal advisor dashboard helps you connect with mentors and access daily life helpers to achieve your goals.</p>
        </div>

        <div class="dashboard-grid">
            <div class="card">
                <div class="card-icon">👨‍🏫</div>
                <h3>My Mentors</h3>
                <p>Connect with experienced mentors who can guide you in various aspects of life and career.</p>
            </div>

            <div class="card">
                <div class="card-icon">🛠️</div>
                <h3>Daily Helpers</h3>
                <p>Access tools and resources to help you manage your daily tasks and routines efficiently.</p>
            </div>

            <div class="card">
                <div class="card-icon">📊</div>
                <h3>Progress Tracker</h3>
                <p>Monitor your personal growth and track achievements across different areas of your life.</p>
            </div>

            <div class="card">
                <div class="card-icon">💡</div>
                <h3>Recommendations</h3>
                <p>Get personalized suggestions based on your goals, interests, and current progress.</p>
            </div>
        </div>

        <div class="section">
            <h3>📚 Available Mentors</h3>
            <div class="mentor-list">
                <div class="mentor-item">
                    <div class="mentor-avatar">👨‍💼</div>
                    <div class="mentor-info">
                        <div class="mentor-name">Career Mentor</div>
                        <div class="mentor-specialty">Professional development and career guidance</div>
                    </div>
                    <button class="btn">Connect</button>
                </div>

                <div class="mentor-item">
                    <div class="mentor-avatar">💪</div>
                    <div class="mentor-info">
                        <div class="mentor-name">Health & Wellness Mentor</div>
                        <div class="mentor-specialty">Physical and mental health guidance</div>
                    </div>
                    <button class="btn">Connect</button>
                </div>

                <div class="mentor-item">
                    <div class="mentor-avatar">💰</div>
                    <div class="mentor-info">
                        <div class="mentor-name">Financial Advisor</div>
                        <div class="mentor-specialty">Personal finance and investment planning</div>
                    </div>
                    <button class="btn">Connect</button>
                </div>
            </div>
        </div>

        <div class="section">
            <h3>🔧 Daily Life Helpers</h3>
            <div class="helper-list">
                <div class="helper-item">
                    <div class="helper-avatar">📅</div>
                    <div class="helper-info">
                        <div class="helper-name">Schedule Organizer</div>
                        <div class="helper-description">Manage your calendar and appointments</div>
                    </div>
                    <button class="btn">Use</button>
                </div>

                <div class="helper-item">
                    <div class="helper-avatar">✅</div>
                    <div class="helper-info">
                        <div class="helper-name">Task Manager</div>
                        <div class="helper-description">Track and organize your to-do lists</div>
                    </div>
                    <button class="btn">Use</button>
                </div>

                <div class="helper-item">
                    <div class="helper-avatar">🎯</div>
                    <div class="helper-info">
                        <div class="helper-name">Goal Setter</div>
                        <div class="helper-description">Define and track your personal goals</div>
                    </div>
                    <button class="btn">Use</button>
                </div>

                <div class="helper-item">
                    <div class="helper-avatar">📝</div>
                    <div class="helper-info">
                        <div class="helper-name">Daily Journal</div>
                        <div class="helper-description">Record your thoughts and reflections</div>
                    </div>
                    <button class="btn">Use</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
