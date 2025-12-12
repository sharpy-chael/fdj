<?php
    include('connect.php');
    $count_result = $conn->query("SELECT COUNT(*) AS total FROM booklist");
    $count_row = $count_result->fetch_assoc();
    $total_books = $count_row['total'];
    // Count total borrowed books
    $borrowed_result = $conn->query("SELECT COUNT(*) AS borrowed FROM bookings");
    $borrowed_row = $borrowed_result->fetch_assoc();
    $total_borrowed = $borrowed_row['borrowed'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SK F De Jesus E-Library Scheduling System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #3b82f6;
            --secondary: #10b981;
            --accent: #f59e0b;
            --dark: #1e293b;
            --light: #f8fafc;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f1f5f9;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 1rem;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .resource-card {
            transition: all 0.3s ease;
        }
        
        .resource-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .nav-link {
            position: relative;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--primary);
            transition: width 0.3s ease;
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        .active-nav::after {
            width: 100%;
        }
        
        .calendar-day {
            transition: all 0.2s ease;
        }
        
        .calendar-day:hover {
            background-color: var(--primary);
            color: white;
        }
        
        .selected-day {
            background-color: var(--primary);
            color: white;
        }
        
        .time-slot {
            transition: all 0.2s ease;
        }
        
        .time-slot:hover {
            background-color: var(--primary);
            color: white;
        }
        
        .selected-slot {
            background-color: var(--primary);
            color: white;
        }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background-color: #ef4444;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
        }
        
        .sidebar {
            transition: all 0.3s ease;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: -100%;
                width: 80%;
                height: 100vh;
                z-index: 50;
                background-color: white;
            }
            
            .sidebar.open {
                left: 0;
            }
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Mobile Menu Button -->
   <?php
        include ('header.php');
   ?>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="glass-card p-6 rounded-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500">Total Books</p>
                        <p>We have </p>
                        <h3 class="text-3xl font-bold text-blue-600"><?php echo $total_books; ?> Books</h3> 
                    </div>
                    <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                        <i class="fa-solid fa-book-open text-blue-600 text-xl"></i>
                    </div>
                    
                </div>
            </div>
            <div class="glass-card p-6 rounded-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500">Borrowed</p>
                        <h3 class="text-3xl font-bold text-green-600"><?php echo $total_borrowed; ?></h3>
                        <p>out of <?php echo $total_books; ?> books were borrowed</p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center">
                        <i class="fa-solid fa-box-archive text-green-600 text-xl "></i>
                    </div>
                    
                </div>
            </div>
            <div class="glass-card p-6 rounded-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500">Satisfying Rate</p>
                        <h3 class="text-3xl font-bold text-orange-600">8%</h3><p>out of 100% were satisfied</p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-orange-100 flex items-center justify-center">
                    <i class="fa-solid fa-face-smile text-orange-600 text-xl"></i>
                    </div>
                </div>        
            </div>