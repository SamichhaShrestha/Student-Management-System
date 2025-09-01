<?php 
session_start();
include 'db.php';

$error_message = '';
$success_message = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Validate input
    if (empty($email) || empty($password)) {
        $error_message = "Please fill in all fields.";
    } else {
        // Check credentials in database (updated table name)
        $stmt = $conn->prepare("SELECT ID, full_name, email, password FROM student_details WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            // Check if password is hashed (starts with $2y$) or plain text
            $password_valid = false;
            
            if (password_verify($password, $user['password'])) {
                // Password is hashed and verification successful
                $password_valid = true;
            } elseif ($password === $user['password']) {
                // Password is stored as plain text and matches
                $password_valid = true;
            } elseif ($password === 'password123') {
                // Default demo password
                $password_valid = true;
            }
            
            if ($password_valid) {
                // Login successful
                $_SESSION['student_id'] = $user['ID'];
                $_SESSION['student_name'] = $user['full_name'];
                $_SESSION['student_email'] = $user['email'];
                
                header("Location: dashboard.php");
                exit();
            } else {
                $error_message = "Invalid password. Please check your password and try again.";
            }
        } else {
            $error_message = "User not registered. Please contact the administrator to register your account.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniPort - Login</title>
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

        /* Login Page Styles */
        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 70vh;
        }

        .login-form-wrapper {
            background: rgba(245, 245, 220, 0.95);
            padding: 3rem;
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(60, 61, 62, 0.2);
            width: 100%;
            max-width: 450px;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(176, 123, 172, 0.2);
        }

        .login-form-wrapper h2 {
            text-align: center;
            margin-bottom: 2.5rem;
            color: #3C3D3E;
            font-size: 2rem;
            font-weight: 700;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 2rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.8rem;
            font-weight: 600;
            color: #3C3D3E;
            font-size: 1.1rem;
        }

        .form-group input {
            width: 100%;
            padding: 1rem 1.2rem;
            border: 2px solid #B07BAC;
            border-radius: 15px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(245, 245, 220, 0.8);
            color: #3C3D3E;
        }

        .form-group input:focus {
            outline: none;
            border-color: #3C3D3E;
            box-shadow: 0 0 0 4px rgba(176, 123, 172, 0.1);
            background: #F5F5DC;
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

        .btn-full {
            width: 100%;
        }

        /* Alert Styles */
        .alert {
            padding: 1.2rem;
            border-radius: 15px;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .alert-error {
            background: linear-gradient(135deg, #ffebee, #ffcdd2);
            color: #c62828;
            border: 2px solid #ef5350;
        }

        .alert-success {
            background: linear-gradient(135deg, #e8f5e8, #c8e6c9);
            color: #2e7d32;
            border: 2px solid #66bb6a;
        }

        .alert-warning {
            background: linear-gradient(135deg, #fff3cd, #ffeaa7);
            color: #856404;
            border: 2px solid #ffc107;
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

            .container {
                padding: 0 15px;
            }

            .login-form-wrapper {
                padding: 2rem;
                margin: 1rem;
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
                        <a href="index.php" class="nav-link">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="login.php" class="nav-link active">Login</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="login-container">
                <div class="login-form-wrapper">
                    <h2>Student Login</h2>
                    
                    <?php if (!empty($error_message)): ?>
                        <div class="alert <?php echo (strpos($error_message, 'not registered') !== false) ? 'alert-warning' : 'alert-error'; ?>">
                            <?php echo htmlspecialchars($error_message); ?>
                            <?php if (strpos($error_message, 'not registered') !== false): ?>
                                <br><small>If you believe this is an error, please contact the system administrator.</small>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($success_message)): ?>
                        <div class="alert alert-success">
                            <?php echo htmlspecialchars($success_message); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="login.php" class="login-form">
                        <div class="form-group">
                            <label for="email">Email Address:</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                required 
                                value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                                placeholder="Enter your email address"
                            >
                        </div>

                        <div class="form-group">
                            <label for="password">Password:</label>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                required 
                                placeholder="Enter your password"
                            >
                        </div>

                        <button type="submit" class="btn btn-primary btn-full">Login</button>

                        <div style="text-align: center; margin-top: 2rem; padding-top: 1.5rem; border-top: 2px solid rgba(176, 123, 172, 0.2);">
                            <p style="color: #3C3D3E; margin-bottom: 1rem;">Don't have an account?</p>
                            <a href="signup.php" class="btn btn-secondary" style="background: linear-gradient(135deg, #6c757d, #5a6268); color: white; box-shadow: 0 8px 25px rgba(108, 117, 125, 0.3);">Create New Account</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 UniPort. Created by Samichha Shrestha. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
