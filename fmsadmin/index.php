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
  <script src="../script/calendar_event.js"></script>
</head>

<body>
  <!-- HEADER -->
  <header>
    <nav class="full-top-navbar">
      <div class="nav-left">
        <img src="building.png" alt="Facility Logo" class="logo" />
        <span class="logo-name">Facility Management / ADMIN</span>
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

          <form class="request-form" id="requestForm" action="submit_request.php" method="POST">
            <label for="requester">Name of Requester:</label>
            <input type="text" id="requester" name="requester"value="<?php echo htmlspecialchars($_SESSION['fullname']); ?>" readonly required />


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
            <textarea id="description" name="description" rows="4" placeholder="Put here the item you want to request, and its quantity" required></textarea>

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
