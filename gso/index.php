<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
  header("Location: ../index.html");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Facility Management System</title>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../css/styles.css" />
  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.js"></script>
</head>

<body>
  <!-- HEADER -->
  <header>
    <nav class="full-top-navbar">
      <div class="nav-left">
        <img src="building.png" alt="Facility Logo" class="logo" />
        <span class="logo-name">Facility Management / GSO</span>
      </div>
      <div class="nav-right">
        <ul>
          <li><a href="index.php" class="active">Home</a></li>
          <li><a href="account.php">Account</a></li>
          <li><a href="request_list.php">Request</a></li>
          <li><a href="#">About</a></li>
          <li><a href="../logout.php">Logout</a></li>
        </ul>
      </div>
    </nav>
  </header>

  <!-- MAIN -->
  <main>
    <div class="main-container">
      
      <!-- Calendar Section -->
      <section class="calendar-section">
        <h2>📅 Event Calendar</h2>
        <div id="facility-calendar"></div>
      </section>

      <!-- Request Form Section -->
      <section class="requests-section">
        <section class="request-form-section">
          <h2>📝 Facility Request Form</h2>

          <form class="request-form" id="requestForm" action="submit_request.php" method="POST"">
            <label for="requester">Name of Requester:</label>
            <input type="text" id="requester" name="requester" placeholder="e.g., Juan Dela Cruz" required />

            <label for="request-title">Request Title:</label>
            <input type="text" id="request-title" name="request-title" placeholder="e.g., Projector Setup – Conf Room" required />

            <!-- Facility Selection -->
            <label for="facility">Facility Needed:</label>
            <select id="facility" name="facility" onchange="toggleOtherFacility()" required>
              <option value="">Select Facility</option>
              <option value="AVR1">AVR1</option>
              <option value="AVR2">AVR2</option>
              <option value="C4">C4</option>
              <option value="C5">C5</option>
              <option value="GYM">GYM</option>
              <option value="FUNCTION">FUNCTION</option>
              <option value="OTHER">OTHER</option>
            </select>

            <input type="text" id="other-facility" name="other-facility" placeholder="Please specify other facility" class="hidden-input" />

            <!-- Date -->
            <label for="date-of-use">Date of Use:</label>
            <input type="date" id="date-of-use" name="date-of-use" required />

            <!-- Time Slot -->
            <label for="time-slot">Time Slot:</label>
            <select id="time-slot" name="time-slot" required>
              <option value="">Select Time Slot</option>
              <option value="Morning">Morning (7:30 AM – 12:00 PM)</option>
              <option value="Afternoon">Afternoon (1:00 PM – 4:30 PM)</option>
              <option value="Whole Day">Whole Day</option>
            </select>

            <!-- Start and End Time -->
            <label for="start-time">Start Time:</label>
            <input type="time" id="start-time" name="start-time" required />

            <label for="end-time">End Time:</label>
            <input type="time" id="end-time" name="end-time" required />

            <!-- Description -->
            <label for="description">Description / Purpose:</label>
            <textarea id="description" name="description" rows="4" placeholder="Details about the request..." required></textarea>

            <button type="submit">Submit Request</button>
          </form>
        </section>
      </section>
    </div>
  </main>

  <!-- FOOTER -->
  <footer>
    <p>&copy; 2025 Facility Management System by BUGart</p>
  </footer>



  <!-- SCRIPT -->
  
<script>
document.addEventListener('DOMContentLoaded', function () {
  const calendarEl = document.getElementById('facility-calendar');

  const calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    height: 'auto',
    events: 'fetch_events.php',
    eventColor: '#007bff',
    eventTextColor: '#fff',

    // When clicking an event, show popup with details
    eventClick: function(info) {
      const props = info.event.extendedProps;

      const details = `
        <strong>Request Title:</strong> ${info.event.title}<br>
        <strong>Requester:</strong> ${props.requester}<br>
        <strong>Facility:</strong> ${props.facility}<br>
        <strong>Date:</strong> ${info.event.startStr}<br>
        <strong>Time:</strong> ${props.start_time} - ${props.end_time}<br>
        <strong>Description:</strong> ${props.description}
      `;

      // Create modal popup
      const modal = document.createElement('div');
      modal.style.position = 'fixed';
      modal.style.top = '0';
      modal.style.left = '0';
      modal.style.width = '100%';
      modal.style.height = '100%';
      modal.style.background = 'rgba(0,0,0,0.5)';
      modal.style.display = 'flex';
      modal.style.alignItems = 'center';
      modal.style.justifyContent = 'center';
      modal.style.zIndex = '1000';

      const box = document.createElement('div');
      box.style.background = '#fff';
      box.style.padding = '20px';
      box.style.borderRadius = '12px';
      box.style.width = '400px';
      box.style.boxShadow = '0 4px 10px rgba(0,0,0,0.2)';
      box.innerHTML = `
        <h3 style="margin-top:0;">📋 Request Details</h3>
        <p>${details}</p>
        <button id="closeModalBtn" style="background:#007bff;color:white;border:none;padding:8px 14px;border-radius:6px;cursor:pointer;">Close</button>
      `;

      modal.appendChild(box);
      document.body.appendChild(modal);

      document.getElementById('closeModalBtn').addEventListener('click', () => modal.remove());
      modal.addEventListener('click', (e) => { if (e.target === modal) modal.remove(); });
    },

    // Show events for date click
    dateClick(info) {
      const events = calendar.getEvents().filter(e => e.startStr === info.dateStr);
      const message = events.length
        ? `📅 Events on ${info.dateStr}:\n` + events.map(e => `• ${e.title}`).join('\n')
        : `📅 No events on ${info.dateStr}.`;
      alert(message);
    }
  });

  calendar.render();

  
});
  // Show input for OTHER facility
    function toggleOtherFacility() {
      const facilitySelect = document.getElementById('facility');
      const otherInput = document.getElementById('other-facility');
      if (facilitySelect.value === 'OTHER') {
        otherInput.style.display = 'block';
        otherInput.required = true;
      } else {
        otherInput.style.display = 'none';
        otherInput.required = false;
        otherInput.value = '';
      }
    }

      const form = document.querySelector("form");

  form.addEventListener("submit", async (e) => {
    e.preventDefault(); // ⛔ Prevent page reload

    const formData = new FormData(form);

    try {
      const res = await fetch("submit_request.php", {
        method: "POST",
        body: formData
      });

      const text = await res.text();
      if (text.trim() === "success") {
        alert("✅ Request submitted successfully!");
        form.reset(); // Optional: clear form
        // You can also reload request cards or show a success message inline
      } else {
        alert("⚠️ Submission failed:\n" + text);
      }
    } catch (err) {
      alert("⚠️ Network error: " + err.message);
    }
  });

</script>


</body>
</html>
