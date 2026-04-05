<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $mobile = trim($_POST["mobile"]);
    $department = trim($_POST["department"]);
    $event = trim($_POST["event"]);
    $team_choice = trim($_POST["team_choice"]);

    $team_details = "";
    if ($team_choice === "Team" && isset($_POST["member_count"])) {
        $count = intval($_POST["member_count"]);
        for ($i = 1; $i <= $count; $i++) {
            $member_name = $_POST["member_name_" . $i] ?? '';
            $member_mobile = $_POST["member_mobile_" . $i] ?? '';
            $team_details .= "Member $i: $member_name ($member_mobile); ";
        }
    }

    // 👉 THIS is the file your admin.php reads
    $file = __DIR__ . "/registrations.csv";

    // Create it if it doesn’t exist
    if (!file_exists($file)) {
        $headers = ["Name", "Email", "Mobile", "Department", "Event", "Participation", "Team Members", "Status"];
        $fp = fopen($file, "w");
        fputcsv($fp, $headers);
        fclose($fp);
    }

    // Add registration data
    $fp = fopen($file, "a");
    fputcsv($fp, [$name, $email, $mobile, $department, $event, $team_choice, $team_details, "Pending"]);
    fclose($fp);

    echo "<h2 style='color:green; text-align:center;'>Registration Successful ✅</h2>";
    echo "<p style='text-align:center;'><a href='index.html'>Go Back</a></p>";
}
?>
