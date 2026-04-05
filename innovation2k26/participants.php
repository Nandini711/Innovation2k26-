<?php
session_start();
if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Participants - Innovation 2k26</title>
  <style>
    body { font-family: Arial; background: #f9f9f9; padding: 40px; }
    table { border-collapse: collapse; width: 80%; margin: auto; background: white; }
    th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
    th { background: #2a5298; color: white; }
    h2 { text-align: center; color: #2a5298; }
    .logout { text-align: center; margin: 20px; }
    a { color: #2a5298; text-decoration: none; font-weight: bold; }
  </style>
</head>
<body>
  <h2>Innovation 2k26 - Registered Participants</h2>
  <div class="logout"><a href="logout.php">Logout</a></div>

  <table>
    <tr>
      <th>Name</th>
      <th>Email</th>
      <th>Department</th>
      <th>Event</th>
    </tr>
    <?php
      $file = fopen("data.txt", "r");
      while (($line = fgets($file)) !== false) {
        $data = explode(", ", $line);
        echo "<tr>";
        foreach ($data as $item) {
          echo "<td>" . htmlspecialchars(trim($item)) . "</td>";
        }
        echo "</tr>";
      }
      fclose($file);
    ?>
  </table>
</body>
</html>
