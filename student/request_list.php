<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'student') {
    header("Location: ../index.html");
    exit;
}

include '../server/db_connect.php';

// Get the logged-in student's fullname (same value used in requests table)
$requester = $_SESSION['fullname'];

// Fetch only requests for this student
$stmt = $conn->prepare("SELECT * FROM requests WHERE requester = ? ORDER BY id DESC");
$stmt->bind_param("s", $requester);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Request List - Facility Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="../css/styles.css" />
    <script src="../script/calendar_event.js"></script>
</head>

<body>
    <!-- NAVBAR -->
    <header>
        <nav class="full-top-navbar">
            <div class="nav-left">
                <img src="building.png" alt="Facility Logo" class="logo" />
                <span class="logo-name">Facility Management / Student</span>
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
            <!-- Calendar Section -->
            <section class="calendar-section">
                <h2>📅 Event Calendar</h2>
                <div id="facility-calendar"></div>
            </section>

            <!-- Request List Section -->
            <section class="requests-section">
                <h2>📋 My Facility Requests</h2>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()):
                        $id = (int) $row['id'];
                        ?>
                        <div class="request-card" data-id="<?= $id ?>">
                            <div class="request-details">
                                <h3 class="rd-name"><?= htmlspecialchars($row['requester']) ?> -
                                    <?= htmlspecialchars($row['request_title']) ?></h3>
                                <p class="rd-date"><strong>Date of Use:</strong>
                                    <span><?= htmlspecialchars($row['date_of_use']) ?></span></p>
                                <p class="rd-time"><strong>Time:</strong>
                                    <span><?= htmlspecialchars($row['time_slot']) ?>
                                        (<?= htmlspecialchars($row['start_time']) ?> –
                                        <?= htmlspecialchars($row['end_time']) ?>)</span></p>
                                <p class="rd-purpose"><strong>Purpose:</strong>
                                    <span><?= htmlspecialchars($row['description']) ?></span></p>
                                <p class="rd-status"><strong>Overall Status:</strong>
                                    <span><?= htmlspecialchars($row['status']) ?></span></p>
                            </div>

                            <div class="approval-status">
                                <?php
                                $statuses = [
                                    'status_adviser'   => 'Adviser / Dept Head',
                                    'status_principal' => 'Principal / OSA',
                                    'status_gso'       => 'P/V/O Director',
                                    'status_vp'        => 'VP'
                                ];

                                foreach ($statuses as $col => $label):
                                    $value = htmlspecialchars($row[$col]);
                                    ?>
                                    <div class="approval-column">
                                        <h4><?= $label ?></h4>
                                        <span class="status-label <?= $value ?>"><?= ucfirst($value) ?></span>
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
                    echo "<p>No requests found for you.</p>";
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
<?php
$stmt->close();
$conn->close();
?>