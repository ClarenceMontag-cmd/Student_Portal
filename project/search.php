<?php
session_start();
include "link.php";

$sched_result = $quiz_result = $activity_result = $exam_result = $subj_result = $student_result = null;
$search = "";

if (isset($_GET['query'])) {
    $search = trim($_GET['query']);
    $search = mysqli_real_escape_string($conn, $search);

    // Search in schedules
    $sched_sql = "SELECT * FROM schedules WHERE day_of_week LIKE '%$search%' 
        OR Instructor_name LIKE '%$search%'
        OR Course_code LIKE '%$search%'
        OR sched_time LIKE '%$search%'";
    $sched_result = mysqli_query($conn, $sched_sql);

    // Search in quizzes
    $quiz_sql = "SELECT * FROM quizzes WHERE quiz_id LIKE '%$search%' 
        OR assessment_day LIKE '%$search%'
        OR Course_code LIKE '%$search%'
        OR title LIKE '%$search%'
        OR score LIKE '%$search%'";
    $quiz_result = mysqli_query($conn, $quiz_sql);

    // Search in activities
    $activity_sql = "SELECT * FROM activities WHERE Activity_num LIKE '%$search%' 
        OR assessment_day LIKE '%$search%'
        OR Course_code LIKE '%$search%'
        OR title LIKE '%$search%'
        OR score LIKE '%$search%'";
    $activity_result = mysqli_query($conn, $activity_sql);

    // Search in exam
    $exam_sql = "SELECT * FROM exam WHERE exam_id LIKE '%$search%' 
        OR assessment_day LIKE '%$search%'
        OR Course_code LIKE '%$search%'
        OR title LIKE '%$search%'
        OR score LIKE '%$search%'";
    $exam_result = mysqli_query($conn, $exam_sql);

    // Search in subject
    $subj_sql = "SELECT * FROM subject WHERE Course_code LIKE '%$search%' 
        OR Student_number LIKE '%$search%'";
    $subj_result = mysqli_query($conn, $subj_sql);

    $student_sql = "SELECT * FROM student_info WHERE Student_number LIKE '%$search%' 
    OR Full_Name LIKE '%$search%'
    OR section LIKE '%$search%'
    OR Course LIKE '%$search%'
    OR Contact_number LIKE '%$search%'";
    $student_result = mysqli_query($conn, $student_sql);
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>

<section class="header">
    <nav id="top-header">
        <a href="index.php" class="logo"><img src="HomePageLogo.png"></a> 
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
    <div class="search">
    <h2>Search Results for "<?php echo htmlspecialchars($search); ?>"</h2>
    </div>
    <div class="results-frame">

<?php if ($sched_result && mysqli_num_rows($sched_result) > 0): ?>
    <div class="ul">
        <h3>Schedule</h3>
        <ul>
        <?php while ($row = mysqli_fetch_assoc($sched_result)): ?>
            <li><?= htmlspecialchars($row['day_of_week']) ?> - <?= htmlspecialchars($row['Course_code']) ?> -
            <?= htmlspecialchars($row['sched_time']) ?> -  <?= htmlspecialchars($row['Instructor_name']) ?></li>
        <?php endwhile; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if ($quiz_result && mysqli_num_rows($quiz_result) > 0): ?>
    <div class="ul">
        <h3>Quizzes</h3>
        <ul>
        <?php while ($row = mysqli_fetch_assoc($quiz_result)): ?>
            <li><?= htmlspecialchars($row['quiz_id']) ?> - <?= htmlspecialchars($row['Course_code']) ?> - <?= htmlspecialchars($row['assessment_day']) ?> - <?= htmlspecialchars($row['score']) ?></li>
        <?php endwhile; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if ($activity_result && mysqli_num_rows($activity_result) > 0): ?>
    <div class="ul">
        <h3>Activities</h3>
        <ul>
        <?php while ($row = mysqli_fetch_assoc($activity_result)): ?>
            <li><?= htmlspecialchars($row['Activity_num']) ?> - <?= htmlspecialchars($row['Course_code']) ?> - <?= htmlspecialchars($row['assessment_day']) ?> - <?= htmlspecialchars($row['score']) ?></li>
        <?php endwhile; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if ($exam_result && mysqli_num_rows($exam_result) > 0): ?>
    <div class="ul">
        <h3>Exams</h3>
        <ul>
        <?php while ($row = mysqli_fetch_assoc($exam_result)): ?>
            <li><?= htmlspecialchars($row['exam_id']) ?> - <?= htmlspecialchars($row['Course_code']) ?> - <?= htmlspecialchars($row['assessment_day']) ?> - <?= htmlspecialchars($row['score']) ?></li>
        <?php endwhile; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if ($subj_result && mysqli_num_rows($subj_result) > 0): ?>
    <div class="ul">
        <h3>Subjects</h3>
        <ul>
        <?php while ($row = mysqli_fetch_assoc($subj_result)): ?>
            <li><?= htmlspecialchars($row['Course_code']) ?> - <?= htmlspecialchars($row['Student_number']) ?></li>
        <?php endwhile; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if ($student_result && mysqli_num_rows($student_result) > 0): ?>
    <div class="ul">
        <h3>Student Information</h3>
        <ul>
        <?php while ($row = mysqli_fetch_assoc($student_result)): ?>
            <li><?= htmlspecialchars($row['Full_Name']) ?> - <?= htmlspecialchars($row['Student_number']) ?> - <?= htmlspecialchars($row['Course']) ?> - <?= htmlspecialchars($row['section']) ?></li>
        <?php endwhile; ?>
        </ul>
    </div>
    <?php endif; ?>

<?php
    // Fallback: if no matches in ANY category
if (
    (!$sched_result || mysqli_num_rows($sched_result) == 0) &&
    (!$quiz_result || mysqli_num_rows($quiz_result) == 0) &&
    (!$activity_result || mysqli_num_rows($activity_result) == 0) &&
    (!$exam_result || mysqli_num_rows($exam_result) == 0) &&
    (!$subj_result || mysqli_num_rows($subj_result) == 0) &&
    (!$student_result || mysqli_num_rows($student_result) == 0)
): ?>
    <p style="text-align: center;">No results found for "<?php echo htmlspecialchars($search); ?>"</p>
    <?php endif; ?>

    </div>


    </section>
</body>
</html>
