<?php
session_start();
// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: account.html');
    exit();
}

ini_set('display_errors', '1');
error_reporting(E_ALL);

require 'db_connect.php';

// Define lecturer-course mapping
$lecturerCourses = [
    '10001' => ['BIC3254', 'BIC1233'], // Dr. Sukhminder - Web Programming & HCI
    '10002' => ['BBB1033'], // Dr. Soo Xin Lin - Macroeconomics
    '10003' => ['BIC2134'], // Dr. Ismail - Operating System
    '10004' => ['BIC2353']  // Dr. Ancy - Cloud Computing Application System
];

// Get courses based on logged in staff
$allowedCourses = $lecturerCourses[$_SESSION['staff_id']] ?? [];

if (empty($allowedCourses)) {
    die('No courses assigned to your account. Please contact administrator.');
}

// Fetch only allowed courses from DB
$placeholders = implode(',', array_fill(0, count($allowedCourses), '?'));
$stmt = $pdo->prepare("SELECT code, name FROM courses WHERE code IN ($placeholders) ORDER BY code");
$stmt->execute($allowedCourses);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Exam Generator</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Generate Final Exam Paper</h1>
    <p>Welcome, <?= htmlspecialchars($_SESSION['staff_name']) ?>!</p>
    
    <form action="generate.php" method="post" class="exam-form">
      
      <!-- Institution Selector -->
      <div class="form-group">
        <label for="institution">UCSI Institution</label>
        <select name="institution" id="institution" required>
          <option value="">-- Select Institution --</option>
          <option value="university">UCSI University</option>
          <option value="college">UCSI College</option>
        </select>
      </div>

      <!-- Intake/Exam Session Selector -->
      <div class="form-group" id="intake-group" style="display: none;">
        <label for="exam_session">Exam Session</label>
        <select name="exam_session" id="exam_session" required>
          <!-- Will be populated by JS -->
        </select>
      </div>

      <!-- Course Selector -->
      <div class="form-group" id="course-group" style="display: none;">
        <label for="course_code">Course</label>
        <select name="course_code" id="course_code" required>
          <?php foreach ($courses as $c): ?>
            <option value="<?= htmlspecialchars($c['code']) ?>">
              <?= htmlspecialchars($c['code']." - ".$c['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- Submit button -->
      <button type="submit" class="btn">Generate Paper</button>
    </form>

    <!-- Back Button -->
    <a href="mainpage.html" class="back-btn">← Back</a>
  </div>
  
  <!-- JavaScript -->
  <script>
    const intakes = {
      university: ["May - Sep 2025"],
      college: ["May - Sep 2025"]
    };

    const institutionSelect = document.getElementById('institution');
    const intakeGroup = document.getElementById('intake-group');
    const intakeSelect = document.getElementById('exam_session');
    const courseGroup = document.getElementById('course-group');

    institutionSelect.addEventListener('change', function() {
      const inst = this.value;
      intakeSelect.innerHTML = '';

      if (inst && intakes[inst]) {
        intakes[inst].forEach(item => {
          const opt = document.createElement('option');
          opt.value = item;
          opt.textContent = item;
          intakeSelect.appendChild(opt);
        });
        intakeGroup.style.display = 'block';
        courseGroup.style.display = 'block';
      } else {
        intakeGroup.style.display = 'none';
        courseGroup.style.display = 'none';
      }
    });
  </script>

  <div class="footer">
    <p>&copy; 2025 UCSI PaperLab</p>
  </div>
</body>
</html>