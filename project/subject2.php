<?php
session_start();
include "link.php";

// Initialize activity list
if (!isset($_SESSION['activities'])) {
    $_SESSION['activities'] = [];
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $type = $_POST['type'];
        $title = $_POST['title'];
        $date = $_POST['date'];
        $score = $_POST['score'];

        // Store in session
        $new = [
            'type' => $type,
            'title' => $title,
            'date' => $date,
            'score' => $score
        ];
        $_SESSION['activities'][] = $new;

        // Prepare values for database insertion
        $activity_name = $quiz_name = $exam_name = "";

        if ($type === 'Activity') {
            $activity_name = $title;
        } elseif ($type === 'Quiz') {
            $quiz_name = $title;
        } elseif ($type === 'Exam') {
            $exam_name = $title;
        }

        $day_of_assessment = $date;

        // Insert into subject table
        $stmt = $conn->prepare("INSERT INTO subject (activity_name, quiz_name, exam_name, day_of_assessment, score) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $activity_name, $quiz_name, $exam_name, $day_of_assessment, $score);
        $stmt->execute();
        $stmt->close();
    }

    if (isset($_POST['delete'])) {
        unset($_SESSION['activities'][$_POST['delete']]);
        $_SESSION['activities'] = array_values($_SESSION['activities']);
    }

    if (isset($_POST['edit'])) {
        $_SESSION['edit_index'] = $_POST['edit'];
    }

    if (isset($_POST['update'])) {
        $index = $_POST['index'];
        $_SESSION['activities'][$index] = [
            'type' => $_POST['type'],
            'title' => $_POST['title'],
            'date' => $_POST['date'],
            'score' => $_POST['score']
        ];
        unset($_SESSION['edit_index']);
    }

    if (isset($_POST['cancel'])) {
        unset($_SESSION['edit_index']);
    }
}
?>

    
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
      <link rel="stylesheet" href="index.css" />
      <title>Course Subject</title>
    </head>
    <body>
    
    <section class="sb-header">
      <nav id="top-header">
        <a href="#" class="logo"><img src="HomePageLogo.png" /></a>
        <div class="nav-bar">
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="subject.php">Subjects</a></li>
            <li><a href="sched.php">Schedule</a></li>
            <li><a href="#">Profile</a></li>
          </ul>
        </div>
      </nav>
    </section>
    
    <section class="sec">
      <div class="class">
        <h1>Understanding The Self</h1>
      </div>
    
      <section class="section">
        <div class="rec">
            <h2>All Records</h2>
            <table border="1">
              <tr>
                <th>TYPE</th>
                <th>TITLE</th>
                <th>DATE</th>
                <th>SCORE</th>
                <th>ACTIONS</th>
              </tr>    
    
      </section>
    </section>
    
    </body>
    </html>
    