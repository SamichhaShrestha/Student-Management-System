<?php 
session_start();
include 'db.php'; 

// Check if account was deleted
$account_deleted = isset($_GET['deleted']) && $_GET['deleted'] == '1';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniPort - Home</title>
    <style>
        /* Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #3C3D3E;
            background: linear-gradient(135deg, #F5F5DC 0%, #B07BAC 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header and Navigation */
        .navbar {
            background: linear-gradient(135deg, #3C3D3E 0%, #B07BAC 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 4px 20px rgba(60, 61, 62, 0.3);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-logo {
            font-size: 1.8rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-link {
            color: white;
            text-decoration: none;
            padding: 0.7rem 1.2rem;
            border-radius: 25px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: rgba(245, 245, 220, 0.2);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 3rem 0;
        }

        /* Home Page Styles */
        .hero-section {
            text-align: center;
            padding: 4rem 0;
            background: rgba(245, 245, 220, 0.9);
            border-radius: 20px;
            backdrop-filter: blur(10px);
            margin: 2rem 0;
            box-shadow: 0 8px 32px rgba(60, 61, 62, 0.1);
            border: 2px solid rgba(176, 123, 172, 0.2);
        }

        .hero-section h1 {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            color: #3C3D3E;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
            background: linear-gradient(135deg, #3C3D3E, #B07BAC);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-description {
            font-size: 1.2rem;
            color: #3C3D3E;
            max-width: 700px;
            margin: 0 auto 3rem;
            opacity: 0.9;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin: 4rem 0;
        }

        .feature-card {
            background: rgba(245, 245, 220, 0.95);
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(60, 61, 62, 0.1);
            text-align: center;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(60, 61, 62, 0.15);
            background: rgba(176, 123, 172, 0.1);
            border-color: rgba(176, 123, 172, 0.3);
        }

        .feature-card h3 {
            color: #3C3D3E;
            margin-bottom: 1rem;
            font-size: 1.4rem;
        }

        .feature-card:hover h3 {
            color: #B07BAC;
            transition: color 0.3s ease;
        }

        .feature-card:hover p {
            color: #3C3D3E;
            opacity: 1;
            transition: all 0.3s ease;
        }

        .feature-card p {
            color: #3C3D3E;
            opacity: 0.8;
        }

        .cta-section {
            margin-top: 3rem;
        }

        /* Button Styles */
        .btn {
            display: inline-block;
            padding: 1rem 2rem;
            border: none;
            border-radius: 50px;
            text-decoration: none;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #B07BAC, #3C3D3E);
            color: white;
            box-shadow: 0 8px 25px rgba(176, 123, 172, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #3C3D3E, #B07BAC);
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(176, 123, 172, 0.4);
        }

        /* Alert Styles */
        .alert {
            padding: 1.2rem;
            border-radius: 15px;
            margin-bottom: 1.5rem;
            font-weight: 500;
            text-align: center;
        }

        .alert-success {
            background: linear-gradient(135deg, #e8f5e8, #c8e6c9);
            color: #2e7d32;
            border: 2px solid #66bb6a;
        }

        /* Footer */
        .footer {
            background: linear-gradient(135deg, #3C3D3E 0%, #B07BAC 100%);
            color: white;
            text-align: center;
            padding: 2rem 0;
            margin-top: auto;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                gap: 1rem;
            }

            .nav-menu {
                gap: 1rem;
            }

            .hero-section h1 {
                font-size: 2.2rem;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 0 15px;
            }
        }

        @media (max-width: 480px) {
            .hero-section h1 {
                font-size: 1.8rem;
            }

            .hero-section {
                padding: 2rem 1rem;
            }
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(8px);
            z-index: 1000;
        }

        .modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #F5F5DC;
            padding: 2.5rem;
            border-radius: 20px;
            max-width: 500px;
            width: 90%;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: 2px solid rgba(176, 123, 172, 0.2);
        }

        .modal h3 {
            color: #3C3D3E;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .modal p {
            color: #3C3D3E;
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        .modal-info {
            background: rgba(176, 123, 172, 0.1);
            border: 2px solid rgba(176, 123, 172, 0.3);
            border-radius: 10px;
            padding: 1rem;
            margin: 1.5rem 0;
        }

        .modal-info p {
            color: #3C3D3E;
            font-weight: 600;
            margin: 0 0 0.5rem 0;
        }

        .modal-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
        }

        @media (max-width: 768px) {
            .modal-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Header with Navigation -->
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <h1 class="nav-logo">UniPort</h1>
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="index.php" class="nav-link active">Home</a>
                    </li>
                    <?php if (!isset($_SESSION['student_id'])): ?>
                        <!-- Show when user is NOT logged in -->
                        <li class="nav-item">
                            <a href="login.php" class="nav-link">Login</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link" onclick="showLoginPrompt(); return false;">Dashboard</a>
                        </li>
                    <?php else: ?>
                        <!-- Show when user IS logged in -->
                        <li class="nav-item">
                            <a href="dashboard.php" class="nav-link">Dashboard</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <?php if ($account_deleted): ?>
                <div class="alert alert-success">
                    Your account has been successfully deleted. Thank you for using UniPort.
                </div>
            <?php endif; ?>

            <div class="hero-section">
                <h1>Welcome to UniPort</h1>
                <p class="hero-description">
                    Your comprehensive platform for managing student information, 
                    accessing course details, and updating your profile. 
                    Stay connected with your academic journey through our secure and user-friendly portal.
                </p>
                
                <div class="features">
                    <div class="feature-card">
                        <h3>Secure Login</h3>
                        <p>Access your personal dashboard with secure authentication and data protection</p>
                    </div>
                    <div class="feature-card">
                        <h3>Profile Management</h3>
                        <p>Update your personal information and profile picture with ease</p>
                    </div>
                    <div class="feature-card">
                        <h3>Course Information</h3>
                        <p>View and manage your enrolled courses and academic progress</p>
                    </div>
                </div>

                <?php if (!isset($_SESSION['student_id'])): ?>
                <div class="cta-section">
                    <a href="login.php" class="btn btn-primary">Login to Your Account</a>
                </div>
                <?php else: ?>
                <div class="cta-section">
                    <a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 UniPort. Created by Samichha Shrestha. All rights reserved.</p>
        </div>
    </footer>

    <!-- Login Prompt Modal -->
    <div id="loginPromptModal" class="modal">
        <div class="modal-content">
            <h3>🔐 Login Required</h3>
            <p>Please login to access the dashboard and manage your profile.</p>
            
            <div class="modal-info">
                <p>You need to be logged in to access your personal dashboard.</p>
            </div>
            
            <div class="modal-buttons">
                <button type="button" onclick="hideLoginPrompt()" class="btn btn-secondary">Cancel</button>
                <a href="login.php" class="btn btn-primary">Login Now</a>
            </div>
        </div>
    </div>

    <script>
        function showLoginPrompt() {
            document.getElementById('loginPromptModal').style.display = 'block';
        }

        function hideLoginPrompt() {
            document.getElementById('loginPromptModal').style.display = 'none';
        }

        window.onclick = function(event) {
            var modal = document.getElementById('loginPromptModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>
