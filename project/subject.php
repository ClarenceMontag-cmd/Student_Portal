<?php

session_start();
include "link.php";

$student_number = "202311217";

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST['action'] ?? '';
    $type = $_POST['type'] ?? '';
    $course_code = preg_replace('/\s+/', ' ', trim($_POST['course_code'] ?? ''));
    $id = $_POST['id'] ?? null;
    $identifier = $_POST['entry_id'] ?? null;

    // Map type to table and ID column
    $tableMap = [
        "activity" => ["table" => "activities", "id_col" => "Activity_num"],
        "quiz" => ["table" => "quizzes", "id_col" => "quiz_id"],
        "exam" => ["table" => "exam", "id_col" => "exam_id"]
    ];
  

    if (!isset($tableMap[$type])) {
        die("Invalid type selected.");
    }
  
    $table = $tableMap[$type]['table'];
    $id_col = $tableMap[$type]['id_col'];
  
    // Collect data only if needed
    $title = $_POST['title'] ?? null;
    $assessment_day = $_POST['date'] ?? null;
    $score = isset($_POST['score']) ? intval($_POST['score']) : null;
  

    // Action handling
    if ($action === "add" && $identifier && $assessment_day && $score !== null) {
        $stmt = $conn->prepare("INSERT INTO $table ($id_col, Course_code, Student_number, assessment_day, score, title) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssis", $identifier, $course_code, $student_number, $assessment_day, $score, $title);
        $stmt->execute();

    }

        if ($action === "delete" && $id) {
          error_log("Deleting: id=$id, student=$student_number, course=$course_code");

          $stmt = $conn->prepare("DELETE FROM $table WHERE $id_col = ? AND Student_number = ? AND Course_code = ?");
          $stmt->bind_param("sss", $id, $student_number, $course_code);
          $stmt->execute();
      }
      
      if ($action === "update" && $id && $title && $assessment_day && $score !== null) {
        $stmt = $conn->prepare("UPDATE $table SET title = ?, assessment_day = ?, score = ? WHERE $id_col = ? AND Student_number = ? AND Course_code = ?");
          $stmt->bind_param("ssisss", $title, $assessment_day, $score, $id, $student_number, $course_code);
          $stmt->execute();
      }
      

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/> 
  <link rel="stylesheet" href="index.css"/>
  <title>Course Subject</title>
</head>
<body>
  <section class="sub-header">
    <nav id="top-header">
      <a href="index.php" class="logo"><img src="HomePageLogo.png" alt="logo"></a>
      <div class="nav-bar">
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="subject.php">Subjects</a></li>
          <li><a href="sched.php">Schedule</a></li>
          <li><a href="profile.php">Profile</a></li>
          <li>
          <form method="GET" action="search.php" style="display: flex; align-items: center;">
          <input type="text" name="query" placeholder="Search..." required>
          <button type="submit" style="background: none; border: none; cursor: pointer;">
          <ion-icon name="search-circle-sharp"></ion-icon>
          </button>
          </form>
          </li>
        </ul>
      </div>
    </nav>
  </section>

  <section class="min-header">
    <div class="head">
      <h2>Erudite</h2>
      <p>Track your academic progress now!</p>
    </div>

    <section class="sec">
      <!-- Add Record Form -->
      <div class="class">
        <h1>Add a record</h1>
        <?php
        // Populate course dropdown
        $subject_options = "";
        $subject_stmt = $conn->prepare("SELECT course_code FROM subject WHERE student_number = ?");
        $subject_stmt->bind_param("s", $student_number);
        $subject_stmt->execute();
        $subject_result = $subject_stmt->get_result();

        while ($subject_row = $subject_result->fetch_assoc()) {
            $code = htmlspecialchars($subject_row['course_code']);
            $subject_options .= "<option value='$code'>$code</option>";
        }
        ?>
        <form method="POST">
        <select name="type" required>
             <option value="" disabled selected>Select Type</option>
             <option value="activity">Activity</option>
             <option value="quiz">Quiz</option>
             <option value="exam">Exam</option>
          </select>
          <input type="text" name="entry_id" placeholder="Activity/Quiz/Exam ID" required />
          <select name="course_code" required>
          <option value="" disabled selected>Select Course Code</option>
          <?= $subject_options ?>
          </select>
          <input type="text" name="title" placeholder="Title" required />
          <input type="date" name="date" required />
          <input type="number" name="score" placeholder="Score" required />
          <input type="hidden" name="action" value="add" />
          <button type="submit">Add</button>
        </form>
      </div>

      <!-- Record Table -->
      <div class="rec">
        <h2>All Records</h2>
        <table border="1">
          <tr>
            <th>TYPE</th>
            <th>COURSE CODE</th>
            <th>TITLE</th>
            <th>DATE</th>
            <th>SCORE</th>
            <th>ACTIONS</th>
          </tr>
          <?php
          $tables = [
              'activities' => ['type' => 'activity', 'id_col' => 'activity_num'],
              'quizzes' => ['type' => 'quiz', 'id_col' => 'quiz_id'],
              'exam' => ['type' => 'exam', 'id_col' => 'exam_id']
          ];

          foreach ($tables as $table => $meta) {
              $label = ucfirst($meta['type']);
              $stmt = $conn->prepare("
                  SELECT $table.*, subject.course_code 
                  FROM $table
                  INNER JOIN subject ON $table.course_code = subject.course_code
                  WHERE $table.student_number = ?
              ");
              $stmt->bind_param("s", $student_number);
              $stmt->execute();
              $result = $stmt->get_result();

              while ($row = $result->fetch_assoc()) {
                $entryId = $row[$meta['id_col']] ?? '';
                $courseCode = $row['course_code'] ?? '';
                $title = $row['title'] ?? '';
                $assessmentDay = $row['assessment_day'] ?? '';
                $score = array_key_exists('score', $row) ? $row['score'] : '';
            
                echo "<tr>
                <td>$label</td>
                <td>$courseCode</td>
                <td>$title</td>
                <td>$assessmentDay</td>
                <td>$score</td>
                        <td>
                          <!-- Delete Form -->
                          <form method='POST' style='display:inline;'>
                            <input type='hidden' name='id' value='$entryId' />
                            <input type='hidden' name='type' value='{$meta['type']}' />
                            <input type='hidden' name='action' value='delete' />
                            <input type='hidden' name='course_code' value='" . 
                            htmlspecialchars(trim(preg_replace('/\s+/', ' ', $courseCode))) . "' />
                            <button type='submit'>Delete</button>
                          </form>
                          <!-- Update Form -->
                          <form method='POST' style='display:inline;'>
                            <input type='hidden' name='id' value='$entryId' />
                            <input type='hidden' name='type' value='{$meta['type']}' />
                            <input type='hidden' name='action' value='update' />
                            <input type='hidden' name='course_code' value='$courseCode' />
                            <input type='text' name='title' value='$title' required />
                            <input type='date' name='date' value='$assessmentDay' required />
                            <input type='number' name='score' value='$score' required />
                            <button type='submit'>Update</button>
                          </form>
                        </td>
            </tr>";
            
            }
            
              }
          ?>
        </table>
      </div>
    </section>
  </section>
</body>
</html>