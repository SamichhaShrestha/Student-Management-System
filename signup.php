<?php 
session_start();
include 'db.php';

$error_message = '';
$success_message = '';

// Handle signup form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = trim($_POST['phone']);
    $course = $_POST['course'];
    
    // Validate input
    if (empty($full_name) || empty($email) || empty($password) || empty($confirm_password) || empty($phone) || empty($course)) {
        $error_message = "Please fill in all required fields.";
    } elseif ($password !== $confirm_password) {
        $error_message = "Passwords do not match. Please try again.";
    } elseif (strlen($password) < 6) {
        $error_message = "Password must be at least 6 characters long.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Please enter a valid email address.";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT ID FROM student_details WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error_message = "An account with this email already exists. Please use a different email or login.";
        } else {
            // Handle profile picture upload (optional)
            $profile_picture = 'default-avatar.png';
            if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
                $upload_dir = 'uploads/';
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $file_extension = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
                
                if (in_array(strtolower($file_extension), $allowed_extensions)) {
                    $new_filename = 'profile_' . time() . '_' . rand(1000, 9999) . '.' . $file_extension;
                    $upload_path = $upload_dir . $new_filename;
                    
                    if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $upload_path)) {
                        $profile_picture = $new_filename;
                    }
                }
            }
            
            // Hash password for security
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert new user into database
            $stmt = $conn->prepare("INSERT INTO student_details (full_name, email, password, phone, course, profile_picture) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $full_name, $email, $hashed_password, $phone, $course, $profile_picture);
            
            if ($stmt->execute()) {
                $success_message = "Account created successfully! You can now login with your credentials.";
                // Clear form data
                $full_name = $email = $phone = $course = '';
            } else {
                $error_message = "Failed to create account. Please try again.";
            }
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
    <title>UniPort - Sign Up</title>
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
            padding: 2rem 0;
        }

        /* Signup Page Styles */
        .signup-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 80vh;
        }

        .signup-form-wrapper {
            background: rgba(245, 245, 220, 0.95);
            padding: 3rem;
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(60, 61, 62, 0.2);
            width: 100%;
            max-width: 600px;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(176, 123, 172, 0.2);
        }

        .signup-form-wrapper h2 {
            text-align: center;
            margin-bottom: 2.5rem;
            color: #3C3D3E;
            font-size: 2rem;
            font-weight: 700;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.8rem;
            font-weight: 600;
            color: #3C3D3E;
            font-size: 1rem;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 1rem 1.2rem;
            border: 2px solid #B07BAC;
            border-radius: 15px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(245, 245, 220, 0.8);
            color: #3C3D3E;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #3C3D3E;
            box-shadow: 0 0 0 4px rgba(176, 123, 172, 0.1);
            background: #F5F5DC;
        }

        .form-help {
            display: block;
            margin-top: 0.5rem;
            margin-bottom: 0.5rem; /* Add bottom margin to match spacing */
            font-size: 0.9rem;
            color: #3C3D3E;
            opacity: 0.7;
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

        .btn-secondary {
            background: linear-gradient(135deg, #6c757d, #5a6268);
            color: white;
            box-shadow: 0 8px 25px rgba(108, 117, 125, 0.3);
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #5a6268, #6c757d);
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(108, 117, 125, 0.4);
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

            .signup-form-wrapper {
                padding: 2rem;
                margin: 1rem;
            }

            .form-row {
                grid-template-columns: 1fr;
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
                        <a href="login.php" class="nav-link">Login</a>
                    </li>
                    <li class="nav-item">
                        <a href="signup.php" class="nav-link active">Sign Up</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="signup-container">
                <div class="signup-form-wrapper">
                    <h2>Create Your Account</h2>
                    
                    <?php if (!empty($error_message)): ?>
                        <div class="alert alert-error">
                            <?php echo htmlspecialchars($error_message); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($success_message)): ?>
    <div class="alert alert-success">
        <?php echo htmlspecialchars($success_message); ?>
        <div style="text-align: center; margin-top: 1.5rem;">
            <a href="login.php" class="btn btn-primary">Go to Login</a>
        </div>
    </div>
<?php endif; ?>

                    <?php if (empty($success_message)): ?>
                    <form method="POST" action="signup.php" class="signup-form" enctype="multipart/form-data">
    <div class="form-group">
        <label for="full_name">Full Name: <span style="color: #dc3545;">*</span></label>
        <input 
            type="text" 
            id="full_name" 
            name="full_name" 
            required 
            value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>"
            placeholder="Enter your full name"
        >
    </div>

    <div class="form-group">
        <label for="email">Email Address: <span style="color: #dc3545;">*</span></label>
        <input 
            type="email" 
            id="email" 
            name="email" 
            required 
            value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
            placeholder="Enter your email"
        >
    </div>

    <div class="form-group">
        <label for="phone">Phone Number: <span style="color: #dc3545;">*</span></label>
        <input 
            type="tel" 
            id="phone" 
            name="phone" 
            required 
            value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
            placeholder="Enter your phone number"
        >
    </div>

    <div class="form-group">
        <label for="password">Password: <span style="color: #dc3545;">*</span></label>
        <input 
            type="password" 
            id="password" 
            name="password" 
            required 
            placeholder="Enter your password"
            minlength="6"
        >
        <small class="form-help">Minimum 6 characters</small>
    </div>

    <div class="form-group">
        <label for="confirm_password">Confirm Password: <span style="color: #dc3545;">*</span></label>
        <input 
            type="password" 
            id="confirm_password" 
            name="confirm_password" 
            required 
            placeholder="Confirm your password"
            minlength="6"
        >
    </div>

    <div class="form-group">
        <label for="course">Course: <span style="color: #dc3545;">*</span></label>
        <select id="course" name="course" required>
            <option value="">Select your course</option>
            <option value="Information Technology" <?php echo (isset($_POST['course']) && $_POST['course'] == 'Information Technology') ? 'selected' : ''; ?>>Information Technology (IT)</option>
            <option value="Bachelor of Computer Science" <?php echo (isset($_POST['course']) && $_POST['course'] == 'Bachelor of Computer Science') ? 'selected' : ''; ?>>Bachelor of Computer Science (BCS)</option>
            <option value="Bachelor of Business Studies" <?php echo (isset($_POST['course']) && $_POST['course'] == 'Bachelor of Business Studies') ? 'selected' : ''; ?>>Bachelor of Business Studies (BBS)</option>
            <option value="Bachelor of Business Administration" <?php echo (isset($_POST['course']) && $_POST['course'] == 'Bachelor of Business Administration') ? 'selected' : ''; ?>>Bachelor of Business Administration (BBA)</option>
            <option value="Bachelor of Hotel Management" <?php echo (isset($_POST['course']) && $_POST['course'] == 'Bachelor of Hotel Management') ? 'selected' : ''; ?>>Bachelor of Hotel Management (BHM)</option>
        </select>
    </div>

    <div class="form-group">
        <label for="profile_picture">Profile Picture: <span style="color: #6c757d;">(Optional)</span></label>
        <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
        <small class="form-help">Upload JPG, JPEG, PNG, or GIF files only. You can add this later from your dashboard.</small>
    </div>

    <button type="submit" class="btn btn-primary btn-full">Create Account</button>

    <div style="text-align: center; margin-top: 2rem; padding-top: 1.5rem; border-top: 2px solid rgba(176, 123, 172, 0.2);">
        <p style="color: #3C3D3E; margin-bottom: 1rem;">Already have an account?</p>
        <a href="login.php" class="btn btn-secondary">Login Here</a>
    </div>
</form>
                    <?php endif; ?>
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

    <script>
        // Password confirmation validation
        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            
            if (password !== confirmPassword) {
                this.setCustomValidity('Passwords do not match');
            } else {
                this.setCustomValidity('');
            }
        });

        document.getElementById('password').addEventListener('input', function() {
            const confirmPassword = document.getElementById('confirm_password').value;
            const confirmPasswordField = document.getElementById('confirm_password');
            
            if (this.value !== confirmPassword && confirmPassword !== '') {
                confirmPasswordField.setCustomValidity('Passwords do not match');
            } else {
                confirmPasswordField.setCustomValidity('');
            }
        });
    </script>
</body>
</html>
