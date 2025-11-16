<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'adviser') {
  header("Location: ../index.html");
  exit;
}

include '../server/db_connect.php';

// ✅ Get adviser's subcategory from database
$username = $_SESSION['username'];
$stmt = $conn->prepare("SELECT subcategory FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($subcategory);
$stmt->fetch();
$stmt->close();

if (!$subcategory) {
  die("<p style='color:red; text-align:center;'>⚠️ No subcategory assigned to this adviser account.</p>");
}

// ✅ Fetch only requests belonging to adviser's subcategory
$stmt = $conn->prepare("SELECT * FROM requests WHERE subcategory = ? ORDER BY id DESC");
$stmt->bind_param("s", $subcategory);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($subcategory) ?> Requests - Facility Management</title>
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
        <span class="logo-name">Facility Management / <?= htmlspecialchars($subcategory) ?> Adviser</span>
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
        <h2>📋 <?= htmlspecialchars($subcategory) ?> Request List</h2>

        <?php if ($result && $result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <?php $id = (int)$row['id']; ?>
            <div class="request-card" data-id="<?= $id ?>">
              <div class="request-details">
                <h3 class="rd-name">
                  <?= htmlspecialchars($row['requester']) ?> - <?= htmlspecialchars($row['request_title']) ?>
                </h3>
                <p><strong>Facility:</strong> <?= htmlspecialchars($row['facility']) ?></p>
                <p><strong>Date of Use:</strong> <?= htmlspecialchars($row['date_of_use']) ?></p>
                <p><strong>Time:</strong> <?= htmlspecialchars($row['time_slot']) ?> 
                  (<?= htmlspecialchars($row['start_time']) ?> – <?= htmlspecialchars($row['end_time']) ?>)
                </p>
                <p><strong>Purpose:</strong> <?= htmlspecialchars($row['description']) ?></p>
                <p><strong>Overall Status:</strong> <?= htmlspecialchars($row['status']) ?></p>
              </div>

              <!-- APPROVAL STATUS -->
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
                  $disabled = $col !== 'status_adviser' ? 'disabled' : ''; // ✅ Adviser can only edit their status
                ?>
                <div class="approval-column">
                  <h4><?= $label ?></h4>
                  <select class="status-select <?= $value ?>" <?= $disabled ?>
                    onchange="updateStatusColor(this, <?= $id ?>, '<?= $col ?>')">
                    <option value="pending" <?= $value === 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="approved" <?= $value === 'approved' ? 'selected' : '' ?>>Approved</option>
                    <option value="denied" <?= $value === 'denied' ? 'selected' : '' ?>>Denied</option>
                  </select>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <p>No <?= htmlspecialchars($subcategory) ?> requests found.</p>
        <?php endif; ?>
      </section>
    </div>
  </main>

  <footer>
    <p>&copy; 2025 Facility Management System by BUGart</p>
  </footer>

  <!-- FULLCALENDAR SCRIPT -->
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.js"></script>
  <script>

    // ✅ Adviser can only change their own (adviser) column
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
  </script>
</body>
</html>
