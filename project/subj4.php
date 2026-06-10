<?php
    session_start();
    
    // Initialize activity list
    if (!isset($_SESSION['activities'])) {
        $_SESSION['activities'] = [];
    }
    
    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['add'])) {
            $new = [
                'type' => $_POST['type'],
                'title' => $_POST['title'],
                'date' => $_POST['date'],
                'score' => $_POST['score']
            ];
            $_SESSION['activities'][] = $new;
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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <title>Course Subject</title>
</head>

<body>
    <section class="sb-header">
        <nav id="top-header">
            <a href="" class="logo"><img src="HomePageLogo.png"></a>
            <div class="nav-bar">
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="subject.php">Subjects</a></li>
                    <li><a href="sched.php">Schedule</a></li>
                    <li><a href="">Search</a></li>
                    <li><a href="">Profile</a></li>
                </ul>
            </div>
        </nav>
    </section>

    <section class="sec">
        <div class="class">
            <h1>Advanced Database Management System</h1>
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
    
              <?php foreach ($_SESSION['activities'] as $index => $entry): ?>
                <?php if (isset($_SESSION['edit_index']) && $_SESSION['edit_index'] == $index): ?>
                  <!-- Edit Mode -->
                  <form method="post">
                    <tr>
                      <td>
                        <select name="type">
                          <option value="Activity" <?= $entry['type'] == 'Activity' ? 'selected' : '' ?>>Activity</option>
                          <option value="Quiz" <?= $entry['type'] == 'Quiz' ? 'selected' : '' ?>>Quiz</option>
                          <option value="Exam" <?= $entry['type'] == 'Exam' ? 'selected' : '' ?>>Exam</option>
                        </select>
                      </td>
                      <td><input type="text" name="title" value="<?= $entry['title'] ?>" required></td>
                      <td><input type="date" name="date" value="<?= $entry['date'] ?>" required></td>
                      <td><input type="text" name="score" value="<?= $entry['score'] ?>" required></td>
                      <td>
                        <input type="hidden" name="index" value="<?= $index ?>">
                        <button type="submit" name="update">Save</button>
                        <button type="submit" name="cancel">Cancel</button>
                      </td>
                    </tr>
                  </form>
                <?php else: ?>
                  <!-- Display Mode -->
                  <tr>
                    <td><?= htmlspecialchars($entry['type']) ?></td>
                    <td><?= htmlspecialchars($entry['title']) ?></td>
                    <td><?= htmlspecialchars($entry['date']) ?></td>
                    <td><?= htmlspecialchars($entry['score']) ?></td>
                    <td>
                      <form method="post">
                        <button type="submit" name="edit" value="<?= $index ?>">Edit</button>
                      </form>
                      <form method="post">
                        <button type="submit" name="delete" value="<?= $index ?>" 
                        onclick="return confirm('Delete this record?')">Delete</button>
                      </form>
                    </td>
                  </tr>
                <?php endif; ?>
              <?php endforeach; ?>
            </table>
        </div>  
    
        <div class="rec-input">
            <h2>Add A New Record</h2>
            <form method="post">
              <label>Type:</label>
              <select name="type">
                <option value="Activity">Activity</option>
                <option value="Quiz">Quiz</option>
                <option value="Exam">Exam</option>
              </select><br><br>
              <label>Title:</label>
              <input type="text" name="title" required><br><br>
              <label>Date:</label>
              <input type="date" name="date" required><br><br>
              <label>Score:</label>
              <input type="text" name="score" required><br><br>
              <button type="submit" name="add">Add</button>
            </form>
        </div>
      </section>
    </section>

    

</body>