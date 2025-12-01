<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sorsogon State University</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- AOS Animations -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="styles/style.css">
</head>

<body class="bg-gradient-to-b from-slate-50 to-slate-100">

    <!-- Navigation -->
    <nav id="navbar" class="fixed top-0 left-0 right-0 bg-[#800000] z-50 transition-shadow duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">

                <div class="hidden md:flex items-center flex-1">
                    <span class="text-lg font-bold text-white">
                        Sorsogon State University
                    </span>
                </div>

                <div class="logo-container flex-1 flex justify-center md:flex-none">
                    <img
                        src="images/sorsu.png"
                        alt="Logo"
                        class="h-14 w-auto object-contain cursor-pointer"
                        id="scrollToTopLogo">
                </div>


                <!-- Right -->
                <div class="hidden md:flex items-center gap-8 flex-1 justify-end">
                    <a href="#about" class="nav-link text-white hover:text-slate-200 transition">About</a>
                    <a href="#features" class="nav-link text-white hover:text-slate-200 transition">Features</a>

                    <a href="authentication/user.php" class="btn-primary px-6 py-2 rounded-lg text-white font-semibold">
                        Login
                    </a>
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

                    <a href="#about" class="block text-slate-700 hover:text-maroon font-medium">About</a>
                    <a href="#features" class="block text-slate-700 hover:text-maroon font-medium">Features</a>

                    <a href="authentication/user.php" class="btn-primary block w-full px-6 py-2 rounded-lg text-white font-semibold mt-4 text-center">
                        Login
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main class="pt-24">

        <!-- Hero Section -->
        <section class="px-4 sm:px-6 lg:px-8 py-20 max-w-7xl mx-auto">
            <div class="text-center max-w-3xl mx-auto">

                <h1 data-aos="fade-up" class="text-5xl md:text-6xl font-bold text-slate-900 mb-6 leading-tight">
                    Welcome to <span class="text-maroon">Sorsogon State University</span>
                </h1>

                <p data-aos="fade-up" data-aos-delay="200" class="text-xl text-slate-600 mb-8">
                    Connecting Sorsogon State University students to meaningful events,
                    opportunities, and learning experiences.
                </p>

            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="px-4 sm:px-6 lg:px-8 py-20 max-w-7xl mx-auto">

            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-4xl md:text-5xl font-bold mb-4 text-[#800000]">
                    About This Project
                </h2>

                <p class="text-xl text-slate-600 max-w-2xl mx-auto">
                    This Student Attendance and Event Management System modernizes how schools track student data, attendance, and events.
                </p>
            </div>

            <!-- About Grid -->
            <div class="grid md:grid-cols-2 gap-12 items-center mb-16">

                <div data-aos="fade-right">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4 text-[#800000]">The Project Aims to Provide</h3>
                    <p class="text-slate-600 mb-4">
                        A streamlined and reliable system for attendance tracking, student profile management, and event coordination.
                    </p>
                    <p class="text-slate-600 mb-6">
                        Designed for both students and admins, the system ensures accuracy, efficiency, and accessibility.
                    </p>
                </div>

                <div data-aos="fade-left"
                    class="bg-gradient-to-br from-blue-100 to-blue-50 rounded-xl p-8 flex items-center justify-center min-h-80">
                    <div class="text-center">
                        <svg class="w-24 h-24 text-blue-400 mx-auto mb-4" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        <p class="text-blue-600 font-medium">System Overview</p>
                    </div>
                </div>

            </div>

            <!-- Core Values -->
            <div data-aos="fade-up" class="bg-white rounded-xl p-8 border border-slate-200 mb-16">
                <h3 class="text-2xl font-bold text-center mb-8 text-[#800000]">Our Core System Values</h3>

                <div class="grid md:grid-cols-4 gap-6">

                    <!-- Accuracy -->
                    <div data-aos="zoom-in" data-aos-delay="100" class="text-center">
                        <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h4 class="font-bold mb-2">Accuracy</h4>
                        <p class="text-sm text-slate-600">Reliable attendance tracking.</p>
                    </div>

                    <!-- Efficiency -->
                    <div data-aos="zoom-in" data-aos-delay="200" class="text-center">
                        <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 3h6l3 7h9l-3 6H9l-3 6" />
                            </svg>
                        </div>
                        <h4 class="font-bold mb-2">Efficiency</h4>
                        <p class="text-sm text-slate-600">Faster, automated workflows.</p>
                    </div>

                    <!-- Transparency -->
                    <div data-aos="zoom-in" data-aos-delay="300" class="text-center">
                        <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2" />
                            </svg>
                        </div>
                        <h4 class="font-bold mb-2">Transparency</h4>
                        <p class="text-sm text-slate-600">Clear and visible records.</p>
                    </div>

                    <!-- Accessibility -->
                    <div data-aos="zoom-in" data-aos-delay="400" class="text-center">
                        <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                        </div>
                        <h4 class="font-bold mb-2">Accessibility</h4>
                        <p class="text-sm text-slate-600">Easy access anywhere.</p>
                    </div>

                </div>
            </div>

            <!-- Statistics -->
            <div class="bg-[#800000] rounded-xl p-8 text-white" data-aos="fade-up">
                <div class="grid md:grid-cols-4 gap-8 text-center">

                    <div data-aos="fade-up" data-aos-delay="100" class="hover:scale-105 transition">
                        <div class="text-4xl font-bold mb-2">15,000+</div>
                        <p class="text-blue-100">Students Enrolled</p>
                    </div>

                    <div data-aos="fade-up" data-aos-delay="200" class="hover:scale-105 transition">
                        <div class="text-4xl font-bold mb-2">500+</div>
                        <p class="text-blue-100">Faculty Members</p>
                    </div>

                    <div data-aos="fade-up" data-aos-delay="300" class="hover:scale-105 transition">
                        <div class="text-4xl font-bold mb-2">150+</div>
                        <p class="text-blue-100">Programs</p>
                    </div>

                    <div data-aos="fade-up" data-aos-delay="400" class="hover:scale-105 transition">
                        <div class="text-4xl font-bold mb-2">40+</div>
                        <p class="text-blue-100">Years of Excellence</p>
                    </div>

                </div>
            </div>

        </section>

        <!-- Features Section -->
        <section id="features" class="px-4 sm:px-6 lg:px-8 py-16 max-w-7xl mx-auto">
            <div class="grid md:grid-cols-3 gap-8">

                <!-- Feature 1 -->
                <div data-aos="fade-up" data-aos-delay="100"
                    class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 11a3 3 0 100-6 3 3 0 000 6zm0 2c-2.33 0-7 1.167-7 3.5V19h14v-2.5c0-2.333-4.67-3.5-7-3.5z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Student Login</h3>
                    <p class="text-slate-600">Secure login and registration for students.</p>
                </div>

                <!-- Feature 2 -->
                <div data-aos="fade-up" data-aos-delay="200"
                    class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v16m8-8H4"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Attendance Tracking</h3>
                    <p class="text-slate-600">Automated logs for time-in and time-out.</p>
                </div>

                <!-- Feature 3 -->
                <div data-aos="fade-up" data-aos-delay="300"
                    class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10m-9 4h6"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Event Management</h3>
                    <p class="text-slate-600">Admin tools for event creation and monitoring.</p>
                </div>

            </div>
        </section>

    </main>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="script.js"></script>

</html>