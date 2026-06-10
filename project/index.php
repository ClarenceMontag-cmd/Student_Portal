<?php 
  session_start();
  include ("link.php");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width-device-width, initial-scale= 1.0"> 
    <title>Student Portal</title>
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

  <div class="box">
    <h1>Erudite: A Student Portal</h1>
    <p>A student portal where you can track your quizzes, activities, and exam. <br> 
      You can also check your class schedules and enrolled subjects.</p>
  </div>

  </section>

  <script src="script.js"></script>
  <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>
</html>
