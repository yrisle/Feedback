<?php
include 'db_connect.php'; 

$sql = "SELECT f.feedback_id, f.user_id, f.booking_id, f.rating, f.comment, f.created_at, 
               c.first_name, c.last_name,
               b.service AS service_name
        FROM feedback f
        JOIN customer_info c ON f.user_id = c.Customer_ID
        JOIN booking b ON f.booking_id = b.Booking_ID
        ORDER BY f.created_at DESC";


$result = $conn->query($sql);

// --- Get total feedbacks ---
$totalQuery = "SELECT COUNT(*) AS total FROM feedback";
$totalResult = $conn->query($totalQuery);
$totalFeedbacks = ($totalResult && $totalResult->num_rows > 0) ? $totalResult->fetch_assoc()['total'] : 0;

// --- Get average rating ---
$avgQuery = "SELECT AVG(rating) AS avg_rating FROM feedback";
$avgResult = $conn->query($avgQuery);
$averageRating = ($avgResult && $avgResult->num_rows > 0) ? round($avgResult->fetch_assoc()['avg_rating'], 1) : 0;

// --- Get positive reviews (rating 4 or 5) ---
$positiveQuery = "SELECT COUNT(*) AS positive FROM feedback WHERE rating >= 4";
$positiveResult = $conn->query($positiveQuery);
$positiveCount = ($positiveResult && $positiveResult->num_rows > 0) ? $positiveResult->fetch_assoc()['positive'] : 0;

// --- Compute positive percentage ---
$positivePercentage = ($totalFeedbacks > 0) ? round(($positiveCount / $totalFeedbacks) * 100) : 0;

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MangTV - Feedback</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --dark-blue: #00537A;
            --yellow: #FFD35B;
            --light-blue: #A8E8F9;
            --bg-light: #F8FBFF;
            --text-dark: #2c3e50;
            --sidebar-width: 280px;
            --sidebar-collapsed: 80px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-light);
            color: var(--text-dark);
            overflow-x: hidden;
        }
        
        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--dark-blue) 0%, #006b99 100%);
            color: #fff;
            padding-top: 0;
            z-index: 1000;
            overflow-y: auto;
            overflow-x: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
        }
        
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }
        
        .sidebar::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.3);
            border-radius: 3px;
        }
        
        .sidebar.collapsed {
            width: var(--sidebar-collapsed);
        }
        
        .sidebar.collapsed .brand-text,
        .sidebar.collapsed .nav-text {
            opacity: 0;
            visibility: hidden;
        }
        
        .sidebar-header {
            padding: 1.5rem 1.25rem;
            background: rgba(0,0,0,0.1);
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .brand-logo {
            width: 45px;
            height: 45px;
            background: var(--yellow);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(255,213,91,0.3);
        }
        
        .brand-logo i {
            font-size: 1.5rem;
            color: var(--dark-blue);
        }
        
        .brand-text {
            transition: all 0.3s;
        }
        
        .brand-text h4 {
            margin: 0;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--yellow);
        }
        
        .brand-text p {
            margin: 0;
            font-size: 0.75rem;
            opacity: 0.8;
        }
        
        .sidebar-nav {
            padding: 1.5rem 0;
        }
        
        .nav-section-title {
            padding: 0.5rem 1.25rem;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,0.5);
            margin-top: 1rem;
            transition: all 0.3s;
        }
        
        .sidebar.collapsed .nav-section-title {
            opacity: 0;
            height: 0;
            padding: 0;
            margin: 0;
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.85);
            padding: 0.85rem 1.25rem;
            display: flex;
            gap: 1rem;
            align-items: center;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.3s;
            margin: 0.25rem 0.75rem;
            border-radius: 10px;
            position: relative;
        }
        
        .sidebar .nav-link i {
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
            flex-shrink: 0;
        }
        
        .sidebar .nav-link .nav-text {
            transition: all 0.3s;
            white-space: nowrap;
        }
        
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: var(--yellow);
            transform: translateX(5px);
        }
        
        .sidebar .nav-link.active {
            background: var(--yellow);
            color: var(--dark-blue);
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(255,213,91,0.3);
        }
        
        .sidebar .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 70%;
            background: var(--dark-blue);
            border-radius: 0 4px 4px 0;
        }

        /* Main Content */
        main {
            margin-left: var(--sidebar-width);
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            min-height: 100vh;
            background: var(--bg-light);
        }
        
        main.expanded {
            margin-left: var(--sidebar-collapsed);
        }

        /* Topbar */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 900;
            background: white;
            padding: 1rem 1.5rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            border-bottom: 1px solid rgba(168,232,249,0.3);
        }
        
        .topbar-title h5 {
            margin: 0;
            color: var(--dark-blue);
            font-weight: 700;
            font-size: 1.4rem;
        }
        
        .topbar-title small {
            color: #6c757d;
            font-size: 0.85rem;
        }
        
        .toggle-btn {
            background: var(--light-blue);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dark-blue);
            font-size: 1.1rem;
            transition: all 0.3s;
        }
        
        .toggle-btn:hover {
            background: var(--yellow);
            transform: scale(1.05);
        }
        
        .container-main {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            border: 1px solid rgba(168,232,249,0.2);
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        }
        
        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        .stat-icon.positive {
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }
        
        .stat-icon.neutral {
            background: rgba(255, 193, 7, 0.1);
            color: #ffc107;
        }
        
        .stat-icon.info {
            background: rgba(0, 123, 255, 0.1);
            color: #007bff;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin: 0;
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
            margin: 0;
        }
        
        /* Cards */
        .card-custom {
            background: white;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            border: 1px solid rgba(168,232,249,0.2);
            margin-bottom: 1.5rem;
        }
        
        .card-header-custom {
            background: linear-gradient(135deg, rgba(168,232,249,0.2) 0%, rgba(168,232,249,0.1) 100%);
            padding: 1.25rem 1.5rem;
            border-radius: 16px 16px 0 0;
            border-bottom: 1px solid rgba(168,232,249,0.3);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .card-header-custom h6 {
            margin: 0;
            font-weight: 700;
            color: var(--dark-blue);
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .card-body-custom {
            padding: 1.5rem;
        }
        
        /* Feedback Item */
        .feedback-item {
            background: var(--bg-light);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border: 1px solid rgba(168,232,249,0.3);
            transition: all 0.3s;
        }
        
        .feedback-item:hover {
            background: white;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
            transform: translateX(5px);
        }
        
        .feedback-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .feedback-customer {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .customer-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--dark-blue), var(--light-blue));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        
        .customer-info h6 {
            margin: 0;
            font-weight: 600;
            color: var(--dark-blue);
        }
        
        .customer-info small {
            color: #6c757d;
            font-size: 0.85rem;
        }
        
        .feedback-rating {
            display: flex;
            gap: 0.25rem;
        }
        
        .star {
            color: #ffc107;
            font-size: 1.2rem;
        }
        
        .star.empty {
            color: #e0e0e0;
        }
        
        .feedback-content {
            margin: 1rem 0;
            padding: 1rem;
            background: white;
            border-radius: 10px;
            border-left: 4px solid var(--yellow);
        }
        
        .feedback-content p {
            margin: 0;
            color: var(--text-dark);
            line-height: 1.6;
        }
        
        .feedback-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .feedback-meta {
            display: flex;
            gap: 1rem;
            font-size: 0.85rem;
            color: #6c757d;
            flex-wrap: wrap;
        }
        
        .feedback-meta span {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .feedback-actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        /* Badges */
        .badge-custom {
            padding: 0.35rem 0.75rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.75rem;
        }
        
        /* Buttons */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--dark-blue) 0%, #006b99 100%);
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(0,83,122,0.2);
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0,83,122,0.3);
            color: white;
        }
        
        .btn-sm-custom {
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
            border-radius: 8px;
        }
        
        .btn-success-custom {
            background: #28a745;
            color: white;
            border: none;
        }
        
        .btn-success-custom:hover {
            background: #218838;
            color: white;
        }
        
        .btn-secondary-custom {
            background: #6c757d;
            color: white;
            border: none;
        }
        
        .btn-secondary-custom:hover {
            background: #5a6268;
            color: white;
        }
        
        /* Filter Tabs */
        .filter-tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }
        
        .filter-tab {
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            background: white;
            border: 2px solid #e0e0e0;
            color: var(--text-dark);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 0.9rem;
        }
        
        .filter-tab:hover {
            border-color: var(--yellow);
            transform: translateY(-2px);
        }
        
        .filter-tab.active {
            background: var(--yellow);
            border-color: var(--yellow);
            color: var(--dark-blue);
        }
        
        /* Form Controls */
        .form-label {
            color: var(--dark-blue);
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        
        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid rgba(168,232,249,0.5);
            padding: 0.7rem 1rem;
            font-size: 0.95rem;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--yellow);
            box-shadow: 0 0 0 0.25rem rgba(255,213,91,0.25);
        }
        
        /* Modal */
        .modal-custom {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        
        .modal-custom.show {
            display: flex;
        }
        
        .modal-content-custom {
            background: white;
            border-radius: 16px;
            width: 100%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        
        .modal-header-custom {
            background: linear-gradient(135deg, var(--dark-blue) 0%, #006b99 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 16px 16px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-header-custom h5 {
            margin: 0;
            font-weight: 700;
        }
        
        .modal-close {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s;
        }
        
        .modal-close:hover {
            background: rgba(255,255,255,0.2);
        }
        
        .modal-body-custom {
            padding: 2rem;
        }
        
        .modal-footer-custom {
            padding: 1.5rem;
            background: var(--bg-light);
            border-radius: 0 0 16px 16px;
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            border-top: 1px solid rgba(168,232,249,0.3);
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.3;
        }
        
        /* Responsive */
        @media (max-width:992px) {
            .sidebar {
                width: var(--sidebar-collapsed);
            }
            
            .sidebar .brand-text,
            .sidebar .nav-text,
            .sidebar .nav-section-title {
                opacity: 0;
                visibility: hidden;
            }
            
            main {
                margin-left: var(--sidebar-collapsed);
            }
        }

        @media (max-width:768px) {
            .container-main {
                padding: 0 1rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                padding: 1rem;
            }

            .feedback-header {
                flex-direction: column;
            }

            .feedback-footer {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="brand-logo">
                <i class="fas fa-tshirt"></i>
            </div>
            <div class="brand-text">
                <h4>MangTV Laundry Shop</h4>
                <p>Admin Dashboard</p>
            </div>
        </div>
        
        <div class="sidebar-nav">
            <div class="nav-section-title">Main Menu</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="dashboard.php" class="nav-link">
                        <i class="fa fa-chart-line"></i>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="customer_database.php" class="nav-link">
                        <i class="fa fa-users"></i>
                        <span class="nav-text">Customers</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="digital_record.php" class="nav-link">
                        <i class="fa fa-database"></i>
                        <span class="nav-text">Digital Record</span>
                    </a>
                </li>
            </ul>
            
            <div class="nav-section-title">Operations</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="order_scheduling.php" class="nav-link">
                        <i class="fa fa-calendar-check"></i>
                        <span class="nav-text">Schedules</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="walkin.php" class="nav-link">
                        <i class="fa fa-person-walking"></i>
                        <span class="nav-text">Walk-in</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="payments.php" class="nav-link">
                        <i class="fa fa-credit-card"></i>
                        <span class="nav-text">Payments</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="financials.php" class="nav-link">
                        <i class="fa fa-chart-pie"></i>
                        <span class="nav-text">Financials</span>
                    </a>
                </li>
            </ul>
            
            <div class="nav-section-title">Support</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="complaints.php" class="nav-link">
                        <i class="fa fa-exclamation-circle"></i>
                        <span class="nav-text">Complaints</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="employees.php" class="nav-link">
                        <i class="fa fa-user-tie"></i>
                        <span class="nav-text">Employees</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="feedback.php" class="nav-link active">
                        <i class="fa fa-comments"></i>
                        <span class="nav-text">Feedback</span>
                    </a>
                </li>
            </ul>
            
            <div class="nav-section-title">Account</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="logout.php" class="nav-link">
                        <i class="fa fa-right-from-bracket"></i>
                        <span class="nav-text">Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main id="mainContent">
        <!-- Topbar -->
        <div class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="toggle-btn" id="toggleSidebar">
                    <i class="fa fa-bars"></i>
                </button>
                <div class="topbar-title">
                    <h5>Customer Feedback</h5>
                    <small>View and manage customer reviews and feedback</small>
                </div>
            </div>
        </div>

        <div class="container-main">
            
           <!-- Stats Cards -->
<div class="stats-grid">
    <!-- Average Rating -->
    <div class="stat-card">
        <div class="d-flex align-items-center gap-3">
            <div class="stat-icon positive">
                <i class="fas fa-star"></i>
            </div>
            <div>
                <p class="stat-label mb-1">Average Rating</p>
                <h2 class="stat-value mb-0">
                    <?= $averageRating ?>
                </h2>
            </div>
        </div>
    </div>

    <!-- Total Feedbacks -->
    <div class="stat-card">
        <div class="d-flex align-items-center gap-3">
            <div class="stat-icon info">
                <i class="fas fa-comments"></i>
            </div>
            <div>
                <p class="stat-label mb-1">Total Feedbacks</p>
                <h2 class="stat-value mb-0">
                    <?= $totalFeedbacks ?>
                </h2>
            </div>
        </div>
    </div>

    <!-- Positive Reviews -->
    <div class="stat-card">
        <div class="d-flex align-items-center gap-3">
            <div class="stat-icon positive">
                <i class="fas fa-thumbs-up"></i>
            </div>
            <div>
                <p class="stat-label mb-1">Positive Reviews</p>
                <h2 class="stat-value mb-0">
                    <?= $positivePercentage ?>%
                </h2>
            </div>
        </div>
    </div>
</div>
            <!-- Filter Tabs -->
            <div class="filter-tabs">
                <div class="filter-tab active" onclick="filterFeedback('all')">
                    <i class="fas fa-list me-2"></i>All Feedback
                </div>
                <div class="filter-tab" onclick="filterFeedback('recent')">
                    <i class="fas fa-clock me-2"></i>Recent
                </div>
                <div class="filter-tab" onclick="filterFeedback('5')">
                    <i class="fas fa-star me-2"></i>5 Stars
                </div>
                <div class="filter-tab" onclick="filterFeedback('4')">
                    <i class="fas fa-star me-2"></i>4 Stars
                </div>
                <div class="filter-tab" onclick="filterFeedback('3')">
                    <i class="fas fa-star me-2"></i>3 Stars
                </div>
                <div class="filter-tab" onclick="filterFeedback('low')">
                    <i class="fas fa-exclamation-triangle me-2"></i>Low Ratings
                </div>
            </div>

           <!-- Feedback List -->
<!-- Feedback List -->
<div class="card-custom">
    <div class="card-header-custom">
        <h6 id="cardTitle"><i class="fas fa-clock me-2"></i>All Feedback</h6>
        <div class="d-flex gap-2">
            <select class="form-select" style="width: auto;" onchange="sortFeedback(this.value)">
                <option value="newest">Newest First</option>
                <option value="oldest">Oldest First</option>
                <option value="highest">Highest Rating</option>
                <option value="lowest">Lowest Rating</option>
            </select>
        </div>
    </div>
    <div class="card-body-custom">
        <div id="feedbackList">
            <?php
            if ($result && $result->num_rows > 0):
                while ($row = $result->fetch_assoc()):
                    $customer = $row['first_name'] . ' ' . $row['last_name'];
                    $firstLetter = strtoupper($customer[0]);
                    $rating = $row['rating'];
                    $service = htmlspecialchars($row['service_name']);
                    $comment = htmlspecialchars($row['comment']);
                    $created = $row['created_at']; 
                    $displayDate = date('F j, Y', strtotime($row['created_at']));
            ?>
            <div class="feedback-card"
                 data-id="<?= $row['feedback_id'] ?>"
                 data-customer="<?= htmlspecialchars($customer) ?>"
                 data-feedback="<?= $comment ?>"
                 data-rating="<?= $rating ?>"
                 data-service="<?= $service ?>"
                 data-date="<?= $created ?>"
                 data-responded="false"
                 data-response="">
                 
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="customer-avatar" style="width:40px;height:40px;font-size:1rem;"><?= $firstLetter ?></div>
                    <div>
                        <h6 class="mb-0"><?= $customer ?></h6>
                        <small class="text-muted"><?= $displayDate ?> | <?= $service ?></small>
                    </div>
                </div>

                <div class="feedback-rating mb-2">
                    <?php
                    for ($i = 1; $i <= 5; $i++) {
                        echo $i <= $rating
                            ? '<i class="fas fa-star star"></i>'
                            : '<i class="far fa-star star empty"></i>';
                    }
                    ?>
                </div>

                <p><?= $comment ?></p>

                <div class="d-flex gap-2 mt-2">
                    <button class="btn btn-sm btn-outline-primary" onclick="viewFeedback(<?= $row['feedback_id'] ?>)">View</button>
                    <button class="btn btn-sm btn-outline-success" onclick="respondToFeedback(<?= $row['feedback_id'] ?>)">Respond</button>
                </div>
            </div>
            <?php
                endwhile;
            else:
                echo '<div class="text-center text-muted py-4">No feedback found.</div>';
            endif;
            ?>
        </div>
    </div>
</div>

    <!-- View Feedback Modal -->
    <div class="modal-custom" id="viewModal">
        <div class="modal-content-custom">
            <div class="modal-header-custom">
                <h5><i class="fas fa-eye me-2"></i>Feedback Details</h5>
                <button class="modal-close" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body-custom" id="modalContent">
                <!-- Content will be dynamically loaded -->
            </div>
            <div class="modal-footer-custom">
                <button class="btn btn-secondary-custom btn-sm-custom" onclick="closeModal()">Close</button>
            </div>
        </div>
    </div>

    <!-- Response Modal -->
    <div class="modal-custom" id="responseModal">
        <div class="modal-content-custom">
            <div class="modal-header-custom">
                <h5><i class="fas fa-reply me-2"></i>Respond to Feedback</h5>
                <button class="modal-close" onclick="closeResponseModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body-custom">
                <div class="mb-3">
                    <label class="form-label">Customer:</label>
                    <p id="responseCustomerName" class="fw-bold"></p>
                </div>
                <div class="mb-3">
                    <label class="form-label">Original Feedback:</label>
                    <div class="feedback-content">
                        <p id="responseFeedbackText"></p>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Your Response:</label>
                    <textarea class="form-control" id="responseText" rows="4" placeholder="Type your response here..."></textarea>
                </div>
            </div>
            <div class="modal-footer-custom">
                <button class="btn btn-secondary-custom btn-sm-custom" onclick="closeResponseModal()">Cancel</button>
                <button class="btn btn-primary-custom btn-sm-custom" onclick="submitResponse()">
                    <i class="fas fa-paper-plane me-2"></i>Send Response
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentFilter = 'all';
        let currentSort = 'newest';

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            displayFeedback();
        });

        // Sidebar toggle
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        });
        
        // Display feedback
        function displayFeedback() {
            let filtered = filterData();
            let sorted = sortData(filtered);
            
            const feedbackList = document.getElementById('feedbackList');
            feedbackList.innerHTML = '';

            if (sorted.length === 0) {
                feedbackList.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h5>No feedback found</h5>
                        <p>There are no feedback entries matching your current filter.</p>
                    </div>
                `;
                return;
            }

            sorted.forEach(item => {
                const stars = generateStars(item.rating);
                const statusBadge = item.responded
                    ? '<span class="badge bg-info badge-custom"><i class="fas fa-check me-1"></i>Responded</span>'
                    : '<span class="badge bg-secondary badge-custom">No Response Yet</span>';
                
                const responseStatus = '';

                feedbackList.innerHTML += `
                    <div class="feedback-item" data-rating="${item.rating}">
                        <div class="feedback-header">
                            <div class="feedback-customer">
                                <div class="customer-avatar">${item.customer.charAt(0)}</div>
                                <div class="customer-info">
                                    <h6>${item.customer}</h6>
                                    <small><i class="fas fa-calendar me-1"></i>${formatDate(item.date)}</small>
                                </div>
                            </div>
                            <div class="feedback-rating">
                                ${stars}
                            </div>
                        </div>
                        
                        <div class="feedback-content">
                            <p>${item.feedback}</p>
                        </div>
                        
                        ${item.responded ? `
                            <div class="feedback-content" style="border-left-color: var(--light-blue);">
                                <p><strong><i class="fas fa-reply me-2"></i>Admin Response:</strong><br>${item.response}</p>
                            </div>
                        ` : ''}
                        
                        <div class="feedback-footer">
                            <div class="feedback-meta">
                                <span><i class="fas fa-tags"></i>${item.service}</span>
                                <span>${statusBadge}</span>
                            </div>
                            <div class="feedback-actions">
                                <button class="btn btn-sm btn-primary-custom btn-sm-custom" onclick="viewFeedback(${item.id})">
                                    <i class="fas fa-eye"></i>
                                </button>
                                ${!item.responded ? `
                                    <button class="btn btn-sm btn-success-custom btn-sm-custom" onclick="respondToFeedback(${item.id})">
                                        <i class="fas fa-reply"></i>
                                    </button>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                `;
            });
        }

        

        // Generate star rating
        function generateStars(rating) {
            let stars = '';
            for (let i = 1; i <= 5; i++) {
                if (i <= rating) {
                    stars += '<i class="fas fa-star star"></i>';
                } else {
                    stars += '<i class="far fa-star star empty"></i>';
                }
            }
            return stars;
        }

        // Format date
        function formatDate(dateString) {
            const date = new Date(dateString);
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return date.toLocaleDateString('en-US', options);
        }

        // Filter feedback
        function filterFeedback(filter) {
    document.querySelectorAll('.feedback-card').forEach(card => {
        const rating = parseInt(card.dataset.rating);
        if (filter === 'all' || rating == parseInt(filter)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}


        function filterData() {
    const cards = Array.from(document.querySelectorAll('.feedback-card'));
    let filteredCards;

    if (currentFilter === 'all') {
        filteredCards = cards;
    } else {
        const filterNum = parseInt(currentFilter);
        filteredCards = cards.filter(card => parseInt(card.dataset.rating) === filterNum);
    }

    return filteredCards;
}

function sortData(cards) {
    let sorted = [...cards];
    switch(currentSort) {
        case 'newest':
            sorted.sort((a, b) => new Date(b.dataset.date) - new Date(a.dataset.date));
            break;
        case 'oldest':
            sorted.sort((a, b) => new Date(a.dataset.date) - new Date(b.dataset.date));
            break;
        case 'highest':
            sorted.sort((a, b) => parseInt(b.dataset.rating) - parseInt(a.dataset.rating));
            break;
        case 'lowest':
            sorted.sort((a, b) => parseInt(a.dataset.rating) - parseInt(b.dataset.rating));
            break;
    }
    return sorted;
}

function displayFeedback() {
    const feedbackList = document.getElementById('feedbackList');
    const cards = filterData();
    const sortedCards = sortData(cards);

    feedbackList.innerHTML = '';
    if (sortedCards.length === 0) {
        feedbackList.innerHTML = `
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h5>No feedback found</h5>
                <p>There are no feedback entries matching your current filter.</p>
            </div>
        `;
        return;
    }

    sortedCards.forEach(card => feedbackList.appendChild(card));
}


        // Sort feedback
        function sortFeedback(sortType) {
            currentSort = sortType;
            displayFeedback();
        }

       

        // View feedback details
        function viewFeedback(id) {
            const feedback = feedbackData.find(item => item.id === id);
            if (!feedback) return;

            const modalContent = document.getElementById('modalContent');
            const stars = generateStars(feedback.rating);

            modalContent.innerHTML = `
                <div class="mb-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="customer-avatar" style="width: 60px; height: 60px; font-size: 1.5rem;">
                            ${feedback.customer.charAt(0)}
                        </div>
                        <div>
                            <h5 class="mb-1">${feedback.customer}</h5>
                            <div class="feedback-rating mb-2">${stars}</div>
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>${formatDate(feedback.date)} | 
                                <i class="fas fa-tags ms-2 me-1"></i>${feedback.service}
                            </small>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Feedback:</label>
                    <div class="feedback-content">
                        <p>${feedback.feedback}</p>
                    </div>
                </div>
                
                ${feedback.responded ? `
                    <div class="mb-3">
                        <label class="form-label">Your Response:</label>
                        <div class="feedback-content" style="border-left-color: var(--light-blue);">
                            <p>${feedback.response}</p>
                        </div>
                    </div>
                ` : ''}
                
                <div class="d-flex gap-2 flex-wrap">
                    ${feedback.responded ? '<span class="badge bg-info badge-custom"><i class="fas fa-check me-1"></i>Responded</span>' : '<span class="badge bg-secondary badge-custom">No Response Yet</span>'}
                </div>
            `;

            document.getElementById('viewModal').classList.add('show');
        }

        // Respond to feedback
        function respondToFeedback(id) {
            const feedback = feedbackData.find(item => item.id === id);
            if (!feedback) return;

            document.getElementById('responseCustomerName').textContent = feedback.customer;
            document.getElementById('responseFeedbackText').textContent = feedback.feedback;
            document.getElementById('responseText').value = '';
            document.getElementById('responseText').dataset.feedbackId = id;

            document.getElementById('responseModal').classList.add('show');
        }

        // Submit response
        function submitResponse() {
            const responseText = document.getElementById('responseText');
            const feedbackId = parseInt(responseText.dataset.feedbackId);
            
            if (!responseText.value.trim()) {
                alert('Please enter a response');
                return;
            }

            const feedback = feedbackData.find(item => item.id === feedbackId);
            if (feedback) {
                feedback.responded = true;
                feedback.response = responseText.value;
                
                closeResponseModal();
                displayFeedback();
                
                // Show success message
                alert('Response sent successfully!');
            }
        }

        // Mark as reviewed
        // Removed - all feedback is automatically reviewed

        // Close modals
        function closeModal() {
            document.getElementById('viewModal').classList.remove('show');
        }

        function closeResponseModal() {
            document.getElementById('responseModal').classList.remove('show');
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const viewModal = document.getElementById('viewModal');
            const responseModal = document.getElementById('responseModal');
            
            if (event.target === viewModal) {
                closeModal();
            }
            if (event.target === responseModal) {
                closeResponseModal();
            }
        }
    </script>
</body>
</html>