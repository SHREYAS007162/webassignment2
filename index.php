<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Registration</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
  <script src="script.js" defer></script>
</head>
<body>
  <main>
    <h1>Student Registration</h1>
    <form action="display.php" method="post" id="registration">
      <label for="name">Full name</label>
      <input id="name" name="name" required>

      <label for="email">Email</label>
      <input id="email" name="email" type="email" required>

      <label for="password">Password</label>
      <input id="password" name="password" type="password" required>

      <label for="confirm_password">Confirm Password</label>
      <input id="confirm_password" name="confirm_password" type="password" required>

      <label for="phone">Phone number</label>
      <input id="phone" name="phone" type="tel"
             pattern="[0-9]{10}" maxlength="10" required>

      <label for="course">Course</label>
      <select id="course" name="course" required>
        <option value="">Select a course</option>
        <option>B.E. CSE</option>
        <option>B.E. ECE</option>
        <option>B.E. Mechanical</option>
      </select>

      <label for="semester">Semester</label>
      <select id="semester" name="semester" required>
        <option value="">Select a semester</option>
        <option>3</option>
        <option>5</option>
        <option>7</option>
      </select>

      <p id="error" role="alert"></p>
      <button type="submit">Submit registration</button>
    </form>
  </main>
</body>
</html>