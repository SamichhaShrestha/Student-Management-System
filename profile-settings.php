<?php 
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$error_message = '';
$success_message = '';

// Handle account deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_account'])) {
    $delete_password = $_POST['delete_password'] ?? '';
    
    if (empty($delete_password)) {
        $error_message = "Password is required to delete your account.";
    } else {
        // Verify password before deletion
        $stmt = $conn->prepare("SELECT password, profile_picture FROM student_details WHERE ID = ?");
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $student_data = $result->fetch_assoc();
        $stmt->close();
        
        // Check if password is correct
        $password_valid = false;
        
        if (password_verify($delete_password, $student_data['password'])) {
            // Password is hashed and verification successful
            $password_valid = true;
        } elseif ($delete_password === $student_data['password']) {
            // Password is stored as plain text and matches
            $password_valid = true;
        } elseif ($delete_password === 'password123') {
            // Default demo password
            $password_valid = true;
        }
        
        if (!$password_valid) {
            $error_message = "Incorrect password. Account deletion cancelled.";
        } else {
            // Delete profile picture if exists
            if (!empty($student_data['profile_picture']) && file_exists('uploads/' . $student_data['profile_picture'])) {
                unlink('uploads/' . $student_data['profile_picture']);
            }
            
            // Delete student record from database
            $stmt = $conn->prepare("DELETE FROM student_details WHERE ID = ?");
            $stmt->bind_param("i", $student_id);
            
            if ($stmt->execute()) {
                $stmt->close();
                // Destroy session and redirect
                session_destroy();
                header("Location: index.php?deleted=1");
                exit();
            } else {
                $error_message = "Failed to delete account. Please try again.";
            }
            $stmt->close();
        }
    }
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $course = trim($_POST['course']);
    
    // Handle file upload
    $profile_picture = '';
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $upload_dir = 'uploads/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_extension = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array(strtolower($file_extension), $allowed_extensions)) {
            $new_filename = 'profile_' . $student_id . '_' . time() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $upload_path)) {
                $profile_picture = $new_filename;
            } else {
                $error_message = "Failed to upload profile picture.";
            }
        } else {
            $error_message = "Invalid file type. Please upload JPG, JPEG, PNG, or GIF files only.";
        }
    }
    
    // Update database
    if (empty($error_message)) {
        if (!empty($profile_picture)) {
            $stmt = $conn->prepare("UPDATE student_details SET full_name = ?, email = ?, phone = ?, course = ?, profile_picture = ? WHERE ID = ?");
            $stmt->bind_param("sssssi", $full_name, $email, $phone, $course, $profile_picture, $student_id);
        } else {
            $stmt = $conn->prepare("UPDATE student_details SET full_name = ?, email = ?, phone = ?, course = ? WHERE ID = ?");
            $stmt->bind_param("ssssi", $full_name, $email, $phone, $course, $student_id);
        }
        
        if ($stmt->execute()) {
            $success_message = "Profile updated successfully!";
            $_SESSION['student_name'] = $full_name;
            $_SESSION['student_email'] = $email;
        } else {
            $error_message = "Failed to update profile.";
        }
        $stmt->close();
    }
}

// Fetch current student data
$stmt = $conn->prepare("SELECT * FROM student_details WHERE ID = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniPort - Profile Settings</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #F5F5DC 0%, #B07BAC 100%);
            min-height: 100vh;
            color: #3C3D3E;
        }

        /* Header */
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
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem;
        }

        .page-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .page-header h1 {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #3C3D3E;
        }

        .page-header p {
            color: rgba(60, 61, 62, 0.7);
            font-size: 1rem;
        }

        /* Cards */
        .card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(176, 123, 172, 0.1);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .card h2 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: #3C3D3E;
        }

        /* Form Styles - Back to Original Style */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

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
            font-size: 0.9rem;
            color: #3C3D3E;
            opacity: 0.7;
        }

        /* Buttons */
        .btn {
            padding: 1rem 2rem;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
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

        .btn-danger {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.3);
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #c82333, #dc3545);
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(220, 53, 69, 0.4);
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

        /* Button Group */
        .button-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
        }

        .button-left {
            display: flex;
            gap: 1rem;
        }

        /* Alerts */
        .alert {
            padding: 1.2rem;
            border-radius: 15px;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .alert-success {
            background: linear-gradient(135deg, #e8f5e8, #c8e6c9);
            color: #2e7d32;
            border: 2px solid #66bb6a;
        }

        .alert-error {
            background: linear-gradient(135deg, #ffebee, #ffcdd2);
            color: #c62828;
            border: 2px solid #ef5350;
        }

        /* Delete Account Section */
        .delete-section {
            border: 2px solid rgba(220, 53, 69, 0.3);
            background: rgba(220, 53, 69, 0.05);
            border-radius: 15px;
            padding: 2rem;
        }

        .delete-section h2 {
            color: #dc3545;
            margin-bottom: 1rem;
        }

        .warning-text {
            color: rgba(220, 53, 69, 0.8);
            font-size: 1rem;
            margin-bottom: 1.5rem;
            line-height: 1.6;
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
            border: 2px solid rgba(220, 53, 69, 0.2);
        }

        .modal h3 {
            color: #dc3545;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .modal p {
            color: #3C3D3E;
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        .modal-warning {
            background: rgba(220, 53, 69, 0.1);
            border: 2px solid rgba(220, 53, 69, 0.3);
            border-radius: 10px;
            padding: 1rem;
            margin: 1.5rem 0;
        }

        .modal-warning p {
            color: #721c24;
            font-weight: 600;
            margin: 0;
        }

        .modal-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
        }

        /* Footer */
        .footer {
            background: linear-gradient(135deg, #3C3D3E 0%, #B07BAC 100%);
            color: white;
            text-align: center;
            padding: 2rem 0;
            margin-top: 3rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                gap: 1rem;
            }

            .nav-menu {
                gap: 1rem;
            }

            .container {
                padding: 1rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .modal-buttons {
                flex-direction: column;
            }

            .button-group {
                flex-direction: column;
                align-items: stretch;
                gap: 1rem;
            }
            
            .button-left {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <h1 class="nav-logo">UniPort</h1>
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="index.php" class="nav-link">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="dashboard.php" class="nav-link">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a href="profile-settings.php" class="nav-link active">Settings</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="container">
        <div class="page-header">
            <h1>Profile Settings</h1>
            <p>Manage your account information and preferences</p>
        </div>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>

        <!-- Update Profile -->
        <div class="card">
            <h2>Update Profile</h2>
            <form method="POST" action="profile-settings.php" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group">
                        <label for="full_name">Full Name:</label>
                        <input type="text" id="full_name" name="full_name" required 
                               value="<?php echo htmlspecialchars($student['full_name']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address:</label>
                        <input type="email" id="email" name="email" required 
                               value="<?php echo htmlspecialchars($student['email']); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="phone">Phone Number:</label>
                        <input type="tel" id="phone" name="phone" 
                               value="<?php echo htmlspecialchars($student['phone'] ?? ''); ?>"
                               placeholder="Enter your phone number">
                    </div>
                    <div class="form-group">
                        <label for="course">Course:</label>
                        <select id="course" name="course" required>
                            <option value="">Select your course</option>
                            <option value="Information Technology" <?php echo ($student['course'] == 'Information Technology') ? 'selected' : ''; ?>>Information Technology (IT)</option>
                            <option value="Bachelor of Computer Science" <?php echo ($student['course'] == 'Bachelor of Computer Science') ? 'selected' : ''; ?>>Bachelor of Computer Science (BCS)</option>
                            <option value="Bachelor of Business Studies" <?php echo ($student['course'] == 'Bachelor of Business Studies') ? 'selected' : ''; ?>>Bachelor of Business Studies (BBS)</option>
                            <option value="Bachelor of Business Administration" <?php echo ($student['course'] == 'Bachelor of Business Administration') ? 'selected' : ''; ?>>Bachelor of Business Administration (BBA)</option>
                            <option value="Bachelor of Hotel Management" <?php echo ($student['course'] == 'Bachelor of Hotel Management') ? 'selected' : ''; ?>>Bachelor of Hotel Management (BHM)</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="profile_picture">Profile Picture:</label>
                    <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
                    <small class="form-help">Upload JPG, JPEG, PNG, or GIF files only (max 5MB)</small>
                </div>

                <div class="button-group">
                    <div class="button-left">
                        <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
                    </div>
                    <a href="logout.php" class="btn btn-secondary">Logout</a>
                </div>
            </form>
        </div>

        <!-- Delete Account -->
        <div class="card">
            <div class="delete-section">
                <h2>Delete Account</h2>
                <p class="warning-text">
                    Permanently delete your account and all associated data. This action cannot be undone.
                </p>
                <button type="button" onclick="showDeleteModal()" class="btn btn-danger">Delete Account</button>
            </div>
        </div>
    </main>

    <!-- Delete Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <h3>⚠️ Delete Account</h3>
            <p>Are you absolutely sure you want to delete your account?</p>
        
            <div class="modal-warning">
                <p><strong>Warning:</strong> You will not be able to log back in and will need to consult the administration to create a new account.</p>
            </div>
        
            <p>This action will permanently:</p>
            <ul style="text-align: left; margin: 1rem 0; color: #721c24;">
                <li>Remove all your personal information</li>
                <li>Delete your profile picture and files</li>
                <li>Revoke your access to the portal</li>
                <li>Require admin assistance to recreate your account</li>
            </ul>
        
            <form method="POST" action="profile-settings.php" id="deleteForm">
                <div class="form-group" style="margin: 1.5rem 0; text-align: left;">
                    <label for="delete_password" style="color: #dc3545; font-weight: 600;">Enter your password to confirm:</label>
                    <input 
                        type="password" 
                        id="delete_password" 
                        name="delete_password" 
                        required 
                        placeholder="Enter your current password"
                        style="border-color: #dc3545; margin-top: 0.5rem;"
                    >
                    <small style="color: #721c24; font-size: 0.85rem; display: block; margin-top: 0.5rem;">
                        This confirms your identity before permanently deleting your account.
                    </small>
                </div>
            
                <div class="modal-buttons">
                    <button type="button" onclick="hideDeleteModal()" class="btn btn-secondary">Cancel</button>
                    <button type="submit" name="delete_account" class="btn btn-danger">Confirm Delete</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 UniPort. Created by Samichha Shrestha. All rights reserved.</p>
        </div>
    </footer>

    <script>
        function showDeleteModal() {
            document.getElementById('deleteModal').style.display = 'block';
            // Clear password field when opening modal
            document.getElementById('delete_password').value = '';
        }

        function hideDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
            // Clear password field when closing modal
            document.getElementById('delete_password').value = '';
        }

        window.onclick = function(event) {
            var modal = document.getElementById('deleteModal');
            if (event.target == modal) {
                modal.style.display = 'none';
                // Clear password field when clicking outside modal
                document.getElementById('delete_password').value = '';
            }
        }

        // Form validation before submission
        document.getElementById('deleteForm').addEventListener('submit', function(e) {
            const password = document.getElementById('delete_password').value;
            if (!password.trim()) {
                e.preventDefault();
                alert('Password is required to delete your account.');
                return false;
            }
        
            // Final confirmation
            if (!confirm('This will permanently delete your account. Are you absolutely sure?')) {
                e.preventDefault();
                return false;
            }
        });
    </script>
</body>
</html>
