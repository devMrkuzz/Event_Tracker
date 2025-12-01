<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login / Signup - Sorsogon State University</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom Styles -->
    <link rel="stylesheet" href="../styles/style.css">


    <!-- Add fade animation styles -->
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }

        .fade-in-scale {
            animation: fadeInScale 0.4s ease-out;
        }

        .slide-down {
            animation: slideDown 0.3s ease-out;
        }

        .modal-backdrop {
            animation: fadeIn 0.3s ease-out;
        }

        .modal-content {
            animation: fadeInScale 0.4s ease-out;
        }
    </style>
</head>

<body class="bg-gradient-to-b from-slate-50 to-slate-100">

    <!-- Navigation -->
    <nav id="navbar" class="fixed top-0 left-0 right-0 bg-[#800000] z-50 transition-shadow duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">

                <!-- Left -->
                <div class="hidden md:flex items-center flex-1">
                    <span class="text-lg font-bold text-white">
                        Sorsogon State University
                    </span>
                </div>

                <!-- Logo -->
                <div class="logo-container flex-1 flex justify-center md:flex-none">
                    <img src="../images/sorsu.png" alt="Logo" class="h-14 w-auto object-contain">
                </div>

                <!-- Right -->
                <div class="hidden md:flex items-center gap-8 flex-1 justify-end">
                    <a href="../index.php" class="nav-link text-white hover:text-slate-200 transition">Home</a>
                    <a href="../index.php#about" class="nav-link text-white hover:text-slate-200 transition">About</a>
                    <a href="../index.php#features" class="nav-link text-white hover:text-slate-200 transition">Features</a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center">
                    <button id="menuBtn" class="text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>

            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="mobile-menu md:hidden border-t border-slate-200 bg-white">
                <div class="px-4 py-4 space-y-3">
                    <span class="block text-sm font-bold text-maroon mb-4">Sorsogon State University</span>

                    <a href="index.php" class="block text-slate-700 hover:text-maroon font-medium">Home</a>
                    <a href="index.php#about" class="block text-slate-700 hover:text-maroon font-medium">About</a>
                    <a href="index.php#features" class="block text-slate-700 hover:text-maroon font-medium">Features</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-32 pb-20">
        <div class="max-w-6xl mx-auto px-4">

            <!-- Role Selection Screen -->
            <div id="roleSelectionScreen" class="block fade-in">
                <!-- Header -->
                <div class="text-center mb-12">
                    <h1 class="text-4xl font-bold text-slate-900 mb-2">Select Your Role</h1>
                    <p class="text-lg text-slate-600">Choose your account type to continue</p>
                </div>

                <!-- Role Cards -->
                <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">

                    <!-- Admin Card -->
                    <div class="fade-in bg-white rounded-xl shadow-lg p-8 hover:shadow-2xl hover:scale-105 transition-all duration-300 cursor-pointer" onclick="selectRole('admin')">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="bg-[#800000] rounded-full p-3">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <h2 class="text-2xl font-bold text-slate-900">Admin</h2>
                        </div>

                        <p class="text-slate-600 mb-6">Manage the university system with full administrative privileges</p>

                        <!-- Admin Capabilities -->
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-slate-700">Create, Read, Update & Delete (CRUD) Operations</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-slate-700">Manage User Accounts & Permissions</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-slate-700">View System Analytics & Reports</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-slate-700">Manage Events & Announcements</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-slate-700">Generate System Backups</span>
                            </div>
                        </div>

                        <button class="w-full mt-8 px-6 py-3 bg-[#800000] text-white font-semibold rounded-lg hover:bg-[#5e0000] transition">
                            Continue as Admin
                        </button>
                    </div>

                    <!-- Student Card -->
                    <div class="fade-in bg-white rounded-xl shadow-lg p-8 hover:shadow-2xl hover:scale-105 transition-all duration-300 cursor-pointer" onclick="selectRole('student')">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="bg-blue-600 rounded-full p-3">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C6.5 6.253 2 10.998 2 17.001c0 5.591 3.824 10.29 9 11.622m0-13c5.5 0 10 4.745 10 10.999 0 5.591-3.824 10.29-9 11.622m0-13v13m9-11.622c.78.159 1.54.406 2.268.766M3.732 17.768c.78.159 1.54.406 2.268.766"></path>
                                </svg>
                            </div>
                            <h2 class="text-2xl font-bold text-slate-900">Student</h2>
                        </div>

                        <p class="text-slate-600 mb-6">Access student portal for academic and campus information</p>

                        <!-- Student Capabilities -->
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-slate-700">Update Personal Profile</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-slate-700">View & Register for Events</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-slate-700">View Event Details & Schedule</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-slate-700">Access Campus Announcements</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-slate-700">Download Certificate of Participation</span>
                            </div>
                        </div>

                        <button class="w-full mt-8 px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                            Continue as Student
                        </button>
                    </div>

                </div>
            </div>

            <!-- Admin Login Form (Hidden by default) -->
            <div id="adminLoginScreen" class="hidden max-w-md mx-auto fade-in">
                <button onclick="backToRoleSelection()" class="mb-6 text-[#800000] hover:text-[#5e0000] font-semibold flex items-center gap-2 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Back to Role Selection
                </button>

                <div class="bg-white rounded-xl shadow-lg p-8">

                    <h2 class="text-2xl font-bold text-slate-900 mb-2">Admin Login</h2>
                    <p class="text-slate-600 mb-6">Sign in with your admin credentials</p>

                    <form id="adminLoginForm" class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Email Address</label>
                            <input type="email" id="adminEmail" required class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:border-[#800000] focus:ring-2 focus:ring-[#800000] focus:ring-opacity-20 transition outline-none" placeholder="admin@sorsu.edu.ph">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Password</label>
                            <input type="password" id="adminPassword" required class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:border-[#800000] focus:ring-2 focus:ring-[#800000] focus:ring-opacity-20 transition outline-none" placeholder="••••••••">
                        </div>

                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 rounded border-slate-300">
                                <span class="text-sm text-slate-600">Remember me</span>
                            </label>
                            <a href="#" class="text-sm text-[#800000] hover:text-[#5e0000] font-medium transition">Forgot password?</a>
                        </div>

                        <button type="submit" class="w-full px-6 py-2 bg-[#800000] text-white rounded-lg font-semibold hover:bg-[#5e0000] transition">
                            Login as Admin
                        </button>
                    </form>

                    <p class="text-center text-slate-600 text-sm mt-6">Demo Credentials: admin@sorsu.edu.ph / admin1907</p>
                </div>
            </div>

            <!-- Student Login Form (Hidden by default) -->
            <div id="studentLoginScreen" class="hidden max-w-md mx-auto fade-in">
                <button onclick="backToRoleSelection()" class="mb-6 text-blue-600 hover:text-blue-700 font-semibold flex items-center gap-2 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Back to Role Selection
                </button>

                <div class="bg-white rounded-xl shadow-lg p-8">
                    <h2 class="text-2xl font-bold text-slate-900 mb-2">Student Login</h2>
                    <p class="text-slate-600 mb-6">Sign in with your student account</p>

                    <!-- Tabs -->
                    <div class="flex gap-4 mb-8 border-b border-slate-200">
                        <button class="tab-btn-student active pb-3 font-semibold text-blue-600 border-b-2 border-blue-600 transition" onclick="switchStudentTab('login', event)">
                            Login
                        </button>
                        <button class="tab-btn-student pb-3 font-semibold text-slate-500 border-b-2 border-transparent transition hover:text-slate-700" onclick="switchStudentTab('signup', event)">
                            Signup
                        </button>
                    </div>

                    <!-- Student Login Form -->
                    <form action="student_login.php" method="POST" id="studentLoginForm" class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Email Address</label>
                            <input type="email" name="email" required class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:border-blue-600 focus:ring-2 focus:ring-blue-600 focus:ring-opacity-20 transition outline-none" placeholder="you@example.com">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Password</label>
                            <input type="password" name="password" required class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:border-blue-600 focus:ring-2 focus:ring-blue-600 focus:ring-opacity-20 transition outline-none" placeholder="••••••••">
                        </div>

                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 rounded border-slate-300">
                                <span class="text-sm text-slate-600">Remember me</span>
                            </label>
                            <a href="#" class="text-sm text-blue-600 hover:text-blue-700 font-medium transition">Forgot password?</a>
                        </div>

                        <button type="submit" class="w-full px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">
                            Login
                        </button>
                    </form>

                    <!-- Student Signup Form (Hidden) -->
                    <form id="studentSignupForm" class="space-y-6 hidden">

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Full Name</label>
                            <input type="text" name="fullname" required
                                class="w-full px-4 py-2 rounded-lg border border-slate-300 
            focus:border-blue-600 focus:ring-2 focus:ring-blue-600 
            focus:ring-opacity-20 transition outline-none"
                                placeholder="John Doe">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Email Address</label>
                            <input type="email" name="email" required
                                class="w-full px-4 py-2 rounded-lg border border-slate-300 
            focus:border-blue-600 focus:ring-2 focus:ring-blue-600 
            focus:ring-opacity-20 transition outline-none"
                                placeholder="you@example.com">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Student ID</label>
                            <input type="text" name="student_id" required
                                class="w-full px-4 py-2 rounded-lg border border-slate-300 
            focus:border-blue-600 focus:ring-2 focus:ring-blue-600 
            focus:ring-opacity-20 transition outline-none"
                                placeholder="2024-001">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Password</label>
                            <input type="password" name="password" required
                                class="w-full px-4 py-2 rounded-lg border border-slate-300 
            focus:border-blue-600 focus:ring-2 focus:ring-blue-600 
            focus:ring-opacity-20 transition outline-none"
                                placeholder="••••••••">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Confirm Password</label>
                            <input type="password" name="confirm_password" required
                                class="w-full px-4 py-2 rounded-lg border border-slate-300 
            focus:border-blue-600 focus:ring-2 focus:ring-blue-600 
            focus:ring-opacity-20 transition outline-none"
                                placeholder="••••••••">
                        </div>

                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" required class="w-4 h-4 rounded border-slate-300">
                            <span class="text-sm text-slate-600">I agree to the <a href="#" class="text-blue-600 font-medium">Terms of Service</a></span>
                        </label>

                        <button type="submit" class="w-full px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">
                            Create Account
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </main>

    <!-- Modal for success/error messages -->
    <div id="modal" class="hidden fixed inset-0 bg-black bg-opacity-50 modal-backdrop z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-2xl max-w-md w-full modal-content">
            <div id="modalContent" class="p-8">
                <div id="modalIcon" class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4"></div>
                <h3 id="modalTitle" class="text-xl font-bold text-center text-slate-900 mb-2"></h3>
                <p id="modalMessage" class="text-center text-slate-600 mb-6"></p>
                <button onclick="closeModal()" class="w-full px-4 py-2 bg-[#800000] text-white rounded-lg font-semibold hover:bg-[#5e0000] transition">
                    OK
                </button>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="../authentication/auth.js"></script>
</body>

</html>