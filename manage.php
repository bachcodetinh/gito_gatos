<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
require_once("settings.php");
require_once __DIR__ . '/helper_function.php';
$conn = @mysqli_connect($host, $user, $pwd, $sql_db);

if (isset($_POST['del']) && !empty($_POST['dref'])) {
    $stmt = $conn->prepare("DELETE FROM eoi WHERE job_ref = ?");
    $stmt->bind_param("s", $_POST['dref']);
    $stmt->execute();
    $stmt->close();
}
if (isset($_POST['upd']) && in_array($_POST['st'] ?? '', ['New', 'Current', 'Final'])) {
    $id = (int)$_POST['id'];
    $st = $_POST['st'];
    $stmt = $conn->prepare("UPDATE eoi SET status = ? WHERE EOInumber = ?");
    $stmt->bind_param("si", $st, $id);
    $stmt->execute();
    $stmt->close();
}

$jobs = mysqli_query($conn, "SELECT job_ref, title FROM jobs ORDER BY job_ref");
$all_skills = mysqli_query($conn, "SELECT skill_id, job_ref, skill_name FROM job_skills ORDER BY job_ref, skill_name");

$ref    = trim($_GET['ref'] ?? '');
$fn     = trim($_GET['fn'] ?? '');
$ln     = trim($_GET['ln'] ?? '');
$sel_sk = array_map('intval', $_GET['sk'] ?? []);
$sort   = in_array($_GET['sort'] ?? '', ['EOInumber', 'job_ref', 'first_name', 'last_name', 'status', 'skill_count']) ? $_GET['sort'] : 'EOInumber';
$dir    = ($_GET['dir'] ?? '') === 'DESC' ? 'DESC' : 'ASC';

$w = [];
$params = [];
$types = "";

if ($ref !== '') {
    $w[] = "e.job_ref = ?";
    $params[] = $ref;
    $types .= "s";
}
if ($fn !== '') {
    $w[] = "e.first_name LIKE ?";
    $params[] = "%" . addcslashes($fn, "%_\\") . "%";
    $types .= "s";
}
if ($ln !== '') {
    $w[] = "e.last_name LIKE ?";
    $params[] = "%" . addcslashes($ln, "%_\\") . "%";
    $types .= "s";
}
foreach ($sel_sk as $sid) {
    $w[] = "EXISTS (SELECT 1 FROM eoi_skills es2 WHERE es2.EOInumber = e.EOInumber AND es2.skill_id = ?)";
    $params[] = $sid;
    $types .= "i";
}
$where = $w ? "WHERE " . implode(" AND ", $w) : "";

$order_by = $sort === 'skill_count' ? "COUNT(DISTINCT es.skill_id) $dir, e.EOInumber ASC" : "e.$sort $dir";

$sql = "SELECT e.*, GROUP_CONCAT(js.skill_name SEPARATOR ', ') AS skills
        FROM eoi e
        LEFT JOIN eoi_skills es ON e.EOInumber = es.EOInumber
        LEFT JOIN job_skills js ON es.skill_id = js.skill_id
        $where GROUP BY e.EOInumber ORDER BY $order_by";

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$res = $stmt->get_result();
?>
<!-- 

filename: manage.php
authors: Nguyen Hoang Dang Duong, Bui Thuy Yen Ngan, Le Ba Cao Minh

created: December 3, 2026
last modified: December 6, 2026
description: Management portal for filtering, sorting, updating, and deleting EOIs (Duong), editing job details (Ngan), and managing job skills (Minh)

AI acknowledgement: Dang Duong used Gemini (Google, October - December 2026) for brainstorming code and fixing minor layout and security issues.
                    All AI-generated code was referenced and reviewed before being adapted.

-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Duong">
    <meta name="description" content="This page is the management page for checking EOI's and more">
    <title>Manage - Meowdia Agency</title>
    <link rel="icon" type="image/x-icon" href="Media/Navigation_bar/logo-ngan.svg">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="page_css/Manage/manage.css">
    <style>
        * {
            margin: 0;
        }

        body {
            background: linear-gradient(
                20deg,
                #000 0%,
                #06202b 25%,
                #000 50%,
                #06202b 75%,
                #000 100%
            );
        }

        .nav-search input::placeholder {
            font-family: var(--nokio-font);
        }

        .main-nav a {
            color: var(--main-color);
            font-family: var(--nokio-font);
        }

        .norm_text {
            font-family: var(--nokio-font);
            font-size: var(--body-font-size);
            letter-spacing: var(--nokio-spacing);
        }

        .nav-row {
            margin: 0;
            margin-top: var(--margin-outer);
        }

        .yel_bar_section {
            margin-left: auto;
            margin-right: auto;
        }
  </style>
</head>
<body>
    <?php include"common_html/nav.inc"; ?>

    <div class="manage-wrap">
        <aside class="sidebar">
            <div class="side-section side-links">
                <a href="manage.php">List All EOIs</a>
                <a href="logout.php">Logout</a>
            </div>

            <form class="side-section" method="get" novalidate>
                <span class="side-title">Job Ref</span>
                <input type="hidden" name="fn" value="<?=htmlspecialchars($fn)?>">
                <input type="hidden" name="ln" value="<?=htmlspecialchars($ln)?>">
                <input type="hidden" name="sort" value="<?=htmlspecialchars($sort)?>">
                <input type="hidden" name="dir" value="<?=htmlspecialchars($dir)?>">
                <?php foreach ($sel_sk as $sid) { ?><input type="hidden" name="sk[]" value="<?=$sid?>"><?php } ?>
                <select name="ref">
                    <option value="">-- All Jobs --</option>
                    <?php while ($j = $jobs->fetch_assoc()) { ?>
                        <option value="<?=htmlspecialchars($j['job_ref'])?>" <?=$ref===$j['job_ref']?'selected':''?>>
                            <?=htmlspecialchars($j['job_ref'].' - '.$j['title'])?>
                        </option>
                    <?php } ?>
                </select>
                <button>List by Ref</button>
            </form>

            <form class="side-section" method="get" novalidate>
                <span class="side-title">Applicant Name</span>
                <input type="hidden" name="ref" value="<?=htmlspecialchars($ref)?>">
                <input type="hidden" name="sort" value="<?=htmlspecialchars($sort)?>">
                <input type="hidden" name="dir" value="<?=htmlspecialchars($dir)?>">
                <?php foreach ($sel_sk as $sid) { ?><input type="hidden" name="sk[]" value="<?=$sid?>"><?php } ?>
                <input name="fn" value="<?=htmlspecialchars($fn)?>" placeholder="First name">
                <input name="ln" value="<?=htmlspecialchars($ln)?>" placeholder="Last name">
                <button>List by Name</button>
            </form>

            <form class="side-section" method="get" novalidate>
                <span class="side-title">Filter by Skills</span>
                <input type="hidden" name="ref" value="<?=htmlspecialchars($ref)?>">
                <input type="hidden" name="fn" value="<?=htmlspecialchars($fn)?>">
                <input type="hidden" name="ln" value="<?=htmlspecialchars($ln)?>">
                <input type="hidden" name="sort" value="<?=htmlspecialchars($sort)?>">
                <input type="hidden" name="dir" value="<?=htmlspecialchars($dir)?>">
                <details <?=$sel_sk?'open':''?>>
                    <summary class="skill-select-bar">
                        <span><?=$sel_sk ? count($sel_sk) . ' selected' : 'Select Skills'?></span>
                    </summary>
                    <div class="skill-box">
                        <?php while ($sk = $all_skills->fetch_assoc()) { ?>
                            <label class="skill-item">
                                <input type="checkbox" name="sk[]" value="<?=$sk['skill_id']?>" <?=in_array((int)$sk['skill_id'], $sel_sk)?'checked':''?>>
                                <?=htmlspecialchars($sk['job_ref'].': '.$sk['skill_name'])?>
                            </label>
                        <?php } ?>
                    </div>
                </details>
                <button>Apply Skills</button>
            </form>

            <form class="side-section" method="post" novalidate>
                <span class="side-title">Delete EOIs</span>
                <select name="dref" required>
                    <option value="">-- Select Job Ref --</option>
                    <?php mysqli_data_seek($jobs, 0); while ($j = $jobs->fetch_assoc()) { ?>
                        <option value="<?=htmlspecialchars($j['job_ref'])?>">
                            <?=htmlspecialchars($j['job_ref'].' - '.$j['title'])?>
                        </option>
                    <?php } ?>
                </select>
                <button name="del">Delete</button>
            </form>
        </aside>
    <div class="yel_bar_vertical"></div>
        <section class="main-panel">
            <div class="sort-bar">
                <span>Sort by:</span>
                <?php foreach (['EOInumber'=>'EOI Num','job_ref'=>'Job Ref','first_name'=>'First Name','last_name'=>'Last Name','skill_count'=>'Skills (Least/Most)','status'=>'Status'] as $col=>$lbl) {
                    $nd = ($sort === $col && $dir === 'ASC') ? 'DESC' : 'ASC';
                    $q = http_build_query(['ref'=>$ref, 'fn'=>$fn, 'ln'=>$ln, 'sk'=>$sel_sk, 'sort'=>$col, 'dir'=>$nd]);
                    $ar = $sort === $col ? ($dir === 'ASC' ? ' ↑' : ' ↓') : '';
                ?>
                    <a class="sort-pill <?=$sort===$col?'active':''?>" href="?<?=$q?>"><?=$lbl.$ar?></a>
                <?php } ?>
            </div>

            <div class="results-box">
                <?php if ($res->num_rows === 0) { ?>
                    <p class="no-results">No EOIs found.</p>
                <?php } else { while ($r = $res->fetch_assoc()) { ?>
                    <div class="eoi-card">
                        <div class="field-label">EOI Num</div><div class="field-val"><?=$r['EOInumber']?></div>
                        <div class="field-label">Job Ref</div><div class="field-val"><?=htmlspecialchars($r['job_ref'])?></div>
                        <div class="field-label">First Name</div><div class="field-val"><?=htmlspecialchars($r['first_name'])?></div>
                        <div class="field-label">Last Name</div><div class="field-val"><?=htmlspecialchars($r['last_name'])?></div>
                        <div class="field-label">DOB</div><div class="field-val"><?=htmlspecialchars($r['dob'])?></div>
                        <div class="field-label">Gender</div><div class="field-val"><?=htmlspecialchars($r['gender'])?></div>
                        <div class="field-label">Address</div><div class="field-val"><?=htmlspecialchars($r['street_address'])?></div>
                        <div class="field-label">Suburb</div><div class="field-val"><?=htmlspecialchars($r['suburb'])?></div>
                        <div class="field-label">State</div><div class="field-val"><?=htmlspecialchars($r['state'])?></div>
                        <div class="field-label">Postcode</div><div class="field-val"><?=htmlspecialchars($r['postcode'])?></div>
                        <div class="field-label">Email</div><div class="field-val"><?=htmlspecialchars($r['email'])?></div>
                        <div class="field-label">Phone</div><div class="field-val"><?=htmlspecialchars($r['phone'])?></div>
                        <div class="field-label">Skills</div><div class="field-val"><?=htmlspecialchars($r['skills']??'')?></div>
                        <div class="field-label">Other Skills</div><div class="field-val"><?=htmlspecialchars($r['other_skills']??'')?></div>
                        <div class="field-label">Status</div>
                        <div class="field-val">
                            <form class="status-form" method="post" novalidate>
                                <input type="hidden" name="id" value="<?=$r['EOInumber']?>">
                                <select name="st">
                                    <?php foreach (['New','Current','Final'] as $st) echo "<option ".($r['status']==$st?'selected':'').">$st</option>"; ?>
                                </select>
                                <button name="upd">Save</button>
                                <span class="unsaved-msg">Changes have not been saved</span>
                            </form>
                        </div>
                    </div>
                <?php } } ?>
            </div>
        </section>
    </div>

<div class="yel_bar_section"></div>
<!--EDIT JOB DETAILS (Yen Ngan Bui)
         Separate section: it only uses the jobs table and its own form,
         so it does not change the EOI management part above -->

    <section class="edit-job-section" id="edit-job">
      <h2>Edit Job Details</h2>

<?php
  mysqli_report(MYSQLI_REPORT_OFF);
  //Which job to edit: only the 2 known ref codes are allowed
  $edit_ref = "";
  if (isset($_GET["job"])) {
    $edit_ref = trim($_GET["job"]);
  }

  $focus_edit = false;
  if (isset($_POST["save_job"]) or (isset($_GET["job"]) && empty($_POST))) {
    $focus_edit = true;
  }
?>
<p class="edit-choose">
<?php
  $first_ref = "";
  if ($conn) {
    $ref_list = mysqli_query($conn, "SELECT job_ref FROM jobs ORDER BY job_ref");
    if ($ref_list) {
      while ($ref_row = mysqli_fetch_assoc($ref_list)) {
        $one_ref = $ref_row["job_ref"];
        if ($first_ref == "") {
          $first_ref = $one_ref;
        }
?>
    <a href="manage.php?job=<?php echo htmlspecialchars($one_ref); ?>" class="button" <?php if ($focus_edit && $edit_ref == $one_ref) echo "autofocus"; ?>><?php echo htmlspecialchars($one_ref); ?></a>
<?php
      }
    }
  }
  //No job in the URL: edit the first job
  if ($edit_ref == "") {
    $edit_ref = $first_ref;
  }
?>
</p>

<?php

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
      $job_errors .= "Invalid title. Title must be 1 to 50 characters.<br>";
    }
    if (!is_numeric($new_salary) or $new_salary <= 0 or $new_salary > 999999) {
      $job_errors .= "Salary must be a number between 1 and 999999.<br>";
    }
    if ($new_report == "" or strlen($new_report) > 100) {
      $job_errors .= "Invalid report. Report must be 1 to 100 characters.<br>";
    }
    if ($new_level == "" or strlen($new_level) > 30) {
      $job_errors .= "Invalid level. Level must be 1 to 30 characters.<br>";
    }
    if ($new_desc == "" or strlen($new_desc) > 500) {
      $job_errors .= "Invalid description.  Description must be 1 to 500 characters.<br>";
    }

    if ($job_errors != "") {
      echo "<p class='edit-error'>" . $job_errors . "</p>";
      } else {
    //No errors: update with a prepared statement (Week 11 :D)
      $job_stmt = $conn->prepare("UPDATE jobs SET title = ?, salary = ?, reporting_to = ?, job_level = ?, description = ?
                                  WHERE job_ref = ?");
      if ($job_stmt && $job_stmt->bind_param("sdssss", $new_title, $new_salary, $new_report, $new_level, $new_desc, $edit_ref)
                    && $job_stmt->execute()) {
                  
        echo "<p class='edit-saved'>" . htmlspecialchars($edit_ref) . " saved! "
           . "<a href='jobs.php?job=" . htmlspecialchars($edit_ref) . "#positions-heading'>View the updated job page</a></p>";
      } else {
        echo "<p class='edit-error'>Sorry, the job could not be saved. Please try again.</p>";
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
    echo "<p class='edit-error'>Meow! Our cat chewed through the database cable. Try again later!</p>";
  } elseif (!$old_job) {
    echo "<p class='edit-error'>Sorry, this job could not be found.</p>";
  } else {
?>
      <form method="post" action="manage.php?job=<?php echo htmlspecialchars($edit_ref);?>" class="edit-job-form">
        <p class="job-info-input">
          <label>Ref code</label>
          <strong><em><?php echo htmlspecialchars($edit_ref); ?></em></strong>
        </p>
        <p class="job-info-input">
          <label for="title">Job title</label>
          <input type="text" id="title" name="title" required
                 value="<?php echo htmlspecialchars($old_job["title"]); ?>">
        </p>
        <p class="job-info-input">
          <label for="salary">Salary (AUD/month)</label>
          <input type="number" id="salary" name="salary" step="0.01" required
                 value="<?php echo htmlspecialchars($old_job["salary"]); ?>">
        </p>
        <p class="job-info-input">
          <label for="reporting_to">Reports to</label>
          <input type="text" id="reporting_to" name="reporting_to" required
                 value="<?php echo htmlspecialchars($old_job["reporting_to"]); ?>">
        </p>
        <p class="job-info-input">
          <label for="job_level">Level</label>
          <input type="text" id="job_level" name="job_level" required
                 value="<?php echo htmlspecialchars($old_job["job_level"]); ?>">
        </p>
        <p class="job-info-input">
          <label for="description">Description</label>
          <textarea id="description" name="description" rows="5"required><?php echo htmlspecialchars($old_job["description"]); ?></textarea>
        </p>
        <button type="submit" name="save_job" class="save-button">Save</button>
      </form>
<?php
  }
?>
</section>
<!--END EDIT JOB DETAILS-->

<div class="yel_bar_section"></div>

<section class="edit-job-section" id="edit-skills">
    <h2 class="heading cyan">Edit Skill List</h2>


<?php
    $active_job_ref = '';
    $pending_deletes = [];
    $sticky_skills = [];
    $sticky_new_skill = '';
    $session_errors = [];
    $session_notices = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && 
        (isset($_POST['mark_delete']) || isset($_POST['save_all_skills'])))
    {
        $active_job_ref = clean_string('target_job_ref');

        if (isset($_POST['deleted_ids']) && is_array($_POST['deleted_ids'])) {
            $pending_deletes = array_map('intval', $_POST['deleted_ids']);
        }

        $clicked_id = 0;
        if (isset($_POST['mark_delete'])) {
            $clicked_id = (int)$_POST['mark_delete'];
        }
        
        if ($clicked_id > 0) {
            $pending_deletes[] = $clicked_id;
            $pending_deletes = array_unique($pending_deletes);
        }

        if (isset($_POST['skills']) && is_array($_POST['skills'])) {
            $sticky_skills = $_POST['skills'];
        }
        $sticky_new_skill = clean_string('new_skill');
    }
    
    if (isset($_POST['save_all_skills']) && $conn) {
        $stmt_job_ref = $conn -> prepare("
            SELECT job_ref FROM jobs WHERE job_ref = ? LIMIT 1
        ");
        $stmt_job_ref->bind_param("s", $active_job_ref);
        $stmt_job_ref->execute();
        $job_ref_exists = ($stmt_job_ref->get_result()->num_rows > 0);
        $stmt_job_ref->close();

        if(!$job_ref_exists) {
            $session_errors[] = "Invalid job reference number.";
        } else {
            if (!empty($pending_deletes)) {
                $stmt_used = $conn->prepare("
                    SELECT 1 FROM eoi_skills WHERE skill_id = ? LIMIT 1
                ");
                $stmt_del = $conn->prepare("
                    DELETE FROM job_skills WHERE skill_id = ? AND job_ref = ?
                ");
                $deleted_count = 0;

                foreach ($pending_deletes as $del_id) {
                    if ($del_id <= 0) {
                        continue;
                    }
                    $stmt_used->bind_param("i", $del_id);
                    $stmt_used->execute();

                    if($stmt_used->get_result()->num_rows > 0) {
                        $session_errors[] = "Cannot delete skill ID #" . $del_id . 
                        "because it already has respondent.";
                    } else {
                        $stmt_del->bind_param("is", $del_id, $active_job_ref);
                        if ($stmt_del->execute() && $stmt_del->affected_rows > 0) {
                            $deleted_count++;
                        }
                    }
                }
                $stmt_used->close();
                $stmt_del->close();

                $pending_deletes = [];
                if ($deleted_count > 0) {
                    $session_notices[] = "Deleted " . $deleted_count . "skill(s).";
                }
            }

            $validated_updates = [];
            $seen_skill_names = [];

            foreach ($sticky_skills as $id_raw => $name_raw) {
                $skill_id = (int)$id_raw;
                if ($skill_id <= 0 || !is_string($name_raw)) {
                    continue;
                }
                $clean_name = trim(stripslashes($name_raw));

                if ($clean_name === '') {
                    $session_errors[] = "Skill ID #" . $skill_id . " cannot be empty.";
                } elseif (mb_strlen($clean_name, 'UTF-8') > 100) {
                    $session_errors [] = "Skill ID #" . $skill_id . " must be 100 characters or fewer.";
                } else {
                    $lower = mb_strtolower($clean_name, 'UTF-8');
                    if (in_array($lower, $seen_skill_names, true)) {
                        $session_errors[] = "Duplicated skill name: '" . $clean_name . "'.";
                    } else {
                        $seen_skill_names[] = $lower;
                        $validated_updates[$skill_id] = $clean_name;
                    }
                }
            }

            if (empty($session_errors)) {
                if (!empty($validated_updates)) {
                    $stmt_update = $conn->prepare("
                        UPDATE job_skills SET skill_name = ? WHERE skill_id = ? AND job_ref = ?
                    ");
                    foreach ($validated_updates as $skill_id => $clean_name) {
                        $stmt_update->bind_param("sis", $clean_name, $skill_id, $active_job_ref);
                        $stmt_update->execute();
                    }
                    $stmt_update->close();
                }

                if ($sticky_new_skill !== '') {
                    $stmt_ins = $conn->prepare("
                        INSERT INTO job_skills (job_ref, skill_name) VALUES (?, ?)
                    ");
                    $stmt_ins->bind_param("ss", $active_job_ref, $sticky_new_skill);
                    $stmt_ins->execute();
                    $stmt_ins->close();
                }

                $session_notices[] = "Saved all changes for" . $active_job_ref . "!";
                $sticky_skills = [];
                $sticky_new_skill = '';
            }
        }

    }

$skills = [];

if ($conn) {
    $sql_skills = "
        SELECT j.job_ref, j.title, s.skill_id, s.skill_name
        FROM jobs j
        LEFT JOIN job_skills s ON j.job_ref = s.job_ref
        ORDER BY j.job_ref ASC, s.skill_id ASC
    ";

    $res_skills = mysqli_query($conn, $sql_skills);
    if ($res_skills) {
        while ($row = mysqli_fetch_assoc($res_skills)) {
            $ref = $row['job_ref'];

            if (!isset($skills[$ref])) {
                $skills[$ref] = [
                    'title' => $row['title'],
                    'skills'=> []
                ];
            }

            if ($row['skill_id'] != null) {
                $skills[$ref]['skills'][] = [
                    'id' => (int)$row['skill_id'],
                    'name' => $row['skill_name']
                ];
            }
        }
    }
}    
?>

<?php foreach($skills as $job_ref => $job_info): 
    $is_active_form = ($job_ref === $active_job_ref);    
?>
    <form method="post" action="manage.php#edit-skills">
        <input type="hidden" name="target_job_ref" value="<?= neutral_html($job_ref)?>">

        <?php if ($is_active_form): ?>
            <?php foreach ($pending_deletes as $del_id): ?>
                <input type="hidden" name="deleted_ids[]" value="<?= neutral_html((string)$del_id) ?>">
             <?php endforeach; ?>
        <?php endif; ?>

        <h3 class=""><?= neutral_html($job_info['title']) ?> (<?= neutral_html($job_ref) ?>)</h3>
        
        <?php if ($is_active_form): ?>
            <?php foreach ($session_errors as $err): ?>
                <p class="edit-error"><?= neutral_html($err) ?></p>
            <?php endforeach; ?>
            <?php foreach ($session_notices as $msg): ?>
                <p class="edit-saved"><?= neutral_html($msg) ?></p>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php foreach ($job_info['skills'] as $s): 
            $skill_id = $s['id'];

            if ($is_active_form && in_array($skill_id, $pending_deletes, true)) {
                continue;
            }
            
            $display_val = ($is_active_form && isset($sticky_skills[$skill_id]))
            ? (string)$sticky_skills[$skill_id]
            : $s['name'];

        ?>
            <div class="skill-row">
                <span class=""><?= neutral_html($s['id']) ?></span>
                <input type="text"
                        class=""
                        id="skill_<?= neutral_html($s['id']) ?>"
                        name="skills[<?= neutral_html($s['id']) ?>]"
                        value="<?= neutral_html($display_val) ?>">
                <button type="submit"
                        name="mark_delete"
                        value="<?= neutral_html($s['id']) ?>">
                    Delete Skill    
                </button>
            </div>
        <?php endforeach; ?>

        <div class="skill-row">
            <span class="">+</span>
            <input type="text" 
                    class="norm_text yellow"
                    name="new_skill" 
                    placeholder="Add a new skill"
                    value="<?= neutral_html($is_active_form ? $sticky_new_skill : '') ?>">
        </div>

        <div class="skill-action">
            <button type="submit" name="save_all_skills">
                SAVE ALL SKILLS
            </button>
            <span class="unsaved-msg">You haven't save your changes.</span>
            <a href="manage.php#edit-skills">Cancel</a>
        </div>
    </form>
<?php endforeach; ?>
</section>
    <?php include"common_html/footer.inc"; ?>
</body>
</html>