 <?php
    include('connect.php');
 ?>
 <div class="md:hidden fixed top-4 left-4 z-40">
        <button id="menuBtn" class="p-2 rounded-full bg-white shadow-lg text-blue-500">
            <i class="fas fa-bars text-xl"></i>
        </button>
    </div>

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar bg-white md:bg-transparent md:block md:w-64 md:fixed md:top-0 md:left-0 md:h-screen p-4 md:p-6">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center space-x-2">
                <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white">
                    <i class="fas fa-book text-xl"></i>
                </div>
                <h1 class="text-xl font-bold text-blue-600">SK F De Jesus</h1>
            </div>
            <button id="closeMenuBtn" class="md:hidden p-2 rounded-full bg-gray-100">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <nav class="mt-8">
            <ul class="space-y-2">
                <li>
                    <a href="home.php" class="nav-link active-nav flex items-center space-x-3 p-3 rounded-lg text-blue-600 font-medium">
                        <i class="fas fa-home w-6 text-center"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="books.php" class="nav-link flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:text-blue-600 font-medium">
                        <i class="fas fa-calendar-alt w-6 text-center"></i>
                        <span>Book Resources</span>
                    </a>
                </li>
                <li>
                    <a href="booking.php" class="nav-link flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:text-blue-600 font-medium">
                        <i class="fas fa-book-open w-6 text-center"></i>
                        <span>Borrow Books</span>
                    </a>
                </li>
                <li>
                    <a href="bookhistory.php" class="nav-link flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:text-blue-600 font-medium">
                        <i class="fas fa-history w-6 text-center"></i>
                        <span>My Bookings</span>
                    </a>
                </li>
                <li>
                    <a href="profile.php" class="nav-link flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:text-blue-600 font-medium">
                        <i class="fas fa-user w-6 text-center"></i>
                        <span>Profile</span>
                    </a>
                </li>
                <li>
                    <a href="pc.php" class="nav-link flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:text-blue-600 font-medium">
                        <i class="fas fa-user w-6 text-center"></i>
                        <span>PC Reservation</span>
                    </a>
                </li>
                <li class="pt-4 border-t border-gray-200">
                    <a href="login.php" class="nav-link flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:text-blue-600 font-medium">
                        <i class="fas fa-sign-out-alt w-6 text-center"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </nav>
        
        <div class="mt-auto pt-4 border-t border-gray-200 hidden md:block">
            <div class="text-sm text-gray-500">
                <p>© 2023 SK F De Jesus E-Library</p>
                <p class="mt-1">All rights reserved</p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="md:ml-64 p-4 md:p-8">
        <!-- Header -->
        <header class="flex justify-between items-center mb-8">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800">E-Library HOME</h1>
            <div class="flex items-center space-x-4">
                <div class="relative">
                </div>
                <div class="flex items-center space-x-2">
                </div>
            </div>
        </header>