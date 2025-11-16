
<?php

include '../server/db_connect.php';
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
        <span class="logo-name">Facility Management / GS</span>
      </div>
      <div class="nav-right">
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="account.php">Account</a></li>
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
      <!-- Calendar Section -->
      <section class="calendar-section">
        <h2>📅 Event Calendar</h2>
        <div id="facility-calendar"></div>
      </section>

      <!-- Request List Section -->
      <section class="requests-section">
        <h2>📋 Facility Request List</h2>
        <?php
        $query = "SELECT * FROM requests ORDER BY id DESC";
        $result = $conn->query($query);

        if (!$result) {
          echo "<p>Error fetching requests: " . htmlspecialchars($conn->error) . "</p>";
        } elseif ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) :
            $id = (int)$row['id'];
        ?>
          <div class="request-card" data-id="<?= $id ?>">
            <div class="request-details">
              <h3 class="rd-name"><?= htmlspecialchars($row['requester']) ?> - <?= htmlspecialchars($row['request_title']) ?></h3>
              <p class="rd-date"><strong>Date of Use:</strong> <span><?= htmlspecialchars($row['date_of_use']) ?></span></p>
              <p class="rd-time"><strong>Time:</strong> <span><?= htmlspecialchars($row['time_slot']) ?> (<?= htmlspecialchars($row['start_time']) ?> – <?= htmlspecialchars($row['end_time']) ?>)</span></p>
              <p class="rd-purpose"><strong>Purpose:</strong> <span><?= htmlspecialchars($row['description']) ?></span></p>
              <p class="rd-status"><strong>Overall Status:</strong> <span><?= htmlspecialchars($row['status']) ?></span></p>
            </div>

            <div class="approval-status">
              <?php
              $statuses = [
                'status_adviser' => 'Adviser / Dept Head',
                'status_principal' => 'Principal / OSA',
                'status_gso' => 'GSO',
                'status_vp' => 'VP'
              ];

              foreach ($statuses as $col => $label):
                $value = htmlspecialchars($row[$col]);
              ?>
              <div class="approval-column">
                <h4><?= $label ?></h4>
                <select class="status-select <?= $value ?>" onchange="updateStatusColor(this, <?= $id ?>, '<?= $col ?>')">
                  <option value="pending" <?= $value === 'pending' ? 'selected' : '' ?>>Pending</option>
                  <option value="approved" <?= $value === 'approved' ? 'selected' : '' ?>>Approved</option>
                  <option value="denied" <?= $value === 'denied' ? 'selected' : '' ?>>Denied</option>
                </select>
              </div>
              <?php endforeach; ?>

              <div class="action-column">
                <button class="icon-btn edit-btn" onclick="startEdit(this)" title="Edit ✏️">✏️</button>
                <button class="icon-btn save-btn hidden" onclick="saveEdit(this)" title="Save 💾">💾</button>
                <button class="icon-btn cancel-btn hidden" onclick="cancelEdit(this)" title="Cancel ❌">❌</button>
                <button class="icon-btn delete-btn" onclick="deleteRequest(<?= $id ?>)" title="Delete 🗑️">
                  <img src="delete.png" alt="Delete" class="delete-icon" />
                </button>
              </div>
            </div>
          </div>
        <?php endwhile;
        } else {
          echo "<p>No requests found.</p>";
        }
        ?>
      </section>
    </div>
  </main>

  <footer>
    <p>&copy; 2025 Facility Management System by BUGart</p>
  </footer>

  <!-- SCRIPTS -->
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.js"></script>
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

    // ✅ Update individual approval & overall status
    async function updateStatusColor(select, id, column) {
      select.classList.remove('pending', 'approved', 'denied');
      select.classList.add(select.value);

      try {
        const res = await fetch('update_status.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: new URLSearchParams({ id, column, value: select.value })
        });
        const text = await res.text();
        if (text.trim() !== 'success') throw new Error();
      } catch {
        alert('⚠️ Error updating status');
      }
    }

    // ✅ Start editing with labeled fields
    function startEdit(btn) {
      const card = btn.closest('.request-card');
      const details = card.querySelector('.request-details');
      const [name, title] = details.querySelector('.rd-name').textContent.split(' - ');
      const date = details.querySelector('.rd-date span').textContent.trim();
      const purpose = details.querySelector('.rd-purpose span').textContent.trim();

      details.innerHTML = `
        <div class="edit-field">
          <label>Requester Name:</label>
          <input class="edit-input name-input" value="${name.trim()}">
        </div>
        <div class="edit-field">
          <label>Request Title:</label>
          <input class="edit-input title-input" value="${title.trim()}">
        </div>
        <div class="edit-field">
          <label>Date of Use:</label>
          <input type="date" class="edit-input date-input" value="${date}">
        </div>
        <div class="edit-field">
          <label>Purpose:</label>
          <input class="edit-input purpose-input" value="${purpose}">
        </div>
      `;

      btn.classList.add('hidden');
      card.querySelector('.save-btn').classList.remove('hidden');
      card.querySelector('.cancel-btn').classList.remove('hidden');
    }

    function cancelEdit(btn) {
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
        const text = await res.text();

        if (text.trim() === 'success') {
          card.querySelector('.request-details').innerHTML = `
            <h3 class="rd-name">${requester} - ${request_title}</h3>
            <p class="rd-date"><strong>Date of Use:</strong> <span>${date_of_use}</span></p>
            <p class="rd-purpose"><strong>Purpose:</strong> <span>${purpose}</span></p>
          `;
          btn.classList.add('hidden');
          card.querySelector('.cancel-btn').classList.add('hidden');
          card.querySelector('.edit-btn').classList.remove('hidden');
        } else {
          alert('⚠️ Failed to update request');
        }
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
        const text = await res.text();
        if (text.trim() === 'success') {
          document.querySelector(`[data-id='${id}']`).remove();
        } else throw new Error();
      } catch {
        alert("⚠️ Failed to delete request");
      }
    }
  </script>
</body>
</html>
