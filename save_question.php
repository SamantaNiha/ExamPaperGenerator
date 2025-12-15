<?php
// save_question.php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=examgen;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $stmt = $pdo->prepare("
        INSERT INTO questions (course_id, section_id, text, topic, difficulty, marks, active)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $_POST['course_id'],
        $_POST['section_id'],
        $_POST['text'],
        $_POST['topic'],
        $_POST['difficulty'],
        $_POST['marks'],
        $_POST['active']
    ]);

    echo "<h2>Question Added Successfully!</h2>";
    echo "<p><a href='add_question.php'>Add Another Question</a></p>";
    echo "<p><a href='index.html'>Go to Exam Generator</a></p>";

} catch (Throwable $e) {
    echo "<pre>Error: ".$e->getMessage()."</pre>";
}
