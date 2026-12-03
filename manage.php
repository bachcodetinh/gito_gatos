<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
require_once("settings.php");
$conn = @mysqli_connect($host, $user, $pwd, $sql_db);

if (isset($_POST['del'])) {
    $ref = mysqli_real_escape_string($conn, $_POST['dref']);
    mysqli_query($conn, "DELETE FROM eoi WHERE job_ref='$ref'");
}
if (isset($_POST['upd']) && in_array($_POST['st'], ['New', 'Current', 'Final'])) {
    $id = (int)$_POST['id'];
    $st = $_POST['st'];
    mysqli_query($conn, "UPDATE eoi SET status='$st' WHERE EOInumber=$id");
}

$sort = in_array($_GET['sort'] ?? '', ['EOInumber','job_ref','first_name','last_name','status']) ? $_GET['sort'] : 'EOInumber';

$sql = "SELECT e.*, GROUP_CONCAT(js.skill_name SEPARATOR ', ') AS skills 
        FROM eoi e 
        LEFT JOIN eoi_skills es ON e.EOInumber = es.EOInumber 
        LEFT JOIN job_skills js ON es.skill_id = js.skill_id 
        GROUP BY e.EOInumber ORDER BY e.$sort";
$res = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Duong">
    <meta name="description" content="This page is the management page for checking EOI's and more">
    <title>Login - Meowdia Agency</title>
    <link rel="icon" type="image/x-icon" href="Media/Navigation_bar/logo-ngan.svg">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="page_css/About/about.css">
</head>
<body>
    <?php include"common_html/nav.inc"; ?>
    <p><a href="logout.php">Logout</a> | <a href="manage.php">All EOIs</a></p>
    <form method="get" novalidate>
        Sort: <select name="sort">
            <?php foreach(['EOInumber','job_ref','first_name','last_name','status'] as $c) echo "<option ".($sort==$c?'selected':'').">$c</option>"; ?>
        </select>
        <button>Sort</button>
    </form>
    <form method="post" novalidate>
        Delete Ref: <input name="dref"> <button name="del">Delete</button>
    </form>
    <table border="1">
        <tr>
            <th>EOI#</th>
            <th>Ref</th>
            <th>Name</th>
            <th>Email</th>
            <th>Skills</th>
            <th>Other</th>
            <th>Status</th>
        </tr>
    <?php while ($r = $res->fetch_assoc()): ?>
        <tr>
            <td><?=$r['EOInumber']?></td>
            <td><?=htmlspecialchars($r['job_ref'])?></td>
            <td><?=htmlspecialchars($r['first_name'].' '.$r['last_name'])?></td>
            <td><?=htmlspecialchars($r['email'])?></td>
            <td><?=htmlspecialchars($r['skills']??'')?></td>
            <td><?=htmlspecialchars($r['other_skills']??'')?></td>
            <td>
                <form method="post" novalidate>
                    <input type="hidden" name="id" value="<?=$r['EOInumber']?>">
                    <select name="st">
                        <?php foreach(['New','Current','Final'] as $st) echo "<option ".($r['status']==$st?'selected':'').">$st</option>"; ?>
                    </select>
                    <button name="upd">Save</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
    </table>

<!--EDIT JOB DETAILS (Yen Ngan Bui)
         Separate section: it only uses the jobs table and its own form,
         so it does not change the EOI management part above -->

    <section id="edit-job">
      <h2>Edit Job Details</h2>

      <!-- Choose which job to edit -->
      <p>
        <a href="manage.php?job=FED01#edit-job">FED01</a>
        <a href="manage.php?job=UID02#edit-job">UID02</a>
      </p>

<?php
  mysqli_report(MYSQLI_REPORT_OFF);

  //Which job to edit: only the 2 known ref codes are allowed
  $edit_ref = "FED01";
  if (isset($_GET["job"]) && $_GET["job"] == "UID02") {
    $edit_ref = "UID02";
  }

  //Get old details of the job
  $old_job= null;
  if ($conn) {
    $job_stmt = $conn->prepare("SELECT * FROM jobs WHERE job_ref = ?");
    if ($job_stmt) {
      $job_stmt->bind_param("s", $edit_ref);
      $job_stmt->execute();
      $job_result = $job_stmt->get_result();
      if ($job_result) {
        $old_job = mysqli_fetch_assoc($job_result);
      }
      $job_stmt->close();
    }
  }
  //The "Save" button was pressed
  if ($old_job && isset($_POST["save_job"])) {
    $new_title = trim($_POST["title"]);
    $new_salary = trim($_POST["salary"]);
    $new_report = trim($_POST["reporting_to"]);
    $new_level = trim($_POST["job_level"]);
    $new_desc = trim($_POST["description"]);
    //validation
    $job_errors = "";
    if ($new_title == "" or strlen($new_title) > 50) {
      $job_errors .= "Job title is required (50 characters or fewer). <br>";
    }
    if (!is_numeric($new_salary) or $new_salary <= 0 or $new_salary > 999999) {
      $job_errors .= "Salary must be a number between 1 and 999999.<br>";
    }
    if ($new_report == "" or strlen($new_report) > 100) {
      $job_errors .= "Reports to is required (100 characters or fewer).<br>";
    }
    if ($new_level == "" or strlen($new_level) > 30) {
      $job_errors .= "Level is required (30 characters or fewer).<br>";
    }
    if ($new_desc == "") {
      $job_errors .= "Description is required.<br>";
    }

    if ($job_errors != "") {
      echo "<p>" . $job_errors . "</p>";
      } else {
    //No errors: update with a prepared statement (Week 11 :D)
      $job_stmt = $conn->prepare("UPDATE jobs SET title = ?, salary = ?, reporting_to = ?, job_level = ?, description = ?
                                  WHERE job_ref = ?");
      if ($job_stmt && $job_stmt->bind_param("sdssss", $new_title, $new_salary, $new_report, $new_level, $new_desc, $edit_ref)
                    && $job_stmt->execute()) {
                  
        echo "<p>" . htmlspecialchars($edit_ref) . " Saved! "
           . "<a href='jobs.php?job=" . htmlspecialchars($edit_ref) . "#positions-heading'>View the job page</a></p>";

      } else {
        echo "<p>Sorry, the job could not be saved. Please try again.</p>";
      }
    }
// Show what the user typed in the form (saved or not)
    $old_job["title"] = $new_title;
    $old_job["salary"] = $new_salary;
    $old_job["reporting_to"] = $new_report;
    $old_job["job_level"] = $new_level;
    $old_job["description"] = $new_desc;
  }

  //The form, input
  if (!$conn) {
    echo "<p>Meow! Our cat chewed through the database cable. Try again later!</p>";
  } elseif (!$old_job) {
    echo "<p>Sorry, this job could not be found.</p>";
  } else {
?>
      <form method="post" action="manage.php?job=<?php echo htmlspecialchars($edit_ref); ?>#edit-job">
        <p>
          <label>Ref code</label>
          <strong><?php echo htmlspecialchars($edit_ref); ?></strong>
        </p>
        <p>
          <label for="title">Job title</label>
          <input type="text" id="title" name="title" required
                 value="<?php echo htmlspecialchars($old_job["title"]); ?>">
        </p>
        <p>
          <label for="salary">Salary (AUD/month)</label>
          <input type="number" id="salary" name="salary" step="0.01" required
                 value="<?php echo htmlspecialchars($old_job["salary"]); ?>">
        </p>
        <p>
          <label for="reporting_to">Reports to</label>
          <input type="text" id="reporting_to" name="reporting_to" required
                 value="<?php echo htmlspecialchars($old_job["reporting_to"]); ?>">
        </p>
        <p>
          <label for="job_level">Level</label>
          <input type="text" id="job_level" name="job_level" required
                 value="<?php echo htmlspecialchars($old_job["job_level"]); ?>">
        </p>
        <p>
          <label for="description">Description</label>
          <textarea id="description" name="description" required><?php echo htmlspecialchars($old_job["description"]); ?></textarea>
        </p>
        <button type="submit" name="save_job">Save</button>
      </form>
<?php
  }
?>
</section>
<!--END EDIT JOB DETAILS-->
    
    <?php include"common_html/footer.inc"; ?>
</body>
</html>
