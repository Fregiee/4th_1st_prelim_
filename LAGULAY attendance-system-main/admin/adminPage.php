<?php
require_once __DIR__ . '/../classes/database.php';

// Create database object
$db = new Database();

// Get course list and excuse list
$courselist = $db->getCourses();
$excuseList = $db->getAllExcuseLetters();

// Get selected course filter from GET and sanitize
$selectedCourse = isset($_GET['course_filter']) ? trim($_GET['course_filter']) : '';

// If a course filter is selected, filter $excuseList by the users.course value
if ($selectedCourse !== '') {
    $excuseList = array_values(array_filter($excuseList, function($excuse) use ($selectedCourse) {
        // compare trimmed exact values (matches what was stored in users.course)
        return isset($excuse['course']) && trim($excuse['course']) === $selectedCourse;
    }));
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Page</title>
</head>
<body>
    <h1>Welcome Admin</h1>

    <!-- Show Courses -->
    <?php if ($courselist): ?>
        <ul>
            <?php foreach ($courselist as $course): ?>
                <li>
                    ID: <?= htmlspecialchars($course['id']) ?> -
                    Subject: <?= htmlspecialchars($course['course_title']) ?> -
                    Year Level: <?= htmlspecialchars($course['year_level']) ?>
                    <a href="viewAttendance.php?course_id=<?= urlencode($course['id']) ?>">View Attendance</a>
                    <a href="admin/deleteCourse.php?course_id=<?= urlencode($course['id']) ?>">Delete</a>
                    <a href="admin/updateCourse.php?course_id=<?= urlencode($course['id']) ?>">Update</a>
                </li>
            <?php endforeach; ?>
        </ul>
        <a href="addCourse.php">
            <button>Add new Course</button>
        </a>
    <?php else: ?>
        <p>No records found.</p>
        <a href="addCourse.php">
            <button>Add new Course</button>
        </a>
    <?php endif; ?>

    <hr>

    <!-- Excuse Letters Section -->
    <h2>Excuse Letters</h2>

    <!-- Filter Dropdown (matches values used during registration in index.php) -->
    <form method="GET" action="">
        <label for="course_filter">Filter by Course:</label>
        <select name="course_filter" id="course_filter" onchange="this.form.submit()">
            <option value="">Show All</option>
            <option value="BS Comsci" <?= $selectedCourse === 'BS Comsci' ? 'selected' : '' ?>>BS Comsci</option>
            <option value="BS IT" <?= $selectedCourse === 'BS IT' ? 'selected' : '' ?>>BS IT</option>
        </select>
        <noscript><button type="submit">Filter</button></noscript>
    </form>
    <br>

    <?php if (!empty($excuseList)): ?>
        <form method="POST" action="../core/handleForms.php">
            <table border="1" cellpadding="6">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Excuse Letter</th>
                        <th>Current Status</th>
                        <th>Set New Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($excuseList as $excuse): ?>
                        <tr>
                            <td><?= htmlspecialchars($excuse['student_name']) ?></td>
                            <td><?= htmlspecialchars($excuse['course']) ?></td>
                            <td><?= nl2br(htmlspecialchars($excuse['letter'])) ?></td>
                            <td>
                                <?php 
                                    if ($excuse['approved'] == 1) {
                                        echo "✅ Approved";
                                    } elseif ($excuse['approved'] == 2) {
                                        echo "❌ Denied";
                                    } else {
                                        echo "⏳ Pending";
                                    }
                                ?>
                            </td>
                            <td>
                                <select name="approval[<?= htmlspecialchars($excuse['id']) ?>]">
                                    <option value="0" <?= $excuse['approved'] == 0 ? 'selected' : '' ?>>Pending</option>
                                    <option value="1" <?= $excuse['approved'] == 1 ? 'selected' : '' ?>>Approve</option>
                                    <option value="2" <?= $excuse['approved'] == 2 ? 'selected' : '' ?>>Deny</option>
                                </select>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <br>
            <button type="submit" name="updateExcuseApprovalBtn">Update Approvals</button>
        </form>
    <?php else: ?>
        <?php if ($selectedCourse !== ''): ?>
            <p>No excuse letters found for <strong><?= htmlspecialchars($selectedCourse) ?></strong>.</p>
        <?php else: ?>
            <p>No excuse letters submitted.</p>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>
