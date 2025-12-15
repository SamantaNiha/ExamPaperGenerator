<?php
session_start();
// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: account.html');
    exit();
}

ini_set('display_errors', '1');
error_reporting(E_ALL);

require 'vendor/autoload.php'; // for PHPWord

// Define lecturer-course mapping
$lecturerCourses = [
    '10001' => ['BIC3254', 'BIC1233'], // Dr. Sukhminder - Web Programming & HCI
    '10002' => ['BBB1033'], // Dr. Soo Xin Lin - Macroeconomics
    '10003' => ['BIC2134'], // Dr. Ismail - Operating System
    '10004' => ['BIC2353']  // Dr. Ancy - Cloud Computing Application System
];

// Convert number to words (1–20 basic mapping)
function numToWords($num) {
    $words = [
        1=>'ONE',2=>'TWO',3=>'THREE',4=>'FOUR',5=>'FIVE',
        6=>'SIX',7=>'SEVEN',8=>'EIGHT',9=>'NINE',10=>'TEN',
        11=>'ELEVEN',12=>'TWELVE',13=>'THIRTEEN',14=>'FOURTEEN',
        15=>'FIFTEEN',16=>'SIXTEEN',17=>'SEVENTEEN',18=>'EIGHTEEN',
        19=>'NINETEEN',20=>'TWENTY'
    ];
    return $words[$num] ?? $num;
}

// Replace numbers in question text with "WORD (digit)"
function formatNumbersInText($text) {
    return preg_replace_callback('/\b(\d+)\b/', function($m) {
        $num = (int)$m[1];
        $word = numToWords($num);
        return "{$word}({$num})";
    }, $text);
}

// Fetch POST data
$courseCode = $_POST['course_code'] ?? '';
$examSession  = $_POST['exam_session'] ?? '';

try {
    // Check if lecturer has access to this course
    $allowedCourses = $lecturerCourses[$_SESSION['staff_id']] ?? [];
    if (!in_array($courseCode, $allowedCourses)) {
        throw new RuntimeException("You don't have permission to generate exams for this course.");
    }

    $pdo = new PDO('mysql:host=localhost;dbname=examgen;charset=utf8mb4','root','',[
        PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION
    ]);

    // Load course
    $stmt = $pdo->prepare("SELECT id, name FROM courses WHERE code=?");
    $stmt->execute([$courseCode]);
    $course = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$course) throw new RuntimeException("Unknown course.");

    // Load sections
    $sections = $pdo->prepare("SELECT id,label,required_marks,position FROM question_sections WHERE course_id=? ORDER BY position");
    $sections->execute([$course['id']]);
    $sections = $sections->fetchAll(PDO::FETCH_ASSOC);

    // Load questions
    $q = $pdo->prepare("SELECT * FROM questions WHERE course_id=? AND active=1");
    $q->execute([$course['id']]);
    $bank = $q->fetchAll(PDO::FETCH_ASSOC);

    if (!$bank) throw new RuntimeException("No questions available.");

    shuffle($bank);
    $chosen = [];
    $grandTotal = 0;

    // Generate sets
    foreach ($sections as $sec) {
        $target = (int)$sec['required_marks'];
        $pool = array_values(array_filter($bank, fn($q) => (int)$q['section_id'] === (int)$sec['id']));
        if (!$pool) throw new RuntimeException("No questions found for {$sec['label']}.");

        $foundSet = null;
        for ($tries=0; $tries<1000 && !$foundSet; $tries++) {
            shuffle($pool);
            $set = [];
            $sum = 0;
            foreach ($pool as $row) {
                if ($sum + (int)$row['marks'] <= $target) {
                    $set[] = $row;
                    $sum += (int)$row['marks'];
                    if ($sum === $target) break;
                }
            }
            if ($sum === $target) $foundSet = $set;
        }

        if (!$foundSet) throw new RuntimeException("Could not find a valid set for {$sec['label']}.");

        foreach ($foundSet as &$pq) {
            $pq['text'] = formatNumbersInText($pq['text']);
        }

        $chosen[$sec['id']] = $foundSet;
        $grandTotal += array_sum(array_column($foundSet,'marks'));
    }

    if ($grandTotal !== 100) {
        throw new RuntimeException("Generated exam total is {$grandTotal}, expected 100.");
    }

    // Save exam_paper
    $pdo->beginTransaction();
    $pdo->prepare("INSERT INTO exam_papers(course_id,generated_by) VALUES (?,?)")
        ->execute([$course['id'], $_SESSION['staff_name']]);
    $paperId = (int)$pdo->lastInsertId();

    $insPQ = $pdo->prepare("INSERT INTO exam_paper_questions(paper_id,question_id,section_id,position) VALUES (?,?,?,?)");
    foreach ($sections as $sec) {
        $pos = 1;
        foreach ($chosen[$sec['id']] as $qq) {
            $insPQ->execute([$paperId,$qq['id'],$sec['id'],$pos++]);
        }
    }
    $pdo->commit();

    // Render DOCX
    $tpl = new \PhpOffice\PhpWord\TemplateProcessor(__DIR__.'/templates/hci_final_template2.docx');
    $tpl->setValue('course_code', $courseCode);
    $tpl->setValue('course_name', $course['name']);
    $tpl->setValue('exam_session', $examSession);

    foreach ($sections as $i=>$sec) {
        $block = 'Q'.($i+1);
        $subqLetter = 'a';
        $texts = [];
        foreach ($chosen[$sec['id']] as $qq) {
            $texts[] = "($subqLetter) ".$qq['text']." [{$qq['marks']} marks]";
            $subqLetter++;
        }
        $tpl->setValue($block, implode("\n\n", $texts));
        $tpl->setValue($block.'_total', (string)$sec['required_marks']);
    }

    $outDir = __DIR__."/out";
    if (!is_dir($outDir)) mkdir($outDir,0777,true);
    $out = "$outDir/{$courseCode}-FinalExam-{$paperId}.docx";
    $tpl->saveAs($out);

    // ✅ Now show styled page instead of raw echo
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Exam Generated - UCSI</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
      <div class="container">
        <h1>Exam Paper Generated</h1>
        <p><strong>Generated by:</strong> <?= htmlspecialchars($_SESSION['staff_name']) ?></p>
        <p><strong>Course:</strong> <?= htmlspecialchars($course['name']) ?> (<?= htmlspecialchars($courseCode) ?>)</p>
        <p><strong>Exam Session:</strong> <?= htmlspecialchars($examSession) ?></p>
        <p><strong>Total Marks:</strong> <?= $grandTotal ?></p>
        <p><a class="btn" href="out/<?= basename($out) ?>">📥 Download DOCX</a></p>
        <a href="mainpage.html" class="back-btn">← Back to Dashboard</a>
      </div>
      <div class="footer">
        <p>&copy; 2025 UCSI PaperLab</p>
      </div>
    </body>
    </html>
    <?php

} catch(Throwable $e) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <title>Error - Exam Generator</title>
      <link rel="stylesheet" href="style.css">
    </head>
    <body>
      <div class="container">
        <h1>Error Generating Paper</h1>
        <p><?= htmlspecialchars($e->getMessage()) ?></p>
        <a href="index.php" class="back-btn">← Try Again</a>
        <a href="mainpage.html" class="back-btn">← Back to Dashboard</a>
      </div>
      <div class="footer">
        <p>&copy; 2025 UCSI University Staff Portal</p>
      </div>
    </body>
    </html>
    <?php
}