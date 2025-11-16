<?php
session_start();

// Only allow teachers/advisers
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'adviser') {
    header("Location: ../index.html");
    exit;
}

include '../server/db_connect.php';

// Handle approve action
if (isset($_POST['approve_id'])) {
    $approveId = intval($_POST['approve_id']);
    $stmt = $conn->prepare("UPDATE requests SET status = 'Approved' WHERE id = ?");
    $stmt->bind_param("i", $approveId);
    $stmt->execute();
    $stmt->close();
}

// Fetch BSIT requests (you can remove WHERE if you want all)
$stmt = $conn->prepare("SELECT * FROM requests WHERE subcategory = 'BSIT' ORDER BY id DESC");
$stmt->execute();
$result = $stmt->get_result();
?>
ult = $stmt->get_result();
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Request List - Facility Management</title>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../css/styles.css" />
</head>

<body>
  <!-- NAVBAR -->
  <header>
    <nav class="full-top-navbar">
      <div class="nav-left">
        <img src="building.png" alt="Facility Logo" class="logo" />
        <span class="logo-name">Facility Management / Adviser</span>
      </div>
      <div class="nav-right">
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="request_list.php" class="active">Request</a></li>
          <li><a href="#">About</a></li>
          <li><a href="../logout.php">Logout</a></li>
        </ul>
      </div>
    </nav>
  </header>

  <!-- MAIN CONTENT -->
  <main>
    <div class="main-container">

      <!-- Calendar -->
      <section class="calendar-section">
        <h2>📅 Event Calendar</h2>
        <div id="facility-calendar"></div>
      </section>

      <!-- Request List -->
      <section class="requests-section">
        <h2>📋 Facility Request List</h2>

        <?php
        $result = $conn->query("SELECT * FROM requests ORDER BY id DESC");

        if (!$result) {
          echo "<p>Error fetching requests: " . htmlspecialchars($conn->error) . "</p>";
        } elseif ($result->num_rows === 0) {
          echo "<p>No requests found.</p>";
        } else {
          $statuses = [
            'status_adviser' => 'Adviser / Dept Head',
            'status_principal' => 'Principal / OSA',
            'status_gso' => 'GSO',
            'status_vp' => 'VP'
          ];

          while ($row = $result->fetch_assoc()):
            $id = (int)$row['id']; ?>
            <div class="request-card" data-id="<?= $id ?>">
              <div class="request-details">
                <h3 class="rd-name"><?= htmlspecialchars($row['requester']) ?> - <?= htmlspecialchars($row['request_title']) ?></h3>
                <p class="rd-date"><strong>Date of Use:</strong> <span><?= htmlspecialchars($row['date_of_use']) ?></span></p>
                <p class="rd-time"><strong>Time:</strong> <span><?= htmlspecialchars($row['time_slot']) ?> (<?= htmlspecialchars($row['start_time']) ?>–<?= htmlspecialchars($row['end_time']) ?>)</span></p>
                <p class="rd-purpose"><strong>Purpose:</strong> <span><?= htmlspecialchars($row['description']) ?></span></p>
                <p class="rd-status"><strong>Overall Status:</strong> <span><?= htmlspecialchars($row['status']) ?></span></p>
              </div>

              <div class="approval-status">
                <?php foreach ($statuses as $col => $label):
                  $value = htmlspecialchars($row[$col]); ?>
                  <div class="approval-column">
                    <h4><?= $label ?></h4>
                    <span class="status-label <?= $value ?>"><?= ucfirst($value) ?></span>
                  </div>
                <?php endforeach; ?>

                <div class="action-column">
                  <button class="icon-btn edit-btn" onclick="startEdit(this)" title="Edit">✏️</button>
                  <button class="icon-btn save-btn hidden" onclick="saveEdit(this)" title="Save">💾</button>
                  <button class="icon-btn cancel-btn hidden" onclick="cancelEdit()" title="Cancel">❌</button>
                  <button class="icon-btn delete-btn" onclick="deleteRequest(<?= $id ?>)" title="Delete">
                    <img src="delete.png" alt="Delete" class="delete-icon" />
                  </button>
                </div>
              </div>
            </div>
        <?php endwhile;
        } ?>
      </section>
    </div>
  </main>

  <footer>
    <p>&copy; 2025 Facility Management System by BUGart</p>
  </footer>

  <!-- SCRIPTS -->
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.js"></script>
  <script>
    // ==============================
    // Calendar Initialization
    // ==============================
    document.addEventListener('DOMContentLoaded', () => {
      const calendar = new FullCalendar.Calendar(document.getElementById('facility-calendar'), {
        initialView: 'dayGridMonth',
        height: 'auto',
        events: 'fetch_events.php',
        eventColor: '#007bff',
        eventTextColor: '#fff',

        eventClick(info) {
          const props = info.event.extendedProps;
          const details = `
            <strong>Request Title:</strong> ${info.event.title}<br>
            <strong>Requester:</strong> ${props.requester}<br>
            <strong>Facility:</strong> ${props.facility}<br>
            <strong>Date:</strong> ${info.event.startStr}<br>
            <strong>Time:</strong> ${props.start_time} - ${props.end_time}<br>
            <strong>Description:</strong> ${props.description}
          `;
          const modal = document.createElement('div');
          modal.classList.add('modal');
          modal.innerHTML = `
            <div class="modal-box">
              <h3>📋 Request Details</h3>
              <p>${details}</p>
              <button class="close-modal">Close</button>
            </div>`;
          document.body.appendChild(modal);
          modal.querySelector('.close-modal').onclick = () => modal.remove();
          modal.onclick = e => { if (e.target === modal) modal.remove(); };
        }
      });
      calendar.render();
    });

    // ==============================
    // Edit, Save, Cancel, Delete
    // ==============================
    function startEdit(btn) {
      const card = btn.closest('.request-card');
      const details = card.querySelector('.request-details');

      const nameTitle = details.querySelector('.rd-name')?.textContent || "";
      const [rawName, rawTitle] = nameTitle.split(' - ');
      const name = (rawName || "").trim();
      const title = (rawTitle || "").trim();
      const date = details.querySelector('.rd-date span')?.textContent.trim() || "";
      const purpose = details.querySelector('.rd-purpose span')?.textContent.trim() || "";

      details.innerHTML = `
        ${inputField('Requester Name', 'name-input', name)}
        ${inputField('Request Title', 'title-input', title)}
        ${inputField('Date of Use', 'date-input', date, 'date')}
        ${inputField('Purpose', 'purpose-input', purpose)}
      `;

      toggleButtons(card, true);
    }

    function cancelEdit() {
      location.reload();
    }

    async function saveEdit(btn) {
      const card = btn.closest('.request-card');
      const id = card.dataset.id;
      const requester = card.querySelector('.name-input').value;
      const request_title = card.querySelector('.title-input').value;
      const date_of_use = card.querySelector('.date-input').value;
      const purpose = card.querySelector('.purpose-input').value;

      try {
        const res = await fetch('update_request.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: new URLSearchParams({ id, requester, request_title, date_of_use, purpose })
        });
        if ((await res.text()).trim() === 'success') {
          card.querySelector('.request-details').innerHTML = `
            <h3 class="rd-name">${requester} - ${request_title}</h3>
            <p class="rd-date"><strong>Date of Use:</strong> <span>${date_of_use}</span></p>
            <p class="rd-purpose"><strong>Purpose:</strong> <span>${purpose}</span></p>
          `;
          toggleButtons(card, false);
        } else alert('⚠️ Failed to update request');
      } catch (err) {
        alert('⚠️ Network error: ' + err.message);
      }
    }

    async function deleteRequest(id) {
      if (!confirm("Are you sure you want to delete this request?")) return;
      try {
        const res = await fetch('delete_request.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: new URLSearchParams({ id })
        });
        if ((await res.text()).trim() === 'success') document.querySelector(`[data-id='${id}']`).remove();
        else throw new Error();
      } catch {
        alert("⚠️ Failed to delete request");
      }
    }

    // ==============================
    // Helper Functions
    // ==============================
    function inputField(label, cls, value = "", type = "text") {
      return `
        <div class="edit-field">
          <label>${label}:</label>
          <input class="edit-input ${cls}" type="${type}" value="${value}">
        </div>
      `;
    }

    function toggleButtons(card, editing) {
      card.querySelector('.edit-btn').classList.toggle('hidden', editing);
      card.querySelector('.save-btn').classList.toggle('hidden', !editing);
      card.querySelector('.cancel-btn').classList.toggle('hidden', !editing);
    }
  </script>
</body>

</html>
