<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

function field($key) {
    $value = $_POST[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

$name = field("name");
$email = field("email");
$password = $_POST["password"] ?? "";
$confirm_password = $_POST["confirm_password"] ?? "";
$phone = field("phone");
$course = field("course");
$semester = field("semester");

if ($name === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match('/^[0-9]{10}$/', $phone) ||
    $password === "" ||
    $password !== $confirm_password ||
    !in_array($course, ["B.E. CSE", "B.E. ECE", "B.E. Mechanical"], true) ||
    !in_array($semester, ["3", "5", "7"], true)) {
    http_response_code(400);
    exit("Invalid form data. Please go back and try again.");
}

$details = [
    "Full name" => $name,
    "Email" => $email,
    "Password" => str_repeat("*", strlen($password)),
    "Phone" => $phone,
    "Course" => $course,
    "Semester" => $semester
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Result</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main>
    <h1>Registration Details</h1>
    <table>
      <?php foreach ($details as $label => $value): ?>
        <tr>
          <th><?= htmlspecialchars($label, ENT_QUOTES, "UTF-8") ?></th>
          <td><?= htmlspecialchars($value, ENT_QUOTES, "UTF-8") ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
    <a href="index.php">Back to form</a>
  </main>
</body>
</html>