<?php
session_start();
include("db.php");

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Handle CSV Export
if (isset($_GET['export']) && $_GET['export'] == 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="students_' . date('Y-m-d') . '.csv"');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, array('ID', 'Name', 'Email', 'Course', 'Registration Date'));
    
    $result = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");
    while($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, array(
            $row['id'],
            $row['name'],
            $row['email'],
            $row['course'],
            $row['created_at']
        ));
    }
    fclose($output);
    exit();
}

// Search functionality
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$where = '';
if ($search) {
    $where = "WHERE name LIKE '%$search%' OR email LIKE '%$search%' OR course LIKE '%$search%'";
}

// Sort functionality
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'id';
$order = isset($_GET['order']) ? $_GET['order'] : 'DESC';
$valid_sorts = array('id', 'name', 'email', 'course', 'created_at');
if (!in_array($sort, $valid_sorts)) $sort = 'id';
if ($order != 'ASC' && $order != 'DESC') $order = 'DESC';

$order_link = ($order == 'ASC') ? 'DESC' : 'ASC';

// Pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Count total records
$count_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM students $where");
$count_row = mysqli_fetch_assoc($count_result);
$total_records = $count_row['total'];
$total_pages = ceil($total_records / $per_page);

// Get paginated results
$query = "SELECT * FROM students $where ORDER BY $sort $order LIMIT $offset, $per_page";
$result = mysqli_query($conn, $query);

// Get total statistics
$stats = mysqli_query($conn, "SELECT COUNT(*) as total FROM students");
$stats_row = mysqli_fetch_assoc($stats);
$total_students = $stats_row['total'];

$courses = mysqli_query($conn, "SELECT DISTINCT course FROM students ORDER BY course");
$course_count = mysqli_num_rows($courses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Student Management System</title>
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
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 15px;
        }
        
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .stat-card i {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        
        .stat-card.blue i { color: var(--primary-color); }
        .stat-card.green i { color: var(--success-color); }
        .stat-card.cyan i { color: var(--info-color); }
        .stat-card.red i { color: var(--danger-color); }
        
        .stat-card h3 {
            font-size: 2rem;
            font-weight: 700;
            margin: 10px 0;
        }
        
        .stat-card p {
            color: #666;
            margin: 0;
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
        
        .search-container {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .search-container input {
            flex: 1;
            min-width: 300px;
        }
        
        .search-container button {
            padding: 10px 20px;
        }
        
        .btn-primary, .btn-success, .btn-info {
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: linear-gradient(90deg, var(--primary-color) 0%, #224abe 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(78, 115, 223, 0.4);
            color: white;
        }
        
        .btn-success {
            background: linear-gradient(90deg, var(--success-color) 0%, #12a85c 100%);
            color: white;
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(28, 200, 138, 0.4);
            color: white;
        }
        
        .btn-info {
            background: linear-gradient(90deg, var(--info-color) 0%, #2a96b8 100%);
            color: white;
        }
        
        .btn-info:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(54, 185, 204, 0.4);
            color: white;
        }
        
        .table-wrapper {
            margin-top: 20px;
            overflow-x: auto;
        }
        
        .table {
            margin-bottom: 0;
            font-size: 0.95rem;
        }
        
        .table thead {
            background: #f8f9fa;
            font-weight: 700;
            color: var(--primary-color);
            border-bottom: 2px solid var(--primary-color);
        }
        
        .table thead th {
            cursor: pointer;
            user-select: none;
            padding: 15px;
        }
        
        .table thead th:hover {
            background: #e9ecef;
            transition: all 0.3s ease;
        }
        
        .sort-indicator {
            margin-left: 5px;
            font-size: 0.9rem;
        }
        
        .table tbody tr {
            transition: all 0.3s ease;
        }
        
        .table tbody tr:hover {
            background-color: #f1f3f5;
        }
        
        .btn-action {
            padding: 6px 12px;
            font-size: 0.85rem;
            margin: 0 3px;
            border-radius: 5px;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }
        
        .btn-view {
            background-color: var(--info-color);
            color: white;
        }
        
        .btn-view:hover {
            background-color: #2a96b8;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(54, 185, 204, 0.4);
        }
        
        .btn-edit {
            background-color: var(--primary-color);
            color: white;
        }
        
        .btn-edit:hover {
            background-color: #3d5bc8;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(78, 115, 223, 0.4);
        }
        
        .btn-delete {
            background-color: var(--danger-color);
            color: white;
        }
        
        .btn-delete:hover {
            background-color: #c0392b;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
        }
        
        .pagination {
            margin-top: 20px;
            justify-content: center;
        }
        
        .pagination .page-link {
            color: var(--primary-color);
        }
        
        .pagination .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #ddd;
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
        
        .profile-link {
            color: rgba(255,255,255,0.8) !important;
            font-weight: 500;
            transition: all 0.3s ease;
            margin-right: 15px;
        }
        
        .profile-link:hover {
            color: white !important;
            transform: translateY(-2px);
        }
        
        .navbar-profile-pic {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            border: 2px solid white;
            object-fit: cover;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-left: 10px;
        }
        
        .navbar-profile-pic:hover {
            transform: scale(1.1);
            box-shadow: 0 0 10px rgba(255,255,255,0.5);
        }
        
        .profile-dropdown {
            display: flex;
            align-items: center;
            gap: 10px;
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
                        <span class="nav-link">
                            <i class="fas fa-user"></i> Welcome, <strong><?= isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']) : 'User' ?></strong>
                        </span>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle profile-dropdown" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                            <li><a class="dropdown-item" href="profile.php">
                                <i class="fas fa-cog"></i> Edit Profile
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container-main">
        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card blue">
                    <i class="fas fa-users"></i>
                    <h3><?= $total_students ?></h3>
                    <p>Total Students</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card green">
                    <i class="fas fa-book"></i>
                    <h3><?= $course_count ?></h3>
                    <p>Active Courses</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card cyan">
                    <i class="fas fa-calendar-alt"></i>
                    <h3><?= date('Y') ?></h3>
                    <p>Current Year</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card red">
                    <i class="fas fa-info-circle"></i>
                    <h3>v1.0</h3>
                    <p>System Version</p>
                </div>
            </div>
        </div>

        <!-- Student List Card -->
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5><i class="fas fa-list"></i> Student Management</h5>
                    <div>
                        <a href="index.php?export=csv" class="btn btn-info" title="Download CSV">
                            <i class="fas fa-download"></i> Export CSV
                        </a>
                        <a href="javascript:void(0);" onclick="printStudents()" class="btn btn-info" title="Print">
                            <i class="fas fa-print"></i> Print
                        </a>
                        <a href="add_student.php" class="btn btn-success" title="Add Student">
                            <i class="fas fa-plus"></i> Add Student
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <!-- Search and Filter -->
                <div class="search-container">
                    <form method="GET" class="d-flex gap-2 w-100">
                        <input 
                            type="text" 
                            name="search" 
                            class="form-control" 
                            placeholder="Search by name, email, or course..." 
                            value="<?= htmlspecialchars($search) ?>"
                        >
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Search
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                    </form>
                </div>

                <!-- Table -->
                <?php if(mysqli_num_rows($result) > 0) { ?>
                    <div class="table-wrapper">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>
                                        <a href="index.php?sort=id&order=<?= $order_link ?>&search=<?= $search ?>&page=<?= $page ?>" style="text-decoration: none; color: inherit;">
                                            <i class="fas fa-hashtag"></i> ID
                                            <?php if($sort == 'id') echo '<span class="sort-indicator">' . ($order == 'ASC' ? '↑' : '↓') . '</span>'; ?>
                                        </a>
                                    </th>
                                    <th>
                                        <a href="index.php?sort=name&order=<?= $order_link ?>&search=<?= $search ?>&page=<?= $page ?>" style="text-decoration: none; color: inherit;">
                                            <i class="fas fa-user"></i> Name
                                            <?php if($sort == 'name') echo '<span class="sort-indicator">' . ($order == 'ASC' ? '↑' : '↓') . '</span>'; ?>
                                        </a>
                                    </th>
                                    <th>
                                        <a href="index.php?sort=email&order=<?= $order_link ?>&search=<?= $search ?>&page=<?= $page ?>" style="text-decoration: none; color: inherit;">
                                            <i class="fas fa-envelope"></i> Email
                                            <?php if($sort == 'email') echo '<span class="sort-indicator">' . ($order == 'ASC' ? '↑' : '↓') . '</span>'; ?>
                                        </a>
                                    </th>
                                    <th>
                                        <a href="index.php?sort=course&order=<?= $order_link ?>&search=<?= $search ?>&page=<?= $page ?>" style="text-decoration: none; color: inherit;">
                                            <i class="fas fa-book"></i> Course
                                            <?php if($sort == 'course') echo '<span class="sort-indicator">' . ($order == 'ASC' ? '↑' : '↓') . '</span>'; ?>
                                        </a>
                                    </th>
                                    <th>
                                        <a href="index.php?sort=created_at&order=<?= $order_link ?>&search=<?= $search ?>&page=<?= $page ?>" style="text-decoration: none; color: inherit;">
                                            <i class="fas fa-calendar"></i> Date
                                            <?php if($sort == 'created_at') echo '<span class="sort-indicator">' . ($order == 'ASC' ? '↑' : '↓') . '</span>'; ?>
                                        </a>
                                    </th>
                                    <th style="width: 250px;"><i class="fas fa-cogs"></i> Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                                <tr>
                                    <td><strong>#<?= $row['id'] ?></strong></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><span class="badge bg-info"><?= htmlspecialchars($row['course']) ?></span></td>
                                    <td><?= isset($row['created_at']) && $row['created_at'] ? date('M d, Y', strtotime($row['created_at'])) : 'N/A' ?></td>
                                    <td>
                                        <a href="view_student.php?id=<?= $row['id'] ?>" class="btn-action btn-view" title="View Details">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="edit_student.php?id=<?= $row['id'] ?>" class="btn-action btn-edit" title="Edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="delete.php?id=<?= $row['id'] ?>" class="btn-action btn-delete" onclick="return confirm('Are you sure?')" title="Delete">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <?php if($total_pages > 1) { ?>
                        <nav aria-label="Page navigation">
                            <ul class="pagination">
                                <?php if($page > 1) { ?>
                                    <li class="page-item">
                                        <a class="page-link" href="index.php?page=1&sort=<?= $sort ?>&order=<?= $order ?>&search=<?= $search ?>">First</a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link" href="index.php?page=<?= $page-1 ?>&sort=<?= $sort ?>&order=<?= $order ?>&search=<?= $search ?>">Previous</a>
                                    </li>
                                <?php } ?>

                                <?php 
                                $start = max(1, $page - 2);
                                $end = min($total_pages, $page + 2);
                                for($i = $start; $i <= $end; $i++) { 
                                ?>
                                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                        <a class="page-link" href="index.php?page=<?= $i ?>&sort=<?= $sort ?>&order=<?= $order ?>&search=<?= $search ?>"><?= $i ?></a>
                                    </li>
                                <?php } ?>

                                <?php if($page < $total_pages) { ?>
                                    <li class="page-item">
                                        <a class="page-link" href="index.php?page=<?= $page+1 ?>&sort=<?= $sort ?>&order=<?= $order ?>&search=<?= $search ?>">Next</a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link" href="index.php?page=<?= $total_pages ?>&sort=<?= $sort ?>&order=<?= $order ?>&search=<?= $search ?>">Last</a>
                                    </li>
                                <?php } ?>
                            </ul>
                        </nav>
                    <?php } ?>
                <?php } else { ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h5>No Students Found</h5>
                        <p><?= $search ? 'No results for your search. Try a different query.' : 'Start by adding your first student using the "Add Student" button above.' ?></p>
                        <a href="add_student.php" class="btn btn-success mt-3">
                            <i class="fas fa-plus"></i> Add First Student
                        </a>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Print functionality
        function printStudents() {
            window.print();
        }
    </script>
</body>
</html>
