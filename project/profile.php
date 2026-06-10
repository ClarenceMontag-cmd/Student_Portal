<?php 
  session_start();
  include "link.php";

  // For demo purposes, using hardcoded student info
  $student_number = '202311217';
  $full_name = 'Clarence Jay Montag';
  $course = 'BSCS';
  $section = '2-3';
  $contact = '09478298219';

  // Add Subject
  if (isset($_POST['add_subject'])) {
    $course_code = trim($_POST['course_code']);
    if (!empty($course_code)) {
      $stmt = $conn->prepare("INSERT INTO subject (course_code, student_number) VALUES (?, ?)");
      $stmt->bind_param("ss", $course_code, $student_number);
      $stmt->execute();
      $stmt->close();
    }
  }

// Delete Subject + related records
if (isset($_GET['delete'])) {
  $course_code = $_GET['delete'];

  // Delete related activities
  $stmt = $conn->prepare("DELETE FROM activities WHERE Course_code = ?");
  $stmt->bind_param("s", $course_code);
  $stmt->execute();
  $stmt->close();

  // Delete related quizzes
  $stmt = $conn->prepare("DELETE FROM quizzes WHERE Course_code = ?");
  $stmt->bind_param("s", $course_code);
  $stmt->execute();
  $stmt->close();

  // Delete related exams
  $stmt = $conn->prepare("DELETE FROM exam WHERE Course_code = ?");
  $stmt->bind_param("s", $course_code);
  $stmt->execute();
  $stmt->close();

  // 🔥 Delete related schedules
  $stmt = $conn->prepare("DELETE FROM schedules WHERE Course_code = ?");
  $stmt->bind_param("s", $course_code);
  $stmt->execute();
  $stmt->close();

  // Finally delete the subject
  $stmt = $conn->prepare("DELETE FROM subject WHERE course_code = ? AND student_number = ?");
  $stmt->bind_param("ss", $course_code, $student_number);
  $stmt->execute();
  $stmt->close();
}


// Update schedules
//$stmt = $conn->prepare("UPDATE schedules SET course_code = ? WHERE c  ourse_code = ?");
//$stmt->bind_param("ss", $new_code, $original_code);
//$stmt->execute();
//$stmt->close();

// Update activities
//$stmt = $conn->prepare("UPDATE activities SET course_code = ? WHERE course_code = ?");
//$stmt->bind_param("ss", $new_code, $original_code);
//$stmt->execute();
//$stmt->close();

// Update quizzes
//$stmt = $conn->prepare("UPDATE quizzes SET course_code = ? WHERE course_code = ?");
//$stmt->bind_param("ss", $new_code, $original_code);
//$stmt->execute();
//$stmt->close();

// Update exams
//$stmt = $conn->prepare("UPDATE exam SET course_code = ? WHERE course_code = ?");
//$stmt->bind_param("ss", $new_code, $original_code);
//$stmt->execute();
//$stmt->close();


  // Fetch Enrolled Subjects
  $subjects = [];
  $stmt = $conn->prepare("SELECT course_code FROM subject WHERE student_number = ?");
  $stmt->bind_param("s", $student_number);
  $stmt->execute();
  $result = $stmt->get_result();
  while ($row = $result->fetch_assoc()) {
    $subjects[] = $row['course_code'];
  }
  $stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="index.css" />
  <title>Profile</title>
  <style>
    .subject-form input[type="text"] {
      width: 100px;
      padding: 4px;
      margin-right: 5px;
    }
    .subject-form {
      display: flex;
      align-items: center;
      gap: 5px;
      margin-bottom: 5px;
    }
    .subject-form button {
      padding: 3px 8px;
    }
  </style>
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
    <div class="stud-pro">
      <h2>Student Profile</h2>
    </div>

    <!-- Add Subject Form -->
    <form method="POST" action="" class="subject-form">
      <input type="text" name="course_code" placeholder="New Subject" required>
      <button type="submit" name="add_subject">Add</button>
    </form>

    <table class="pro">
      <tr>
        <th>Full Name</th>
        <th>Student Number</th>
        <th>Course</th>
        <th>Section</th>
        <th>Enrolled Subject</th>
        <th>Contact Number</th>
      </tr>
      <tr>
        <td><?= htmlspecialchars($full_name) ?></td>
        <td><?= htmlspecialchars($student_number) ?></td>
        <td><?= htmlspecialchars($course) ?></td>
        <td><?= htmlspecialchars($section) ?></td>
        <td>
          <?php if (empty($subjects)): ?>
            <em>No subjects enrolled.</em>
          <?php else: ?>
            <?php foreach ($subjects as $sub): ?>
              <form method="POST" action="" class="subject-form">
                <input type="hidden" name="original_code" value="<?= htmlspecialchars($sub) ?>">
                <input type="text" name="new_code" value="<?= htmlspecialchars($sub) ?>" required>
                <!--<button type="submit" name="update_subject">Edit</button>-->
                <a href="?delete=<?= urlencode($sub) ?>" onclick="return confirm('Are you sure you want to delete this subject?')">Delete</a>
              </form>
            <?php endforeach; ?>
          <?php endif; ?>
        </td>
        <td><?= htmlspecialchars($contact) ?></td>
      </tr>
    </table>
  </section>
</body>
</html>
