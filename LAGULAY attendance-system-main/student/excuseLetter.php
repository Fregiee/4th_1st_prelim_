<?php
require_once __DIR__ . '/../classes/database.php';
session_start();

// Replace this with your actual session logic for logged-in student
$userId = (int) $_GET['user_id']; 

if (!$userId) {
    die("You must be logged in to submit an excuse letter.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submit Excuse Letter</title>
</head>
<body>
    <h1>Submit Excuse Letter</h1>
    <form method="POST" action="../core/handleForms.php">
        <textarea name="letter" rows="5" cols="50" placeholder="Write your excuse here..." required></textarea><br><br>
        <input type="hidden" name="user_id" value="<?= htmlspecialchars($userId) ?>">
        <button type="submit" name="submitExcuseLetterBtn">Submit</button>
    </form>
</body>
</html>
