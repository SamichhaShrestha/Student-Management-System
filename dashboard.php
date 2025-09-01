<?php 
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch current student data
$stmt = $conn->prepare("SELECT * FROM student_details WHERE ID = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

// Function to get course subjects
function getCourseSubjects($course) {
    $subjects = [
        'Information Technology' => ['Programming Fundamentals', 'Database Management', 'Web Development', 'Network Security', 'Software Engineering'],
        'Bachelor of Computer Science' => ['Data Structures', 'Algorithms', 'Computer Graphics', 'Artificial Intelligence', 'Machine Learning'],
        'Bachelor of Business Studies' => ['Business Mathematics', 'Accounting', 'Economics', 'Business Communication', 'Marketing'],
        'Bachelor of Business Administration' => ['Management Principles', 'Financial Management', 'Human Resource Management', 'Operations Management', 'Strategic Management'],
        'Bachelor of Hotel Management' => ['Food & Beverage Service', 'Front Office Operations', 'Housekeeping Management', 'Hotel Accounting', 'Tourism Management']
    ];
    
    return isset($subjects[$course]) ? $subjects[$course] : [];
}

// Get notices with upcoming dates
$notices = [
    ['title' => 'Mid-term Examination Schedule', 'date' => '2025-07-15', 'message' => 'Mid-term examinations will be conducted from July 20-25, 2025. Please check your individual timetables.'],
    ['title' => 'Library Hours Extended', 'date' => '2025-07-10', 'message' => 'Library will remain open until 10 PM during examination period starting July 15th.'],
    ['title' => 'Fee Payment Reminder', 'date' => '2025-07-05', 'message' => 'Semester fees must be paid by July 31, 2025. Late payment will incur additional charges.']
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniPort - Dashboard</title>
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
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .welcome {
            text-align: center;
            margin-bottom: 3rem;
        }

        .welcome h1 {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #3C3D3E;
        }

        .welcome p {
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

        /* Profile Section */
        .profile-header {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 2rem;
            position: relative;
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #B07BAC;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            font-weight: 600;
            flex-shrink: 0;
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }

        .profile-info h3 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
            color: #3C3D3E;
        }

        .profile-info p {
            color: rgba(60, 61, 62, 0.6);
            font-size: 0.9rem;
        }

        .profile-settings {
            position: absolute;
            top: 0;
            right: 0;
        }

        .settings-btn {
            background: rgba(176, 123, 172, 0.1);
            border: 2px solid rgba(176, 123, 172, 0.3);
            color: #B07BAC;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .settings-btn:hover {
            background: #B07BAC;
            color: white;
            transform: translateY(-2px);
        }

        /* Profile Details Grid */
        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .detail-label {
            font-size: 0.8rem;
            font-weight: 500;
            color: rgba(60, 61, 62, 0.6);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .detail-value {
            font-size: 1rem;
            color: #3C3D3E;
            font-weight: 500;
        }

        /* Subjects Grid */
        .subjects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .subject-item {
            background: rgba(176, 123, 172, 0.1);
            padding: 1rem;
            border-radius: 8px;
            border: 1px solid rgba(176, 123, 172, 0.2);
            text-align: center;
            font-weight: 500;
            color: #3C3D3E;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .subject-item:hover {
            background: linear-gradient(135deg, #B07BAC, #3C3D3E);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(176, 123, 172, 0.4);
            border-color: transparent;
        }

        /* Notices */
        .notice-item {
            background: rgba(245, 245, 220, 0.5);
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border-left: 4px solid #B07BAC;
        }

        .notice-title {
            font-weight: 600;
            color: #3C3D3E;
            margin-bottom: 0.5rem;
        }

        .notice-date {
            font-size: 0.9rem;
            color: rgba(60, 61, 62, 0.6);
            margin-bottom: 0.5rem;
        }

        .notice-message {
            color: #3C3D3E;
            line-height: 1.5;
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

            .profile-header {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }

            .profile-settings {
                position: static;
                margin-top: 1rem;
            }

            .details-grid {
                grid-template-columns: 1fr;
            }

            .subjects-grid {
                grid-template-columns: 1fr;
            }
        }

        .btn-logout {
            background: linear-gradient(135deg, #6c757d, #5a6268);
            color: white;
            box-shadow: 0 8px 25px rgba(108, 117, 125, 0.3);
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 50px;
            text-decoration: none;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-logout:hover {
            background: linear-gradient(135deg, #5a6268, #6c757d);
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(108, 117, 125, 0.4);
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
                        <a href="dashboard.php" class="nav-link active">Dashboard</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="container">
        <div class="welcome">
            <h1>Welcome back, <?php echo htmlspecialchars($student['full_name']); ?></h1>
            <p>Your academic dashboard and information center</p>
        </div>

        <!-- Profile Overview -->
        <div class="card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <?php 
                    if (!empty($student['profile_picture']) && 
                        $student['profile_picture'] !== 'default-avatar.png' && 
                        file_exists('uploads/' . $student['profile_picture'])) {
                        echo '<img src="uploads/' . $student['profile_picture'] . '" alt="Profile Picture">';
                    } else {
                        // Show initials as default avatar
                        $initials = '';
                        $name_parts = explode(' ', $student['full_name']);
                        foreach ($name_parts as $part) {
                            if (!empty($part)) {
                                $initials .= strtoupper($part[0]);
                            }
                        }
                        echo htmlspecialchars(substr($initials, 0, 2));
                    }
                    ?>
                </div>
                <div class="profile-info">
                    <h3><?php echo htmlspecialchars($student['full_name']); ?></h3>
                    <p>Student ID: <?php echo htmlspecialchars($student['ID']); ?></p>
                </div>
                <div class="profile-settings">
                    <a href="profile-settings.php" class="settings-btn">Account Settings</a>
                </div>
            </div>

            <div class="details-grid">
                <div class="detail-item">
                    <span class="detail-label">Email</span>
                    <span class="detail-value"><?php echo htmlspecialchars($student['email']); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Phone</span>
                    <span class="detail-value"><?php echo htmlspecialchars($student['phone'] ?? 'Not provided'); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Course</span>
                    <span class="detail-value"><?php echo htmlspecialchars($student['course'] ?? 'Not specified'); ?></span>
                </div>
            </div>
        </div>

        <!-- Course Subjects -->
        <div class="card">
            <h2>Course Subjects</h2>
            <div class="subjects-grid">
                <?php 
                $subjects = getCourseSubjects($student['course']);
                if (!empty($subjects)) {
                    foreach ($subjects as $subject) {
                        echo '<div class="subject-item">' . htmlspecialchars($subject) . '</div>';
                    }
                } else {
                    echo '<p>No subjects available for your course.</p>';
                }
                ?>
            </div>
        </div>

        <!-- Notices & Announcements -->
        <div class="card">
            <h2>🔔 Notices & Announcements</h2>
            <?php foreach ($notices as $notice): ?>
            <div class="notice-item">
                <div class="notice-title"><?php echo htmlspecialchars($notice['title']); ?></div>
                <div class="notice-date"><?php echo date('F j, Y', strtotime($notice['date'])); ?></div>
                <div class="notice-message"><?php echo htmlspecialchars($notice['message']); ?></div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Logout Section -->
        <div style="display: flex; justify-content: flex-end; margin: 2rem 0;">
            <a href="logout.php" class="btn btn-logout">Logout</a>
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
