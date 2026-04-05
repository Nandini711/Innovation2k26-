<?php
session_start();

/* -----------------------------
   ✅ ADMIN LOGIN CREDENTIALS
------------------------------ */
$ADMIN_USER = "admin";   // 🔒 Change this username
$ADMIN_PASS = "12345";   // 🔒 Change this password

// ✅ Handle login form submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["username"])) {
    $user = $_POST["username"];
    $pass = $_POST["password"];

    if ($user === $ADMIN_USER && $pass === $ADMIN_PASS) {
        $_SESSION["admin_logged_in"] = true;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}

// ✅ Handle logout
if (isset($_GET["logout"])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// ✅ Show login form if not logged in
if (!isset($_SESSION["admin_logged_in"])) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login - Innovation 2k26</title>
<style>
body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
  color: white;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}
.login-box {
  background: rgba(255,255,255,0.1);
  padding: 30px;
  border-radius: 15px;
  text-align: center;
  box-shadow: 0 0 20px rgba(255,255,255,0.2);
  width: 350px;
}
h2 { color: #ffcc00; margin-bottom: 20px; }
input {
  width: 100%;
  padding: 10px;
  margin: 8px 0;
  border: none;
  border-radius: 8px;
  outline: none;
}
button {
  width: 100%;
  background: #ffcc00;
  border: none;
  color: #1e3c72;
  font-weight: bold;
  padding: 10px;
  margin-top: 10px;
  border-radius: 8px;
  cursor: pointer;
  transition: 0.3s;
}
button:hover {
  background: white;
  color: #2a5298;
}
.error { color: #ff6666; margin-top: 10px; }
</style>
</head>
<body>
  <div class="login-box">
    <h2>Admin Login</h2>
    <form method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
      <?php if (isset($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
    </form>
  </div>
</body>
</html>
<?php
exit;
}

/* -----------------------------
   ✅ ADMIN DASHBOARD SECTION
------------------------------ */

$file = "registrations.csv";
$rows = [];

// If CSV doesn’t exist, create headers automatically
if (!file_exists($file)) {
    $headers = ["Name", "Email", "Mobile", "Department", "Event", "Participation", "Team Members", "Status"];
    $fp = fopen($file, "w");
    fputcsv($fp, $headers);
    fclose($fp);
}

// Read data safely
$data = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
foreach ($data as $i => $line) {
    if ($i === 0) continue; // Skip headers
    $rows[] = str_getcsv($line);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - Innovation 2k26</title>
<style>
body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
  color: white;
  margin: 0;
  padding: 20px;
}
.container {
  background: rgba(255,255,255,0.08);
  padding: 25px;
  border-radius: 15px;
  width: 95%;
  margin: auto;
  box-shadow: 0 0 20px rgba(255,255,255,0.1);
}
h1 {
  text-align: center;
  color: #ffcc00;
  margin-bottom: 15px;
}
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
  backdrop-filter: blur(6px);
}
th, td {
  border: 1px solid rgba(255,255,255,0.2);
  padding: 10px;
  text-align: center;
}
th {
  background: rgba(255,255,255,0.15);
}
.status {
  font-weight: bold;
  color: #ffcc00;
}
.message {
  text-align: center;
  color: #ffcc00;
  font-weight: 500;
}
footer {
  text-align: center;
  margin-top: 20px;
  color: rgba(255,255,255,0.7);
}
.logout {
  display: block;
  text-align: right;
  margin: 10px 0;
}
.logout a {
  color: #ffcc00;
  text-decoration: none;
  font-weight: bold;
}
.logout a:hover {
  text-decoration: underline;
  color: white;
}
</style>
</head>
<body>
<div class="container">
  <div class="logout">
    <a href="admin.php?logout=1">🚪 Logout</a>
  </div>
  <h1>Admin Dashboard - Innovation 2k26</h1>

  <?php if (empty($rows)): ?>
    <p class="message">No registrations yet.</p>
  <?php else: ?>
  <table>
    <tr>
      <th>Name</th>
      <th>Email</th>
      <th>Mobile</th>
      <th>Department</th>
      <th>Event</th>
      <th>Participation</th>
      <th>Team Members</th>
      
    </tr>
    <?php foreach ($rows as $row): ?>
      <tr>
        <td><?= htmlspecialchars($row[0] ?? '') ?></td>
        <td><?= htmlspecialchars($row[1] ?? '') ?></td>
        <td><?= htmlspecialchars($row[2] ?? '') ?></td>
        <td><?= htmlspecialchars($row[3] ?? '') ?></td>
        <td><?= htmlspecialchars($row[4] ?? '') ?></td>
        <td><?= htmlspecialchars($row[5] ?? '') ?></td>
        <td><?= htmlspecialchars($row[6] ?? '') ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
  <?php endif; ?>
</div>

<footer>
  © 2026 College of Engineering, Phaltan | Admin View Only
</footer>
</body>
</html>
