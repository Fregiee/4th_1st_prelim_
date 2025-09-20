<?php
require_once __DIR__ . '../classes/database.php';

// Create database object
$db = new Database();


?>
<!DOCTYPE html>
<html>
<head>
  
</head>
<body>
   <h1>Register user</h1>

    <style>
    #course-dropdown {
      display: none; 
      margin-top: 8px;
    }
    </style>

    <form action="../core/handleforms.php" method="POST">
        <p>
            <label for="name">name</label>
            <input type="text" name="name">
        </p>
        <p>
            <label for="email">email</label>
            <input type="text" name="email">
        </p>
        <p>
            <label for="password">password</label>
            <input type="password" name="password"><br>
        </p>
        <p>Choose user type:</p>
        <input type="radio" id="student" name="user_type" value="0" checked>
        <label for="student">Student</label><br>

        <select id="course-dropdown" name="course">
            <option value="">Select a course</option>
            <option value="BS Comsci">BS Comsci</option>
            <option value="BS IT">BS IT</option>
        </select>

        <input type="radio" id="admin" name="user_type" value="1">
        <label for="admin">Admin</label><br><br>

        <input type="submit" name="registerUserBtn">
    </form>
    <a href="student/studentlogin.php"> Student Login</a>
    <a href="admin/adminlogin.php"> Admin Login</a>

    <script>
    const studentRadio = document.getElementById('student');
    const teacherRadio = document.getElementById('teacher');
    const courseDropdown = document.getElementById('course-dropdown');

    function toggleDropdown() {
      if (studentRadio.checked) {
        courseDropdown.style.display = 'block';
      } else {
        courseDropdown.style.display = 'none';
      }
    }

    // Run on page load in case "student" is pre-checked
    toggleDropdown();

    // Add event listeners
    studentRadio.addEventListener('change', toggleDropdown);
    teacherRadio.addEventListener('change', toggleDropdown);
  </script>
</body>
</html>