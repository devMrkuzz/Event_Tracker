<?php
// Make sure the path to connection.php is correct
require_once "../includes/connection.php";

// Fetch events ordered by event_date descending
$sql = "SELECT * FROM events ORDER BY event_date DESC";
$result = mysqli_query($conn, $sql);

if ($result) {
  $events = mysqli_fetch_all($result, MYSQLI_ASSOC);
} else {
  die("Query failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Dashboard - Events</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background-color: #f5f7fa;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    }

    .modal-hidden {
      display: none;
    }

    .modal-visible {
      display: flex;
    }

    .event-card {
      transition: box-shadow 0.2s ease;
    }

    .event-card:hover {
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .status-badge {
      display: inline-block;
      font-size: 0.75rem;
      font-weight: 600;
      padding: 0.375rem 0.75rem;
      border-radius: 9999px;
    }

    .status-upcoming {
      background-color: #dbeafe;
      color: #1e40af;
    }

    .status-ongoing {
      background-color: #dcfce7;
      color: #166534;
    }

    .status-done {
      background-color: #f3f4f6;
      color: #374151;
    }
  </style>
</head>

<body>
  <!-- NAVBAR -->
  <nav class="bg-[#800000] border-b border-gray-200 sticky top-0 z-50">
    <div class="max-w-2xl mx-auto px-4 py-3 flex items-center justify-between">
      <div class="flex items-center gap-2">
        <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-sm">
          SSU
        </div>
        <span class="font-bold text-white">EventsFeed</span>
      </div>

      <div class="flex items-center gap-6">
        <a href="#" class="text-white hover:text-gray-900 text-sm font-medium">Events</a>
        <a href="#" class="text-white hover:text-gray-900 text-sm font-medium">My Attendance</a>

        <div class="relative">
          <button class="flex items-center gap-2 text-gray-600 hover:text-gray-900" onclick="toggleUserMenu()">
            <div class="w-8 h-8 bg-gray-300 rounded-full"></div>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
          </button>

          <div id="userMenu" class="modal-hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200">
            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 border-b border-gray-200">Profile</a>
            <a href="../authentication/user.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Logout</a>
          </div>

        </div>
      </div>
    </div>
  </nav>

  <!-- MAIN FEED -->
  <main class="max-w-2xl mx-auto px-4 py-6">
    <?php

    $hasEvents = isset($events) && count($events) > 0;
    ?>
    <?php if ($hasEvents): ?>
      <?php foreach ($events as $event): ?>
        <!-- EVENT CARD -->
        <div class="event-card bg-white rounded-lg border border-gray-200 mb-4 overflow-hidden">
          <!-- Card Header -->
          <div class="px-4 py-3 border-b border-gray-100">
            <div class="flex items-start justify-between">
              <div>
                <h3 class="text-lg font-bold text-gray-900">
                  <?= htmlspecialchars($event['title']) ?>
                </h3>
                <p class="text-sm text-gray-600 mt-1">
                  Organized by <span class="font-semibold"><?= htmlspecialchars($event['organizer'] ?? 'Event Organizer') ?></span>
                </p>
              </div>
              <div class="status-badge status-<?= strtolower($event['status'] ?? 'upcoming') ?>">
                <?= ucfirst($event['status'] ?? 'Upcoming') ?>
              </div>
            </div>
          </div>
          <!-- Card Body -->
          <div class="px-4 py-4 space-y-4">
            <p class="text-gray-700 text-sm leading-relaxed">
              <?= htmlspecialchars($event['description'] ?? 'No description available.') ?>
            </p>

            <!-- Event Details Grid -->
            <div class="grid grid-cols-2 gap-3 py-3 border-t border-b border-gray-100">
              <!-- Date -->
              <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <div>
                  <p class="text-xs text-gray-500">Date</p>
                  <p class="text-sm font-semibold text-gray-900">
                    <?= htmlspecialchars($event['event_date'] ?? 'TBA') ?>
                  </p>
                </div>
              </div>
              <p class="participants-count text-sm font-semibold text-gray-900">
                <?= htmlspecialchars($event['participants'] ?? 0) ?>
              </p>
              <!-- Time -->
              <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                  <p class="text-xs text-gray-500">Time</p>
                  <p class="text-sm font-semibold text-gray-900">
                    <?= htmlspecialchars($event['start_time'] ?? 'TBA') ?> - <?= htmlspecialchars($event['end_time'] ?? 'TBA') ?>
                  </p>
                </div>
              </div>

              <!-- Venue -->
              <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <div>
                  <p class="text-xs text-gray-500">Venue</p>
                  <p class="text-sm font-semibold text-gray-900">
                    <?= htmlspecialchars($event['location'] ?? 'TBA') ?>
                  </p>
                </div>
              </div>

              <!-- Participants -->
              <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 6a3 3 0 11-6 0 3 3 0 016 0zM6 20h12a6 6 0 006-6V9a6 6 0 00-6-6H6a6 6 0 00-6 6v5a6 6 0 006 6z"></path>
                </svg>
                <div>
                  <p class="text-xs text-gray-500">Participants</p>
                  <p class="text-sm font-semibold text-gray-900">
                    <?= htmlspecialchars($event['participants'] ?? 0) ?>
                  </p>
                </div>
              </div>
            </div>
          </div>


          <!-- Participants -->
          <div class="flex items-center gap-2">
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 6a3 3 0 11-6 0 3 3 0 016 0zM6 20h12a6 6 0 006-6V9a6 6 0 00-6-6H6a6 6 0 00-6 6v5a6 6 0 006 6z"></path>
            </svg>
            <div>
              <p class="text-xs text-gray-500">Participants</p>
              <p class="text-sm font-semibold text-gray-900">
                <?= htmlspecialchars($event['participants'] ?? 0) ?>
              </p>
            </div>
          </div>
        </div>
        </div>

        <!-- Card Footer -->
        <div class="px-4 py-3 bg-gray-50 border-t border-gray-100">
          <button
            onclick="openAttendanceModal(<?= htmlspecialchars(json_encode($event), ENT_QUOTES, 'UTF-8') ?>)"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors">
            Mark Attendance
          </button>
        </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <!-- EMPTY STATE -->
      <div class="bg-white rounded-lg border border-gray-200 py-16 text-center">
        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
        </svg>
        <h3 class="text-lg font-semibold text-gray-900 mb-1">No Events Available</h3>
        <p class="text-gray-600">Check back soon for upcoming events!</p>
      </div>
    <?php endif; ?>

  </main>

  <!-- ATTENDANCE MODAL -->
  <div id="attendanceModal" class="modal-hidden fixed inset-0 bg-black bg-opacity-50 z-[100] items-center justify-center">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4 max-h-[90vh] overflow-y-auto">
      <!-- Modal Header -->
      <div class="sticky top-0 bg-white px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <h2 class="text-xl font-bold text-gray-900">Mark Attendance</h2>
        <button onclick="closeAttendanceModal()" class="text-gray-400 hover:text-gray-600">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>

      <!-- Modal Body -->
      <div id="modalContent" class="px-6 py-4">
        <form id="attendanceForm" onsubmit="submitAttendance(event)">
          <!-- Event Title Display -->
          <div class="mb-4 p-3 bg-blue-50 rounded-lg border border-blue-200">
            <p class="text-xs text-blue-600 font-semibold uppercase">Event</p>
            <p id="eventTitle" class="text-sm font-bold text-gray-900 mt-1"></p>
          </div>

          <!-- Name -->
          <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-900 mb-2">Student Name</label>
            <input
              type="text"
              name="student_name"
              required
              placeholder="Enter your full name"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
          </div>

          <!-- Email -->
          <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-900 mb-2">Student Email</label>
            <input
              type="email"
              name="student_email"
              required
              placeholder="your.email@university.edu"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
          </div>

          <!-- Program / Year -->
          <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-900 mb-2">Program / Year</label>
            <select
              name="program_year"
              required
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
              <option value="">Select your program</option>
              <option value="CS-1">Computer Science - Year 1</option>
              <option value="CS-2">Computer Science - Year 2</option>
              <option value="CS-3">Computer Science - Year 3</option>
              <option value="CS-4">Computer Science - Year 4</option>
              <option value="ENG-1">Engineering - Year 1</option>
              <option value="ENG-2">Engineering - Year 2</option>
              <option value="ENG-3">Engineering - Year 3</option>
              <option value="ENG-4">Engineering - Year 4</option>
              <option value="BUS-1">Business - Year 1</option>
              <option value="BUS-2">Business - Year 2</option>
              <option value="BUS-3">Business - Year 3</option>
            </select>
          </div>

          <!-- Remarks -->
          <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-900 mb-2">Remarks (Optional)</label>
            <textarea
              name="remarks"
              placeholder="Add any special notes or questions..."
              rows="3"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"></textarea>
          </div>

          <!-- Buttons -->
          <div class="flex gap-3">
            <button
              type="button"
              onclick="closeAttendanceModal()"
              class="flex-1 px-4 py-2 border border-gray-300 text-gray-900 font-semibold rounded-lg hover:bg-gray-50 transition-colors">
              Cancel
            </button>
            <button
              type="submit"
              class="flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors">
              Submit
            </button>
          </div>
        </form>
      </div>

      <!-- Success State -->
      <div id="successState" class="modal-hidden px-6 py-8 text-center">
        <div class="mx-auto w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mb-4">
          <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
          </svg>
        </div>
        <h3 class="text-lg font-bold text-gray-900 mb-2">Attendance Marked!</h3>
        <p class="text-gray-600 mb-6">Your attendance has been recorded successfully.</p>
        <button
          onclick="closeAttendanceModal()"
          class="w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors">
          Done
        </button>
      </div>
    </div>
  </div>

  <script>
    let currentEvent = null;

    function openAttendanceModal(event) {
      currentEvent = event;
      document.getElementById('eventTitle').textContent = event.title;
      document.getElementById('attendanceForm').reset();
      document.getElementById('modalContent').style.display = 'block';
      document.getElementById('successState').style.display = 'none';
      document.getElementById('attendanceModal').classList.remove('modal-hidden');
      document.getElementById('attendanceModal').classList.add('modal-visible');
      document.body.style.overflow = 'hidden';
    }

    function closeAttendanceModal() {
      document.getElementById('attendanceModal').classList.remove('modal-visible');
      document.getElementById('attendanceModal').classList.add('modal-hidden');
      document.body.style.overflow = 'auto';
      currentEvent = null;
    }

    function submitAttendance(e) {
      e.preventDefault();

      if (!currentEvent) return;

      // Get form data
      const formData = new FormData(document.getElementById('attendanceForm'));
      const data = {
        event_id: currentEvent.id,
        event_title: currentEvent.title,
        student_name: formData.get('student_name'),
        student_email: formData.get('student_email'),
        program_year: formData.get('program_year'),
        remarks: formData.get('remarks')
      };

      fetch('../includes/save-attendance.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(result => {
          if (result.status === "success") {
            // Update participants count on the card
            const cards = document.querySelectorAll('.event-card');
            cards.forEach(card => {
              const title = card.querySelector('h3').textContent;
              if (title === currentEvent.title) {
                const participantsEl = card.querySelector('.participants-count');
                if (participantsEl) participantsEl.textContent = result.participants;
              }
            });

            // Show success state
            document.getElementById('modalContent').style.display = 'none';
            document.getElementById('successState').style.display = 'block';

            setTimeout(() => closeAttendanceModal(), 2000);
          } else {
            alert("Something went wrong! " + (result.error || ""));
          }
        })
        .catch(err => {
          console.error(err);
          alert("Network or server error!");
        });
    }


    function toggleUserMenu() {
      const menu = document.getElementById('userMenu');
      menu.classList.toggle('modal-hidden');
      menu.classList.toggle('modal-visible');
    }

    function logout() {
      console.log('Logout clicked');
    }

    document.getElementById('attendanceModal')?.addEventListener('click', function(e) {
      if (e.target === this) {
        closeAttendanceModal();
      }
    });
  </script>
</body>

</html>