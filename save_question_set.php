<?php
session_start();
// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: account.html');
    exit();
}

// Define lecturer-course mapping
$lecturerCourses = [
    '10001' => ['BIC3254', 'BIC1233'], // Dr. Sukhminder - Web Programming & HCI
    '10002' => ['BBB1033'], // Dr. Soo Xin Lin - Macroeconomics
    '10003' => ['BIC2134'], // Dr. Ismail - Operating System
    '10004' => ['BIC2353']  // Dr. Ancy - Cloud Computing Application System
];

try {
    $pdo = new PDO('mysql:host=localhost;dbname=examgen;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $course_id = (int)$_POST['course_id'];
    $section_id = (int)$_POST['section_id'];
    $texts = $_POST['subq_text'] ?? [];
    $marks = $_POST['subq_marks'] ?? [];

    // Check if lecturer has access to this course
    $stmt = $pdo->prepare("SELECT code FROM courses WHERE id = ?");
    $stmt->execute([$course_id]);
    $courseCode = $stmt->fetchColumn();
    
    $allowedCourses = $lecturerCourses[$_SESSION['staff_id']] ?? [];
    if (!in_array($courseCode, $allowedCourses)) {
        throw new RuntimeException("You don't have permission to add questions for this course.");
    }

    $total = array_sum($marks);
    if ($total != 25) {
        throw new RuntimeException("The sub-questions must total exactly 25 marks. You entered {$total}.");
    }

    $stmt = $pdo->prepare("
        INSERT INTO questions (course_id, section_id, text, marks, difficulty, active)
        VALUES (?, ?, ?, ?, 'med', 1)
    ");

    foreach ($texts as $i => $t) {
        $stmt->execute([$course_id, $section_id, $t, (int)$marks[$i]]);
    }

    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <title>Question Set Saved - UCSI</title>
      <link rel="stylesheet" href="style.css">
    </head>
    <body>
      <div class="container">
        <h1>Question Set Saved!</h1>
        <p><strong>Added by:</strong> <?= htmlspecialchars($_SESSION['staff_name']) ?></p>
        <p>Total = 25 marks ✓</p>
        <a href="add_question.php" class="btn">Add Another Set</a>
        <a href="mainpage.html" class="back-btn">← Back to Dashboard</a>
      </div>
      <div class="footer">
        <p>&copy; 2025 UCSI University Staff Portal</p>
      </div>
    </body>
    </html>
    <?php

} catch (Throwable $e) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <title>Error - UCSI</title>
      <link rel="stylesheet" href="style.css">
    </head>
    <body>
      <div class="container">
        <h1>Error Saving Question Set</h1>
        <p><?= htmlspecialchars($e->getMessage()) ?></p>
        <a href="add_question.php" class="back-btn">← Try Again</a>
        <a href="mainpage.html" class="back-btn">← Back to Dashboard</a>
      </div>
      <div class="footer">
        <p>&copy; 2025 UCSI PaperLab</p>
      </div>
    </body>
    </html>
    <?php
}
?>