<?php
session_start();
include("db.php");

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id == 0) {
    header("Location: index.php");
    exit();
}

$data = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($data);

if (!$row) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($row['name']) ?> - Student Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --success-color: #1cc88a;
            --danger-color: #e74c3c;
            --info-color: #36b9cc;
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
            max-width: 700px;
            margin: 40px auto;
            padding: 0 15px;
        }
        
        .profile-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        
        .profile-header {
            background: linear-gradient(90deg, var(--primary-color) 0%, #224abe 100%);
            color: white;
            padding: 40px 20px;
            text-align: center;
        }
        
        .profile-header i {
            font-size: 4rem;
            margin-bottom: 15px;
        }
        
        .profile-header h1 {
            font-size: 2rem;
            font-weight: 700;
            margin: 10px 0;
        }
        
        .profile-header p {
            font-size: 0.95rem;
            opacity: 0.9;
            margin: 5px 0;
        }
        
        .profile-body {
            padding: 40px;
        }
        
        .profile-field {
            margin-bottom: 25px;
            display: flex;
            border-bottom: 1px solid #e9ecef;
            padding-bottom: 15px;
        }
        
        .profile-field:last-child {
            border-bottom: none;
        }
        
        .field-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(90deg, var(--primary-color) 0%, #224abe 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            margin-right: 20px;
        }
        
        .field-content {
            flex: 1;
        }
        
        .field-label {
            font-weight: 600;
            color: var(--secondary-color);
            font-size: 0.85rem;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        
        .field-value {
            font-size: 1.1rem;
            color: #333;
            font-weight: 500;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #e9ecef;
        }
        
        .btn-custom {
            flex: 1;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .btn-edit {
            background: linear-gradient(90deg, var(--primary-color) 0%, #224abe 100%);
            color: white;
        }
        
        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(78, 115, 223, 0.4);
            color: white;
        }
        
        .btn-back {
            background: var(--secondary-color);
            color: white;
        }
        
        .btn-back:hover {
            background: #6c757d;
            transform: translateY(-2px);
            color: white;
        }
        
        .status-badge {
            display: inline-block;
            background: var(--success-color);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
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
                            <i class="fas fa-list"></i> Back to List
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

    <!-- Profile Container -->
    <div class="container-main">
        <div class="profile-card">
            <!-- Header -->
            <div class="profile-header">
                <i class="fas fa-user-circle"></i>
                <h1><?= htmlspecialchars($row['name']) ?></h1>
                <p><span class="status-badge"><i class="fas fa-check-circle"></i> Active Student</span></p>
            </div>

            <!-- Body -->
            <div class="profile-body">
                <!-- Student ID -->
                <div class="profile-field">
                    <div class="field-icon">
                        <i class="fas fa-hashtag"></i>
                    </div>
                    <div class="field-content">
                        <div class="field-label">Student ID</div>
                        <div class="field-value">#<?= $row['id'] ?></div>
                    </div>
                </div>

                <!-- Email -->
                <div class="profile-field">
                    <div class="field-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="field-content">
                        <div class="field-label">Email Address</div>
                        <div class="field-value">
                            <a href="mailto:<?= htmlspecialchars($row['email']) ?>" style="text-decoration: none; color: inherit;">
                                <?= htmlspecialchars($row['email']) ?>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Course -->
                <div class="profile-field">
                    <div class="field-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="field-content">
                        <div class="field-label">Enrolled Course</div>
                        <div class="field-value"><?= htmlspecialchars($row['course']) ?></div>
                    </div>
                </div>

                <!-- Registration Date -->
                <div class="profile-field">
                    <div class="field-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="field-content">
                        <div class="field-label">Registration Date</div>
                        <div class="field-value"><?= isset($row['created_at']) && $row['created_at'] ? date('l, F d, Y', strtotime($row['created_at'])) : 'N/A' ?></div>
                    </div>
                </div>

                <!-- Last Updated -->
                <div class="profile-field">
                    <div class="field-icon">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                    <div class="field-content">
                        <div class="field-label">Last Updated</div>
                        <div class="field-value"><?= isset($row['updated_at']) && $row['updated_at'] ? date('M d, Y H:i', strtotime($row['updated_at'])) : 'N/A' ?></div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <a href="edit_student.php?id=<?= $row['id'] ?>" class="btn-custom btn-edit">
                        <i class="fas fa-edit"></i> Edit Profile
                    </a>
                    <a href="index.php" class="btn-custom btn-back">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
