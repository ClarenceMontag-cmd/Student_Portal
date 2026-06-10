<?php 

  session_start();
  include "link.php";

  $_SESSION['student_number'] = '202311217';
  $student_number = $_SESSION['student_number'];

  $subject_options = '';
  $subject_query = $conn->prepare("SELECT course_code FROM subject WHERE student_number = ?");
  $subject_query->bind_param("i", $student_number);
  $subject_query->execute();
  $subject_result = $subject_query->get_result();

  while ($row = $subject_result->fetch_assoc()) {
  $course_code = htmlspecialchars($row['course_code']);
  $subject_options .= "<option value='$course_code'>$course_code</option>";
}
// Add schedule
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_schedule'])) {
  $sched_time = $_POST['sched_time'];
  $day_of_week = $_POST['day_of_week'];
  $course_code = $_POST['course_code'];
  $instructor_name = $_POST['instructor_name'];  

  $stmt = $conn->prepare("INSERT INTO schedules (student_number, sched_time, day_of_week, course_code, instructor_name) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("issss", $student_number, $sched_time, $day_of_week, $course_code, $instructor_name);
  $stmt->execute();
}

// Delete schedule
if (isset($_GET['delete'])) {
  $id = $_GET['delete'];
  $stmt = $conn->prepare("DELETE FROM schedules WHERE sched_id = ? AND student_number = ?");
  $stmt->bind_param("ii", $id, $student_number);
  $stmt->execute();
}

// Edit schedule
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['edit_schedule'])) {
  $sched_id = $_POST['schedule_id'];
  $sched_time = $_POST['time_slot'];
  $day_of_week = $_POST['day_of_week'];
  $course_code = $_POST['course_code'];
  $instructor_name = $_POST['instructor_name'];

  $stmt = $conn->prepare("UPDATE schedules SET sched_time=?, day_of_week=?, course_code=?, instructor_name=? WHERE sched_id=? AND student_number=?");
  $stmt->bind_param("ssssii", $sched_time, $day_of_week, $course_code, $instructor_name, $sched_id, $student_number);  
  $stmt->execute();
}

// Get all schedules for this user
$schedules = [];
$result = $conn->query("SELECT * FROM schedules WHERE student_number = $student_number ORDER BY sched_time");
while ($row = $result->fetch_assoc()) {
  $schedules[] = $row;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="schedule.css"/>
  <title>Course Subject</title>
</head>
<body>

    <section class="sb-header">
        <nav id="top-header">
          <a href="index.php" class="logo"><img src="HomePageLogo.png" /></a>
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
                </form>
            </ul>
          </div>
        </nav>
      </section>
      
      
      <section class="add-schedule">
        <h2>Add Schedule</h2>
        <form action="sched.php" method="POST" class="schedule">
                   <form action="sched.php" method="POST" class="schedule">
          <label>Time:</label>
          <input type="text" name="sched_time" required />
      
          <label>Day:</label>
          <select name="day_of_week" required>
            <option>Monday</option>
            <option>Tuesday</option>
            <option>Wednesday</option>
            <option>Thursday</option>
            <option>Friday</option>
            <option>Saturday</option>
          </select>
      
          <label>Subject:</label>
          <select name="course_code" required>
            <option value="" disabled selected>Select Course Code</option>
            <?= $subject_options ?>
          </select>

          <label>Instructor:</label>
          <input type="text" name="instructor_name" required />
      
          <button type="submit">Add Schedule</button>
        <input type="hidden" name="add_schedule" value="1" />
        </form>
        <!-- rest of the inputs stay the same -->


        <table class="table">
  <tr>
    <th>TIME</th>
    <th>MONDAY</th>
    <th>TUESDAY</th>
    <th>WEDNESDAY</th>
    <th>THURSDAY</th>
    <th>FRIDAY</th>
    <th>SATURDAY</th>
  </tr>
  <?php
  $sched_time = array_unique(array_column($schedules, 'sched_time'));

  // Sort by start time in range
  usort($sched_time, function($a, $b) {
    // Extract just the start time before the dash (e.g. "10:00AM" from "10:00AM - 12:00PM")
    $startA = explode('-', $a)[0];
    $startB = explode('-', $b)[0];

    // Normalize with space in case user typed "10:00AM" instead of "10:00 AM"
    $startA = date_create_from_format('g:i A', preg_replace('/([ap]m)/i', ' $1', trim($startA)));
    $startB = date_create_from_format('g:i A', preg_replace('/([ap]m)/i', ' $1', trim($startB)));

    if (!$startA || !$startB) return 0;
    return $startA <=> $startB;
  });
  foreach ($sched_time as $time) {
    echo "<tr><td>$time</td>";
    foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day) {
      $match = array_filter($schedules, function($s) use ($time, $day) {
        return $s['sched_time'] == $time && $s['day_of_week'] == $day;
      });
  
      if (!empty($match)) {
        $entry = array_values($match)[0];
        echo "<td>
          <strong>{$entry['Course_code']}</strong><br>
          <em>{$entry['Instructor_name']}</em><br>
          <a href='?edit={$entry['sched_id']}'>Edit</a>
          <a href='?delete={$entry['sched_id']}' onclick='return confirm(\"Delete this schedule?\")'>Delete</a>
        </td>";
      } else {
        echo "<td></td>";
      }
    }
    echo "</tr>";
  }
  
  
?>

</table>

<?php
if (isset($_GET['edit'])) {
  $edit_id = $_GET['edit'];
  $edit_stmt = $conn->prepare("SELECT * FROM schedules WHERE sched_id = ? AND student_number = ?");
  $edit_stmt->bind_param("ii", $edit_id, $student_number);
  $edit_stmt->execute();
  $edit_result = $edit_stmt->get_result();
  $edit_row = $edit_result->fetch_assoc();
  ?>
  <h2>Edit Schedule</h2>
  <form action="sched.php" method="POST">
    <input type="hidden" name="edit_schedule" value="1" />
    <input type="hidden" name="schedule_id" value="<?php echo $edit_row['sched_id']; ?>" />
    <label>Time:</label>
    <input type="text" name="time_slot" required value="<?php echo $edit_row['sched_time']; ?>" />

    <label>Day:</label>
    <select name="day_of_week" required>
      <?php
        $days = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
        foreach ($days as $d) {
          $selected = $d == $edit_row['day_of_week'] ? 'selected' : '';
          echo "<option $selected>$d</option>";
        }
      ?>
    </select>

    <label>Subject:</label>
          <select name="course_code" required>
            <option value="" disabled selected>Select Course Code</option>
            <?= $subject_options ?>
          </select>

    <label>Instructor:</label>
    <input type="text" name="instructor_name" required value="
    <?php echo isset($edit_row['instructor_name']) ? $edit_row['instructor_name'] : ''; ?>" />

    <button type="submit">Update Schedule</button>
  </form>
<?php } ?>

      </section>

</body>
</html>