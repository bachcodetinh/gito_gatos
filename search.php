<!--
Filename: search.php
Author: Yen Ngan Bui
Created: November 27, 2026
Last modified: November 30, 2026
Description: shows the jobs that match the keyword typed in the nav search box (Jobs page).
-->
<?php
  $page = "jobs";
  $keyword = "";
  if (isset($_GET["search"])) {
    $keyword = trim($_GET["search"]);
  }

  require_once "settings.php";
  mysqli_report(MYSQLI_REPORT_OFF);
  $conn = @mysqli_connect($host, $user, $pwd, $sql_db);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="author" content="Yen Ngan Bui">
  <meta name="description" content="Search results for job positions at Meowdia Agency">
  <title>Search Jobs - Meowdia Agency</title>
  <link rel="icon" type="image/svg+xml" href="Media/Navigation_bar/logo-ngan.svg">
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="page_css/Jobs/job-style.css">
  <style>
   body {
            background: repeating-linear-gradient(35deg,
                    #000000, var(--background-color),
                    #000000, var(--background-color),
                    #000000, var(--background-color),
                    #000000);
        }
  </style>
</head>

<body>
<a id="top"></a>
<!--Navigation Row-->
<?php include "common_html/nav.inc"; ?>

  <main class="jobs-layout search-page">
    <h1 class="pill-heading">Search Result</h1>

<?php
  if ($keyword == "") {
    echo "<p class='job-message'>Type a job title or a ref code in the search box above, meow!</p>";
  } elseif (strlen($keyword) > 50) {
    echo "<p class='job-message'>Your search is too long. Please use 50 characters or fewer.</p>";
  } elseif (!$conn) {
    echo "<p class='job-message'>Meow! Our cat chewed through the database cable. Try again later!</p>";

  } else {
    $sql = "SELECT job_ref, title, salary, job_level, description FROM jobs
            WHERE title LIKE ? OR job_ref LIKE ?
            ORDER BY job_ref";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
      echo "<p class='job-message'>Our cat lost the search results. Please try again!</p>";
    } else {
      $clean_keyword = addcslashes($keyword, "%_\\");
      $search_term = "%" . $clean_keyword . "%";;
      $stmt->bind_param("ss", $search_term, $search_term);
      $stmt->execute();
      $result = $stmt->get_result();

      $safe_keyword = htmlspecialchars($keyword);

      if (!$result) {
        echo "<p class='job-message'>Our cat lost the search results. Please try again!</p>";
      } elseif (mysqli_num_rows($result) == 0) {
        echo "<p class='job-message'>No jobs found for <span class='yellow-text'>$safe_keyword</span>. Try another keyword, meow!</p>";
      } else {
        echo "<p class='job-message'>" . mysqli_num_rows($result) . " job(s) found for <span class='yellow-text'>$safe_keyword</span></p>";
       ?>
       <ul class='search-results'>
        
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
          <li class='result-card'>
            <h2><?php echo htmlspecialchars($row["title"]);?></h2>
            <p><?php echo htmlspecialchars($row["description"]);?></p>
            <ul class='job-tags'>
              <li>Ref code: <?php echo htmlspecialchars($row["job_ref"]);?></li>
              <li><?php echo htmlspecialchars($row["salary"]); ?> AUD/month</li>
              <li><?php echo htmlspecialchars($row["job_level"]);?></li>
            </ul>
            <a href="jobs.php?job=<?php echo htmlspecialchars($row["job_ref"]); ?>#positions-heading" class="apply-button">View details</a>
          </li>
        <?php } ?>
        
      </ul>

    <?php 
    }
    $stmt->close();
  }
  mysqli_close($conn);
} 

?>
  </main>

  <!--End Button Content-->
    <div id="end_button">
        <a class="button" href="jobs.php">Back to Jobs</a>
        <a class="button" href="#top">Back to Top</a>
        <a class="button" href="index.php">Home</a>
    </div>

    <!--Footer Content-->
    <?php include 'common_html/footer.inc' ?>
</body>
</html>