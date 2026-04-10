<?php
session_start();
include("db.php");

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$errors = [];
$success = false;

if (isset($_POST['save'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);
    
    // Validation
    if (empty($name)) {
        $errors[] = "Student name is required";
    } elseif (strlen($name) < 3) {
        $errors[] = "Student name must be at least 3 characters";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($course)) {
        $errors[] = "Course is required";
    }
    
    // Check if email already exists
    if (empty($errors)) {
        $email_check = mysqli_query($conn, "SELECT id FROM students WHERE email='" . mysqli_real_escape_string($conn, $email) . "'");
        if (mysqli_num_rows($email_check) > 0) {
            $errors[] = "Email already exists in the system";
        }
    }
    
    // If no errors, insert data
    if (empty($errors)) {
        $name = mysqli_real_escape_string($conn, $name);
        $email = mysqli_real_escape_string($conn, $email);
        $course = mysqli_real_escape_string($conn, $course);
        
        $result = mysqli_query($conn, "INSERT INTO students (name, email, course) 
        VALUES ('$name', '$email', '$course')");
        
        if ($result) {
            $success = true;
            $name = $email = $course = '';
        } else {
            $errors[] = "Error adding student. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - Student Management System</title>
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
        
        .form-control.is-invalid {
            border-color: var(--danger-color);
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

    <!-- Main Container -->
    <div class="container-main">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-user-plus"></i> Add New Student</h5>
            </div>

            <div class="card-body">
                <?php if($success) { ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> Student added successfully!
                        <a href="index.php" style="text-decoration: underline;"> Go back to list</a>
                    </div>
                <?php } ?>

                <?php if(!empty($errors)) { ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <strong>Please fix the following errors:</strong>
                        <ul class="mb-0 mt-2">
                            <?php foreach($errors as $error) { ?>
                                <li><?= $error ?></li>
                            <?php } ?>
                        </ul>
                    </div>
                <?php } ?>

                <form method="POST" novalidate>
                    <div class="form-group">
                        <label for="name" class="form-label">
                            <i class="fas fa-user"></i> Full Name *
                        </label>
                        <input 
                            type="text" 
                            class="form-control" 
                            id="name" 
                            name="name" 
                            placeholder="Enter student full name"
                            value="<?= htmlspecialchars($name ?? '') ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i> Email Address *
                        </label>
                        <input 
                            type="email" 
                            class="form-control" 
                            id="email" 
                            name="email" 
                            placeholder="example@email.com"
                            value="<?= htmlspecialchars($email ?? '') ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="course" class="form-label">
                            <i class="fas fa-book"></i> Course *
                        </label>
                        <select 
                            class="form-control" 
                            id="course" 
                            name="course" 
                            required
                        >
                            <option value="">-- Select Course --</option>
                            <option value="Computer Science" <?= (isset($course) && $course == 'Computer Science') ? 'selected' : '' ?>>Computer Science</option>
                            <option value="Information Technology" <?= (isset($course) && $course == 'Information Technology') ? 'selected' : '' ?>>Information Technology</option>
                            <option value="Software Engineering" <?= (isset($course) && $course == 'Software Engineering') ? 'selected' : '' ?>>Software Engineering</option>
                            <option value="Data Science" <?= (isset($course) && $course == 'Data Science') ? 'selected' : '' ?>>Data Science</option>
                            <option value="Web Development" <?= (isset($course) && $course == 'Web Development') ? 'selected' : '' ?>>Web Development</option>
                            <option value="Other" <?= (isset($course) && $course == 'Other') ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>

                    <div class="btn-container">
                        <button type="submit" name="save" class="btn-submit">
                            <i class="fas fa-save"></i> Add Student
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
