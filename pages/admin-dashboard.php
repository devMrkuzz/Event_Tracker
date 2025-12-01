<?php
// db_connect.php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_tracker";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* -----------------------------
   TOTAL STUDENTS
------------------------------ */
$total_students = 0;
$q1 = $conn->query("SELECT COUNT(*) AS total FROM students");
if ($q1) {
    $total_students = $q1->fetch_assoc()['total'];
}

/* -----------------------------
   STUDENTS ATTENDED TODAY  
   attendance table does NOT HAVE student_id, attendance_date
   So we count using created_at DATE
------------------------------ */
$today = date('Y-m-d');
$attended_today = 0;

$q2 = $conn->query("
    SELECT COUNT(DISTINCT student_email) AS total 
    FROM attendance 
    WHERE DATE(created_at) = '$today'
");
if ($q2) {
    $attended_today = $q2->fetch_assoc()['total'];
}

/* -----------------------------
   TOTAL EVENTS
------------------------------ */
$total_events = 0;
$q3 = $conn->query("SELECT COUNT(*) AS total FROM events");
if ($q3) {
    $total_events = $q3->fetch_assoc()['total'];
}

/* -----------------------------
   UPCOMING EVENTS (event_date >= TODAY)
------------------------------ */
$upcoming_events = 0;
$q4 = $conn->query("SELECT COUNT(*) AS total FROM events WHERE event_date >= CURDATE()");
if ($q4) {
    $upcoming_events = $q4->fetch_assoc()['total'];
}

/* -----------------------------
   RECENT EVENTS + attendee count
------------------------------ */
$recent_events = $conn->query("
    SELECT e.*, COUNT(a.student_email) AS attendees
    FROM events e
    LEFT JOIN attendance a ON e.id = a.event_id
    GROUP BY e.id
    ORDER BY e.event_date DESC
    LIMIT 5
");

/* -----------------------------
   UPCOMING THIS WEEK
------------------------------ */
$weekly_events = $conn->query("
    SELECT * 
    FROM events
    WHERE YEARWEEK(event_date, 1) = YEARWEEK(CURDATE(), 1)
    ORDER BY event_date ASC
");
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Event Tracker - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50">
    <div class="flex h-screen bg-gray-100">
        <!-- Left Sidebar -->
        <aside class="w-64 bg-[#800000] shadow-lg">
            <div class="p-6">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-lg">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h1 class="text-xl font-bold text-white">EventTrack</h1>
                </div>
            </div>
            <nav class="space-y-2 px-4">
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg bg-blue-50 text-[#800000] font-medium transition">
                    <i class="fas fa-th-large w-5"></i>
                    <span>Dashboard</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white hover:bg-white hover:text-[#800000] transition">
                    <i class="fas fa-calendar-alt w-5"></i>
                    <span>Events</span>
                </a>

                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 text-white hover:bg-white hover:text-[#800000] transition">
                    <i class="fas fa-clipboard-list w-5"></i>
                    <span>Attendance</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 text-white hover:bg-white hover:text-[#800000] transition">
                    <i class="fas fa-users w-5"></i>
                    <span>Students</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white hover:bg-white hover:text-[#800000] transition">
                    <i class="fas fa-cog w-5"></i>
                    <span>Settings</span>
                </a>
            </nav>
            <div class="absolute bottom-6 left-4 right-4">
                <a href="../authentication/user.php" class="w-32 flex items-center gap-3 px-4 py-3 rounded-lg text-white hover:bg-white hover:text-[#800000] transition border border-gray-200">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span>Logout</span>
                </a>
            </div>

        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="bg-[#800000] shadow-sm">
                <div class="flex items-center justify-between px-8 py-4">
                    <div>
                        <h2 class="text-2xl font-bold text-white">Dashboard</h2>
                        <p class="text-sm text-white">Welcome back, Admin</p>
                    </div>
                    <div class="flex items-center gap-6">
                        <button class="relative text-white hover:text-gray-800 transition">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="absolute top-0 right-0 w-2.5 h-2.5 bg-red-500 rounded-full"></span>
                        </button>
                        <div class="flex items-center gap-3 pl-6 border-l border-gray-200">
                            <div class="text-right">
                                <p class="text-sm font-medium text-white">Admin</p>
                                <p class="text-xs text-white">Administrator</p>
                            </div>
                            <img src="../images/admin.png" alt="Admin" class="w-10 h-10 rounded-full">
                        </div>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-auto">
                <div class="p-8">
                    <!-- Stat Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <!-- Total Events -->
                        <div class="bg-[#800000] rounded-lg shadow-sm p-6 group hover:bg-white transition">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-white text-sm font-medium group-hover:text-gray-800">Total Events</p>
                                    <p class="text-3xl font-bold text-white mt-2 group-hover:text-gray-800"><?= $total_events; ?></p>
                                </div>
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-calendar-alt text-blue-600 text-xl"></i>
                                </div>
                            </div>
                        </div>


                        <!-- Upcoming Events -->
                        <div class="bg-[#800000] rounded-lg shadow-sm p-6 group hover:bg-white transition">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-white text-sm font-medium group-hover:text-gray-800">Upcoming Events</p>
                                    <p class="text-3xl font-bold text-white group-hover:text-gray-800 mt-2"><?= $upcoming_events; ?></p>
                                </div>
                                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-clock text-purple-600 text-xl"></i>
                                </div>
                            </div>
                            <p class="text-xs text-white group-hover:text-green-600 mt-4">This month</p>
                        </div>

                        <!-- Students Attended Today -->
                        <div class="bg-[#800000] rounded-lg shadow-sm p-6 group hover:bg-white  transition">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-white text-sm group-hover:text-gray-800 font-medium">Students Attended Today</p>
                                    <p class="text-3xl font-bold text-white  group-hover:text-gray-800 mt-2"><?= $attended_today; ?></p>
                                </div>
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                                </div>
                            </div>
                            <p class="text-xs text-white group-hover:text-green-600 mt-4">Attendance rate</p>
                        </div>

                        <!-- Total Students -->
                        <div class="bg-[#800000] rounded-lg shadow-sm p-6 group hover:bg-white transition">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-white group-hover:text-gray-800 text-sm font-medium">Total Students</p>
                                    <p class="text-3xl font-bold text-white group-hover:text-gray-800 mt-2"><?= $total_students; ?></p>
                                </div>
                                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-users text-orange-600 text-xl"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Events Table -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <div class="lg:col-span-2 bg-white rounded-lg shadow-sm">
                            <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                                <h3 class="text-lg font-bold text-gray-800">Recent Events</h3>

                                <!-- Create Event Button -->
                                <button onclick="openModal()"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                                    <i class="fas fa-plus mr-2"></i>Create Event
                                </button>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead>
                                        <tr class="border-b border-gray-200 bg-gray-50">
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700">Title</th>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700">Where</th>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700">When</th>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700">Status</th>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700">Attendees</th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-gray-200">
                                        <?php
                                        if (!$recent_events) {
                                            die("Query Error: " . $conn->error);
                                        }
                                        ?>

                                        <?php while ($event = $recent_events->fetch_assoc()): ?>
                                            <tr class="hover:bg-gray-50 transition">
                                                <td class="px-6 py-4 text-sm font-medium text-gray-800"><?= $event['title']; ?></td>
                                                <td class="px-6 py-4 text-sm text-gray-600"><?= $event['location']; ?></td>
                                                <td class="px-6 py-4 text-sm text-gray-600"><?= date('M d, Y', strtotime($event['event_date'])); ?></td>

                                                <td class="px-6 py-4">
                                                    <?php
                                                    $status_class = 'bg-gray-100 text-gray-700';
                                                    if ($event['status'] == 'Active') $status_class = 'bg-green-100 text-green-700';
                                                    elseif ($event['status'] == 'Upcoming') $status_class = 'bg-yellow-100 text-yellow-700';
                                                    elseif ($event['status'] == 'Completed') $status_class = 'bg-gray-100 text-gray-700';
                                                    ?>
                                                    <span class="inline-block <?= $status_class ?> text-xs px-3 py-1 rounded-full font-medium">
                                                        <?= $event['status']; ?>
                                                    </span>
                                                </td>

                                                <td class="px-6 py-4 text-sm font-medium text-gray-800"><?= $event['attendees']; ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">Upcoming This Week</h3>

                            <?php if ($weekly_events && $weekly_events->num_rows > 0): ?>
                                <ul class="text-sm text-gray-600 space-y-2">
                                    <?php while ($row = $weekly_events->fetch_assoc()): ?>
                                        <li>
                                            <span class="font-semibold"><?= date('D, M d', strtotime($row['event_date'])); ?>:</span>
                                            <?= htmlspecialchars($row['title']); ?>
                                        </li>
                                    <?php endwhile; ?>
                                </ul>
                            <?php else: ?>
                                <p class="text-sm text-gray-600">No events scheduled for this week.</p>
                            <?php endif; ?>
                        </div>


                    </div>

                </div>
            </div>

            <!-- Modal -->
            <div id="createEventModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden" style="z-index: 50;">
                <div class="bg-white w-full max-w-lg rounded-lg shadow-lg p-6 transform transition-all duration-300" id="modalContent">
                    <h2 class="text-xl font-bold mb-4 text-gray-800">Create New Event</h2>
                    <form action="../includes/create-event.php" method="POST" id="eventForm">



                        <div class="mb-4">
                            <label class="text-sm font-medium text-gray-700">Event Title</label>
                            <input type="text" name="title" required
                                class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring focus:ring-blue-300">
                        </div>

                        <div class="mb-4">
                            <label class="text-sm font-medium text-gray-700">Location</label>
                            <input type="text" name="location" required
                                class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring focus:ring-blue-300">
                        </div>

                        <div class="mb-4">
                            <label class="text-sm font-medium text-gray-700">Event Date</label>
                            <input type="date" name="event_date" required
                                class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring focus:ring-blue-300">
                        </div>

                        <div class="mb-4">
                            <label class="text-sm font-medium text-gray-700">Status</label>
                            <select name="status" class="w-full border rounded-lg px-3 py-2 mt-1">
                                <option value="Upcoming">Upcoming</option>
                                <option value="Active">Active</option>
                                <option value="Completed">Completed</option>
                            </select>
                        </div>

                        <div class="flex justify-end gap-3">
                            <button type="button" onclick="closeModal()"
                                class="px-4 py-2 border rounded-lg text-gray-700 hover:bg-gray-100 transition-colors">Cancel</button>

                            <button type="submit" name="create_event"
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">Save</button>
                        </div>
                    </form>
                </div>
            </div>

            <style>
                /* Animation keyframes for smooth modal interactions */
                @keyframes modalBackdropIn {
                    from {
                        opacity: 0;
                    }

                    to {
                        opacity: 1;
                    }
                }

                @keyframes modalBackdropOut {
                    from {
                        opacity: 1;
                    }

                    to {
                        opacity: 0;
                    }
                }

                @keyframes modalContentIn {
                    from {
                        opacity: 0;
                        transform: scale(0.95) translateY(-20px);
                    }

                    to {
                        opacity: 1;
                        transform: scale(1) translateY(0);
                    }
                }

                @keyframes modalContentOut {
                    from {
                        opacity: 1;
                        transform: scale(1) translateY(0);
                    }

                    to {
                        opacity: 0;
                        transform: scale(0.95) translateY(-20px);
                    }
                }

                .modal-backdrop-in {
                    animation: modalBackdropIn 0.3s ease-out forwards;
                }

                .modal-backdrop-out {
                    animation: modalBackdropOut 0.3s ease-out forwards;
                }

                .modal-content-in {
                    animation: modalContentIn 0.3s ease-out forwards;
                }

                .modal-content-out {
                    animation: modalContentOut 0.3s ease-out forwards;
                }
            </style>

            <script>
                function openModal() {
                    const modal = document.getElementById("createEventModal");
                    const modalContent = document.getElementById("modalContent");

                    modal.classList.remove("hidden");
                    modal.classList.add("modal-backdrop-in");
                    modalContent.classList.add("modal-content-in");
                }

                function closeModal() {
                    const modal = document.getElementById("createEventModal");
                    const modalContent = document.getElementById("modalContent");

                    modal.classList.add("modal-backdrop-out");
                    modalContent.classList.add("modal-content-out");

                    setTimeout(() => {
                        modal.classList.add("hidden");
                        modal.classList.remove("modal-backdrop-in", "modal-backdrop-out");
                        modalContent.classList.remove("modal-content-in", "modal-content-out");
                    }, 300);
                }
            </script>
</body>

</html>

</html>