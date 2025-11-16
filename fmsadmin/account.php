<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Create Account - Facility Management</title>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../css/styles.css" />
</head>
<body>
  <header>
    <nav class="full-top-navbar">
      <div class="nav-left">
        <img src="building.png" alt="Facility Logo" class="logo" />
        <span class="logo-name">Facility Management / ADMIN</span>
      </div>
      <div class="nav-right">
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="account.php" class="active">Account</a></li>
          <li><a href="request_list.php">Request</a></li>
          <li><a href="#">About</a></li>
          <li><a href="../logout.php">Logout</a></li>
        </ul>
      </div>
    </nav>
  </header>

  <main>
    <div class="account-main-container">
      <section class="account-left">
        <div class="account-form">
          <h2>👤 Create Account</h2>
          <form id="userForm">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <label for="fullname">Full Name:</label>
            <input type="text" id="fullname" name="fullname" required>

            <!-- ✅ NEW ROLE DROPDOWN -->
            <label for="role">Role:</label>
            <select id="role" name="role" required>
              <option value="">Select Role</option>
              <option value="admin">Admin</option>
              <option value="adviser">Adviser</option>
              <option value="principal">Principal</option>
              <option value="gso">GSO</option>
              <option value="vp">VP</option>
              <option value="student">Student</option>
              <option value="prospective_client">prospective_client</option>
              <option value="gym">GYM_Person</option>
            </select>
            <!-- END NEW ROLE -->

            <label for="eduLevel">Education Level:</label>
            <select id="eduLevel" name="eduLevel" onchange="updateOptions()" required>
              <option value="">Select</option>
              <option value="basic">Basic Ed</option>
              <option value="college">College</option>
            </select>

            <label for="category">Category:</label>
            <select id="category" name="category" onchange="updateSubCategory()" required>
              <option value="">Select Education Level First</option>
            </select>

            <label for="subcategory">Subcategory:</label>
            <select id="subcategory" name="subcategory">
              <option value="">Select Category First</option>
            </select>

            <div class="form-actions">
              <button type="submit" id="createBtn">Create Account</button>
              <button type="button" id="saveBtn" style="display:none;">Save</button>
              <button type="button" id="cancelBtn" style="display:none;">Cancel</button>
            </div>
          </form>
        </div>
      </section>

      <section class="account-right">
        <div class="user-list">
          <h2>📋 List of Users</h2>
          <table id="userTable">
            <thead>
              <tr>
                <th>Username</th>
                <th>Password</th>
                <th>Full Name</th>
                <th>Role</th>
                <th>Education</th>
                <th>Category</th>
                <th>Subcategory</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </section>
    </div>
  </main>

  <footer>
    <p>&copy; 2025 Facility Management System by BUGart</p>
  </footer>

  <script>
const createBtn = document.getElementById("createBtn");
const saveBtn = document.getElementById("saveBtn");
const cancelBtn = document.getElementById("cancelBtn");

// ✅ AUTO-HIDE education/category/subcategory for certain roles
const roleSelect = document.getElementById("role");
const eduLevel = document.getElementById("eduLevel");
const category = document.getElementById("category");
const subcategory = document.getElementById("subcategory");

// Watch for role changes
roleSelect.addEventListener("change", handleRoleChange);

function handleRoleChange() {
  const selectedRole = roleSelect.value;

  const eduLabel = document.querySelector('label[for="eduLevel"]');
  const catLabel = document.querySelector('label[for="category"]');
  const subLabel = document.querySelector('label[for="subcategory"]');

  // Reset visibility defaults
  eduLevel.style.display = "block";
  category.style.display = "block";
  subcategory.style.display = "block";
  eduLabel.style.display = "block";
  catLabel.style.display = "block";
  subLabel.style.display = "block";

  // Default all required
  eduLevel.required = true;
  category.required = true;
  subcategory.required = true;

  // 🧩 CASE 1: Gym, Prospective Client, Admin → hide all three
  if (selectedRole === "gym" || selectedRole === "prospective_client" || selectedRole === "admin") {
    eduLevel.style.display = "none";
    category.style.display = "none";
    subcategory.style.display = "none";
    eduLabel.style.display = "none";
    catLabel.style.display = "none";
    subLabel.style.display = "none";

    eduLevel.required = false;
    category.required = false;
    subcategory.required = false;

    eduLevel.value = "";
    category.value = "";
    subcategory.value = "";
  }
  // 🧩 CASE 2: VP or Principal → only education required, hide category/sub
  else if (selectedRole === "vp" || selectedRole === "principal") {
    category.style.display = "none";
    subcategory.style.display = "none";
    catLabel.style.display = "none";
    subLabel.style.display = "none";

    category.required = false;
    subcategory.required = false;

    category.value = "";
    subcategory.value = "";
  }
  // 🧩 CASE 3: All others (Adviser, Student, etc.) → show all fields
  else {
    eduLevel.required = true;
    category.required = true;
    subcategory.required = true;
  }
}


function updateOptions() {
  const category = document.getElementById("category");
  const subcategory = document.getElementById("subcategory");
  const eduLevel = document.getElementById("eduLevel").value;

  category.innerHTML = "";
  subcategory.innerHTML = '<option value="">Select Category First</option>';

  let options = [];
  if (eduLevel === "basic") {
    options = ["CB", "SACB", "SCC", "Club", "Others"];
  } else if (eduLevel === "college") {
    options = ["NA", "Department", "Organization"];
  }

  category.innerHTML = '<option value="">Select</option>';
  options.forEach(item => {
    const opt = document.createElement("option");
    opt.value = item.toLowerCase();
    opt.text = item;
    category.appendChild(opt);
  });
}

function updateSubCategory() {
  const category = document.getElementById("category").value;
  const subcategory = document.getElementById("subcategory");
  subcategory.innerHTML = "";

  let subOptions = [];
  if (category === "organization") {
    subOptions = ["Refrain", "Red Cross Youth", "MFC Campus", "Palette d'Artistes", "Sports Club"];
  } else if (category === "department") {
    subOptions = ["BSHM", "BSBA", "BSA", "BSIT", "TED"];
  }

  if (subOptions.length > 0) {
    subcategory.innerHTML = '<option value="">Select</option>';
    subOptions.forEach(item => {
      const opt = document.createElement("option");
      opt.value = item.toLowerCase();
      opt.text = item;
      subcategory.appendChild(opt);
    });
  } else {
    subcategory.innerHTML = '<option value="">No subcategory needed</option>';
  }
}

const form = document.getElementById("userForm");
const tableBody = document.querySelector("#userTable tbody");
let editIndex = null;

form.addEventListener("submit", async (e) => {
  e.preventDefault();
  const formData = new FormData(form);

  try {
    const res = await fetch("create_user.php", { method: "POST", body: formData });
    const text = await res.text();

    if (text.trim() === "success") {
      const username = form.username.value;
      const password = form.password.value;
      const fullname = form.fullname.value;
      const role = form.role.value;
      const eduLevel = form.eduLevel.value;
      const category = form.category.value;
      const subcategory = form.subcategory.value;

      addUser(username, password, fullname, role, eduLevel, category, subcategory);
      form.reset();
      editIndex = null;
    } else {
      alert("⚠️ Failed to create account:\n" + text);
    }
  } catch (err) {
    alert("⚠️ Network error: " + err.message);
  }
});

function addUser(username, password, fullname, role, eduLevel, category, subcategory) {
  const row = document.createElement("tr");
  row.innerHTML = `
    <td>${username}</td>
    <td>${password}</td>
    <td>${fullname}</td>
    <td>${role}</td>
    <td>${eduLevel === "basic" ? "Basic Ed" : "College"}</td>
    <td>${category || "-"}</td>
    <td>${subcategory || "-"}</td>
    <td>
      <button class="edit-btn" onclick="editUser(this)">Edit</button>
      <button class="delete-btn" onclick="deleteUser(this)">Delete</button>
    </td>
  `;
  tableBody.appendChild(row);
}

function editUser(button) {
  const row = button.closest("tr");
  editIndex = Array.from(tableBody.children).indexOf(row);

  form.username.value = row.children[0].textContent;
  form.password.value = row.children[1].textContent;
  form.fullname.value = row.children[2].textContent;
  form.role.value = row.children[3].textContent.toLowerCase();
  form.eduLevel.value = row.children[4].textContent === "Basic Ed" ? "basic" : "college";

  updateOptions();
  form.category.value = row.children[5].textContent.toLowerCase();

  updateSubCategory();
  form.subcategory.value = row.children[6].textContent.toLowerCase() || "";

  createBtn.style.display = "none";
  saveBtn.style.display = "inline-block";
  cancelBtn.style.display = "inline-block";
}

function updateUser(username, password, fullname, role, eduLevel, category, subcategory) {
  const row = tableBody.children[editIndex];
  row.children[0].textContent = username;
  row.children[1].textContent = password;
  row.children[2].textContent = fullname;
  row.children[3].textContent = role;
  row.children[4].textContent = eduLevel === "basic" ? "Basic Ed" : "College";
  row.children[5].textContent = category || "-";
  row.children[6].textContent = subcategory || "-";
  editIndex = null;
}

function deleteUser(button) {
  const row = button.closest("tr");
  const username = row.children[0].textContent;
  const overlay = document.getElementById("confirmOverlay");
  const confirmYes = document.getElementById("confirmYes");
  const confirmNo = document.getElementById("confirmNo");

  overlay.style.display = "flex";
  confirmYes.onclick = () => {
    fetch("delete_user.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: new URLSearchParams({ username })
    })
    .then(res => res.text())
    .then(text => {
      if (text.trim() === "success") {
        row.remove();
      } else {
        alert("⚠️ Failed to delete:\n" + text);
      }
      overlay.style.display = "none";
    })
    .catch(err => {
      alert("⚠️ Network error: " + err.message);
      overlay.style.display = "none";
    });
  };
  confirmNo.onclick = () => overlay.style.display = "none";
}

async function loadUsers() {
  try {
    const res = await fetch("get_users.php");
    const users = await res.json();
    users.forEach(user => {
      addUser(user.username, user.password, user.fullname, user.role, user.education_level, user.category, user.subcategory);
    });
  } catch (err) {
    console.error("Failed to load users:", err);
  }
}

window.addEventListener("DOMContentLoaded", loadUsers);

cancelBtn.addEventListener("click", () => {
  form.reset();
  editIndex = null;
  createBtn.style.display = "inline-block";
  saveBtn.style.display = "none";
  cancelBtn.style.display = "none";
});

saveBtn.addEventListener("click", async () => {
  const username = form.username.value;
  const password = form.password.value;
  const fullname = form.fullname.value;
  const role = form.role.value;
  const eduLevel = form.eduLevel.value;
  const category = form.category.value;
  const subcategory = form.subcategory.value;

  const formData = new FormData();
  formData.append("username", username);
  formData.append("password", password);
  formData.append("fullname", fullname);
  formData.append("role", role);
  formData.append("eduLevel", eduLevel);
  formData.append("category", category);
  formData.append("subcategory", subcategory);

  try {
    const res = await fetch("update_user.php", { method: "POST", body: formData });
    const text = await res.text();

    if (text.trim() === "success") {
      updateUser(username, password, fullname, role, eduLevel, category, subcategory);
      form.reset();
      editIndex = null;
      createBtn.style.display = "inline-block";
      saveBtn.style.display = "none";
      cancelBtn.style.display = "none";
    } else {
      alert("⚠️ Failed to update:\n" + text);
    }
  } catch (err) {
    alert("⚠️ Network error: " + err.message);
  }
});
window.addEventListener("DOMContentLoaded", handleRoleChange);

  </script>

  <div id="confirmOverlay">
    <div class="confirm-box">
      <p id="confirmMessage">Are you sure you want to delete this user?</p>
      <div class="confirm-actions">
        <button id="confirmYes">Yes, Delete</button>
        <button id="confirmNo">Cancel</button>
      </div>
    </div>
  </div>
</body>
</html>
