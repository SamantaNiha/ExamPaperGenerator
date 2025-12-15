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

$pdo = new PDO('mysql:host=localhost;dbname=examgen;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

// Get courses based on logged in staff
$allowedCourses = $lecturerCourses[$_SESSION['staff_id']] ?? [];

if (empty($allowedCourses)) {
    die('No courses assigned to your account. Please contact administrator.');
}

// Fetch only allowed courses from DB
$placeholders = implode(',', array_fill(0, count($allowedCourses), '?'));
$stmt = $pdo->prepare("SELECT id, code, name FROM courses WHERE code IN ($placeholders) ORDER BY code");
$stmt->execute($allowedCourses);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sections = $pdo->query("SELECT id, course_id, label, required_marks FROM question_sections ORDER BY course_id, position")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Add Question Set</title>
  <style>
    /* General page background */
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: linear-gradient(to right, #800000, #cc0000);
      min-height: 100vh;   /* allow scrolling */
    }

    body {
    /* Remove min-height: 100vh */
      margin: 0;
      font-family: Arial, sans-serif;
      background: linear-gradient(to right, #800000, #cc0000);
    padding-bottom: 80px; /* space for footer */
      /* min-height removed */
    }

    .container {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0px 4px 12px rgba(0,0,0,0.2);
      width: 500px;
      text-align: center;
      margin: 70px auto 70px auto;
      /* You can add extra bottom margin if needed */
      margin-bottom: 20px;
    }

    .footer {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      text-align: center;
      background: #800000;
      color: #fff;
      padding: 15px 0;
      z-index: 1000; /* make sure footer is on top */
    }


    /* Container */
    .container {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0px 4px 12px rgba(0,0,0,0.2);
      width: 500px;
      text-align: center;
      margin: 70px auto 70px auto; /* center horizontally, spacing top & bottom */
    }

    .container h1 {
      margin-bottom: 15px;
      color: #333;
    }

    /* Form group */
    .form-group {
      margin-bottom: 20px;
      text-align: left;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
      color: #333;
    }

    input, textarea, select {
      width: 100%;
      padding: 10px;
      border: 1px solid #aaa;
      border-radius: 6px;
      outline: none;
      font-size: 14px;
    }

    input:focus, textarea:focus, select:focus {
      border-color: #800000;
      box-shadow: 0 0 5px rgba(128,0,0,0.5);
    }

    /* Buttons */
    .btn {
      background: #800000;
      color: #fff;
      border: none;
      padding: 12px 18px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 15px;
      font-weight: bold;
      width: 100%;
      transition: background 0.3s;
      margin-top: 10px;
    }

    .btn:hover {
      background: #cc0000;
    }

    /* Sub-question styling */
    .subq {
      border: 1px solid #ddd;
      padding: 15px;
      margin-top: 15px;
      border-radius: 8px;
      text-align: left;
      background: #fafafa;
    }

    /* Footer Fixed at Bottom */
    .footer {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      text-align: center;
      background: #800000;
      color: #fff;
      padding: 15px 0;
    }

    /* Back Button */
    .back-btn {
      display: inline-block;
      margin-top: 15px;
      padding: 10px 18px;
      background: black;
      color: #fff;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.3s;
    }
    .back-btn:hover {
      background: #333;
    }
  </style>
</head>
<body>
<div class="container">
<h1>Add Question Set (25 Marks)</h1>
<p>Welcome, <?= htmlspecialchars($_SESSION['staff_name']) ?>!</p>

<form method="post" action="save_question_set.php">
  <label>Course
    <select name="course_id" id="courseSelect" required>
      <option value="">-- Select Course --</option>
      <?php foreach ($courses as $c): ?>
        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['code']." – ".$c['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>

  <label>Section
    <select name="section_id" id="sectionSelect" required>
      <option value="">-- Select Section --</option>
      <?php foreach ($sections as $s): ?>
        <option data-course="<?= $s['course_id'] ?>" value="<?= $s['id'] ?>">
          <?= htmlspecialchars($s['label']." (".$s['required_marks']." marks total)") ?>
        </option>
      <?php endforeach; ?>
    </select>
  </label>

  <div id="subQuestions">
    <div class="subq">
      <label>Sub-question (a)</label>
      <textarea name="subq_text[]" rows="3" required></textarea>
      <label>Marks</label>
      <input type="number" name="subq_marks[]" min="1" required>
    </div>
  </div>

  <button type="button" class="btn" onclick="addSubQ()">+ Add Sub-question</button>
  <br>
  <button type="submit" class="btn">Save Question Set</button>

</form>

<a href="mainpage.html" class="back-btn">← Go Back</a>
</div>

<div class="footer">
  <p>&copy; 2025 UCSI PaperLab</p>
</div>

<script>
let labels = ['a','b','c','d','e','f'];
let count = 1;

function addSubQ(){
  if(count >= labels.length) return;
  let container = document.getElementById('subQuestions');
  let div = document.createElement('div');
  div.className = 'subq';
  div.innerHTML = `
    <label>Sub-question (${labels[count]})</label>
    <textarea name="subq_text[]" rows="3" required></textarea>
    <label>Marks</label>
    <input type="number" name="subq_marks[]" min="1" required>
  `;
  container.appendChild(div);
  count++;
}

// Filter sections by course
const courseSelect = document.getElementById('courseSelect');
const sectionSelect = document.getElementById('sectionSelect');
function filterSections() {
  const cid = courseSelect.value;
  for (let opt of sectionSelect.options) {
    if (!opt.value) continue;
    opt.style.display = (opt.getAttribute('data-course') === cid) ? '' : 'none';
  }
  sectionSelect.value = '';
}
courseSelect.addEventListener('change', filterSections);
filterSections();
</script>
</body>
</html>