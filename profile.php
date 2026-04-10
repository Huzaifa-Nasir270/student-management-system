<?php
session_start();
include("db.php");

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$error_msg = '';
$success_msg = '';

// Handle password change
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validate current password
    $user_check = mysqli_query($conn, "SELECT * FROM users WHERE username='" . $_SESSION['user'] . "' AND password='$current_password'");
    
    if (mysqli_num_rows($user_check) == 0) {
        $error_msg = "Current password is incorrect!";
    } elseif ($new_password != $confirm_password) {
        $error_msg = "New passwords do not match!";
    } elseif (strlen($new_password) < 6) {
        $error_msg = "New password must be at least 6 characters!";
    } else {
        mysqli_query($conn, "UPDATE users SET password='$new_password' WHERE username='" . $_SESSION['user'] . "'");
        $success_msg = "Password changed successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --success-color: #1cc88a;
            --danger-color: #e74c3c;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: linear-gradient(90deg, var(--primary-color) 0%, #224abe 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
        }
        
        .nav-link {
            color: rgba(255,255,255,0.8) !important;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .nav-link:hover {
            color: white !important;
        }
        
        .container-main {
            max-width: 600px;
            margin: 40px auto;
            padding: 0 15px;
        }
        
        .card {
            border: none;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        
        .card-header {
            background: linear-gradient(90deg, var(--primary-color) 0%, #224abe 100%);
            color: white;
            border: none;
            padding: 20px;
        }
        
        .card-header h5 {
            margin: 0;
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .card-body {
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 8px;
        }
        
        .form-control {
            border: 2px solid #e3e6f0;
            border-radius: 5px;
            padding: 10px 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }
        
        .alert {
            border-radius: 8px;
            margin-bottom: 20px;
            border: none;
            padding: 12px 15px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .user-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 4px solid var(--primary-color);
        }
        
        .user-info p {
            margin: 5px 0;
            font-size: 0.95rem;
        }
        
        .user-info strong {
            color: var(--primary-color);
        }
        
        .btn-container {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        
        .btn-submit {
            flex: 1;
            background: linear-gradient(90deg, var(--success-color) 0%, #12a85c 100%);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 5px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(28, 200, 138, 0.4);
            color: white;
        }
        
        .btn-back {
            flex: 1;
            background: var(--secondary-color);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 5px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
        }
        
        .btn-back:hover {
            background: #6c757d;
            transform: translateY(-2px);
            color: white;
        }
        
        .logout-link {
            color: rgba(255,255,255,0.8) !important;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .logout-link:hover {
            color: white !important;
        }
        
        .section-title {
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 20px;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap"></i> Student Management System
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-dashboard"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="logout-link" href="logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container-main">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-cog"></i> Admin Settings</h5>
            </div>

            <div class="card-body">
                <?php if($success_msg) { ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?= $success_msg ?>
                    </div>
                <?php } ?>

                <?php if($error_msg) { ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <?= $error_msg ?>
                    </div>
                <?php } ?>

                <!-- User Information -->
                <div class="user-info">
                    <p><i class="fas fa-user"></i> <strong>Username:</strong> <?= htmlspecialchars($_SESSION['user']) ?></p>
                    <p><i class="fas fa-crown"></i> <strong>Role:</strong> Administrator</p>
                    <p><i class="fas fa-clock"></i> <strong>Time:</strong> <?= date('l, F d, Y H:i') ?></p>
                </div>

                <!-- Change Password Form -->
                <h6 class="section-title">
                    <i class="fas fa-lock"></i> Change Password
                </h6>

                <form method="POST">

                    <div class="form-group">
                        <label for="current_password" class="form-label">
                            <i class="fas fa-key"></i> Current Password
                        </label>
                        <input 
                            type="password" 
                            class="form-control" 
                            id="current_password" 
                            name="current_password" 
                            placeholder="Enter your current password"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="new_password" class="form-label">
                            <i class="fas fa-lock"></i> New Password
                        </label>
                        <input 
                            type="password" 
                            class="form-control" 
                            id="new_password" 
                            name="new_password" 
                            placeholder="Enter new password (min 6 characters)"
                            minlength="6"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="confirm_password" class="form-label">
                            <i class="fas fa-lock"></i> Confirm New Password
                        </label>
                        <input 
                            type="password" 
                            class="form-control" 
                            id="confirm_password" 
                            name="confirm_password" 
                            placeholder="Confirm your new password"
                            minlength="6"
                            required
                        >
                    </div>

                    <div class="btn-container">
                        <button type="submit" name="change_password" class="btn-submit">
                            <i class="fas fa-save"></i> Update Password
                        </button>
                        <a href="index.php" class="btn-back">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
session_start();
include("db.php");

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$error_msg = '';
$success_msg = '';

// Handle profile picture upload
if (isset($_POST['upload_picture'])) {
    if (!isset($_FILES['profile_picture'])) {
        $error_msg = "No file received!";
    } else if ($_FILES['profile_picture']['error'] !== 0) {
        $error_msg = "Upload error code: " . $_FILES['profile_picture']['error'];
    } else {
        $file = $_FILES['profile_picture'];
        $allowed = array('jpg', 'jpeg', 'png', 'gif');
        $filetype = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $upload_dir = __DIR__ . '/uploads/';
        
        // Check if uploads directory exists, if not create it
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        // Validate file
        if (!in_array($filetype, $allowed)) {
            $error_msg = "Only JPG, JPEG, PNG, and GIF files are allowed!";
        } else if ($file['size'] > 5 * 1024 * 1024) {
            $error_msg = "File size must be less than 5MB!";
        } else if ($file['size'] == 0) {
            $error_msg = "File is empty!";
        } else {
            // Create unique filename
            $new_filename = 'admin_' . time() . '.' . $filetype;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                // Delete old picture if exists
                $old_pic_query = mysqli_query($conn, "SELECT profile_picture FROM users WHERE username='" . $_SESSION['user'] . "'");
                $old_pic_row = mysqli_fetch_assoc($old_pic_query);
                if ($old_pic_row && $old_pic_row['profile_picture'] && $old_pic_row['profile_picture'] != 'default.png') {
                    $old_file = $upload_dir . $old_pic_row['profile_picture'];
                    if (file_exists($old_file)) {
                        @unlink($old_file);
                    }
                }
                
                // Update database
                $update_query = "UPDATE users SET profile_picture='$new_filename' WHERE username='" . mysqli_real_escape_string($conn, $_SESSION['user']) . "'";
                if (mysqli_query($conn, $update_query)) {
                    $success_msg = "Profile picture updated successfully!";
                } else {
                    $error_msg = "Database error: " . mysqli_error($conn);
                }
            } else {
                $error_msg = "Failed to move uploaded file. Check folder permissions.";
            }
        }
    }
}

// Handle password change
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validate current password
    $user_check = mysqli_query($conn, "SELECT * FROM users WHERE username='" . $_SESSION['user'] . "' AND password='$current_password'");
    
    if (mysqli_num_rows($user_check) == 0) {
        $error_msg = "Current password is incorrect!";
    } elseif ($new_password != $confirm_password) {
        $error_msg = "New passwords do not match!";
    } elseif (strlen($new_password) < 6) {
        $error_msg = "New password must be at least 6 characters!";
    } else {
        mysqli_query($conn, "UPDATE users SET password='$new_password' WHERE username='" . $_SESSION['user'] . "'");
        $success_msg = "Password changed successfully!";
    }
}

// Get user profile picture
$user_query = mysqli_query($conn, "SELECT profile_picture FROM users WHERE username='" . $_SESSION['user'] . "'");
$user_row = mysqli_fetch_assoc($user_query);
$profile_picture = $user_row['profile_picture'] ?? 'default.png';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --success-color: #1cc88a;
            --danger-color: #e74c3c;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: linear-gradient(90deg, var(--primary-color) 0%, #224abe 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
        }
        
        .nav-link {
            color: rgba(255,255,255,0.8) !important;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .nav-link:hover {
            color: white !important;
            transform: translateY(-2px);
        }
        
        .container-main {
            max-width: 600px;
            margin: 40px auto;
            padding: 0 15px;
        }
        
        .card {
            border: none;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        
        .card-header {
            background: linear-gradient(90deg, var(--primary-color) 0%, #224abe 100%);
            color: white;
            border: none;
            padding: 20px;
        }
        
        .card-header h5 {
            margin: 0;
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .card-body {
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 8px;
        }
        
        .form-control {
            border: 2px solid #e3e6f0;
            border-radius: 5px;
            padding: 10px 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }
        
        .alert {
            border-radius: 8px;
            margin-bottom: 20px;
            border: none;
            padding: 12px 15px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .user-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 4px solid var(--primary-color);
        }
        
        .user-info p {
            margin: 5px 0;
            font-size: 0.95rem;
        }
        
        .user-info strong {
            color: var(--primary-color);
        }
        
        .btn-container {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        
        .btn-submit {
            flex: 1;
            background: linear-gradient(90deg, var(--success-color) 0%, #12a85c 100%);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 5px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(28, 200, 138, 0.4);
            color: white;
        }
        
        .btn-back {
            flex: 1;
            background: var(--secondary-color);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 5px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
        }
        
        .btn-back:hover {
            background: #6c757d;
            transform: translateY(-2px);
            color: white;
        }
        
        .logout-link {
            color: rgba(255,255,255,0.8) !important;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .logout-link:hover {
            color: white !important;
            transform: translateY(-2px);
        }
        
        .profile-picture-section {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 30px;
            border-bottom: 2px solid #e9ecef;
        }
        
        .profile-picture-container {
            position: relative;
            display: inline-block;
            margin-bottom: 20px;
        }
        
        .profile-picture {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 5px solid var(--primary-color);
            object-fit: cover;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            display: block;
        }
        
        .picture-upload-overlay {
            position: absolute;
            bottom: 0;
            right: 0;
            background: var(--primary-color);
            border-radius: 50%;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 3px solid white;
        }
        
        .picture-upload-overlay:hover {
            background: #3d5bc8;
            transform: scale(1.1);
        }
        
        .picture-upload-overlay i {
            color: white;
            font-size: 1.5rem;
        }
        
        #profile_picture {
            display: none;
        }
        
        .section-divider {
            margin: 30px 0;
            padding-top: 30px;
            border-top: 2px solid #e9ecef;
        }
        
        .section-title {
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 20px;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap"></i> Student Management System
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-dashboard"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="logout-link" href="logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container-main">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-cog"></i> Admin Profile</h5>
            </div>

            <div class="card-body">
                <?php if($success_msg) { ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?= $success_msg ?>
                    </div>
                <?php } ?>

                <?php if($error_msg) { ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <?= $error_msg ?>
                    </div>
                <?php } ?>

                <!-- Profile Picture Section -->
                <div class="profile-picture-section">
                    <h6 class="section-title"><i class="fas fa-camera"></i> Profile Picture</h6>
                    <div class="profile-picture-container">
                        <img id="profilePictureDisplay" src="/student_project/uploads/<?= htmlspecialchars($profile_picture) ?>" alt="Profile Picture" class="profile-picture" onerror="this.src='https://via.placeholder.com/150?text=Admin'">
                        <div class="picture-upload-overlay" onclick="document.getElementById('profile_picture').click()">
                            <i class="fas fa-camera"></i>
                        </div>
                    </div>
                    <form id="pictureUploadForm" method="POST" enctype="multipart/form-data" style="display: none;">
                        <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
                        <button type="submit" name="upload_picture" style="display: none;"></button>
                    </form>
                    <p style="color: #666; font-size: 0.9rem; margin-top: 10px;">Click the camera icon to change your profile picture (JPG, PNG, GIF - Max 5MB)</p>
                </div>

                <!-- User Information -->
                <div class="user-info">
                    <p><i class="fas fa-user"></i> <strong>Username:</strong> <?= htmlspecialchars($_SESSION['user']) ?></p>
                    <p><i class="fas fa-calendar-alt"></i> <strong>Access Level:</strong> Administrator</p>
                    <p><i class="fas fa-clock"></i> <strong>Current Time:</strong> <?= date('l, F d, Y H:i') ?></p>
                </div>

                <!-- Change Password Form -->
                <div class="section-divider"></div>
                <h6 class="section-title">
                    <i class="fas fa-lock"></i> Change Password
                </h6>

                <form method="POST">

                    <div class="form-group">
                        <label for="current_password" class="form-label">
                            <i class="fas fa-key"></i> Current Password
                        </label>
                        <input 
                            type="password" 
                            class="form-control" 
                            id="current_password" 
                            name="current_password" 
                            placeholder="Enter your current password"
                        >
                    </div>

                    <div class="form-group">
                        <label for="new_password" class="form-label">
                            <i class="fas fa-lock"></i> New Password
                        </label>
                        <input 
                            type="password" 
                            class="form-control" 
                            id="new_password" 
                            name="new_password" 
                            placeholder="Enter new password (min 6 characters)"
                            minlength="6"
                        >
                    </div>

                    <div class="form-group">
                        <label for="confirm_password" class="form-label">
                            <i class="fas fa-lock"></i> Confirm New Password
                        </label>
                        <input 
                            type="password" 
                            class="form-control" 
                            id="confirm_password" 
                            name="confirm_password" 
                            placeholder="Confirm your new password"
                            minlength="6"
                        >
                    </div>

                    <div class="btn-container">
                        <button type="submit" name="change_password" class="btn-submit">
                            <i class="fas fa-save"></i> Update Password
                        </button>
                        <a href="index.php" class="btn-back">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Handle file input change
        document.getElementById('profile_picture').addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const file = this.files[0];
                
                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profilePictureDisplay').src = e.target.result;
                }
                reader.readAsDataURL(file);
                
                // Auto submit the form
                document.getElementById('pictureUploadForm').submit();
            }
        });
    </script>
</body>
</html>
