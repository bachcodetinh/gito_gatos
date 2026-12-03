<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
require_once("settings.php");
$conn = @mysqli_connect($host, $user, $pwd, $sql_db);

if (isset($_POST['del']) && !empty($_POST['dref'])) {
    $ref = mysqli_real_escape_string($conn, $_POST['dref']);
    mysqli_query($conn, "DELETE FROM eoi WHERE job_ref='$ref'");
}
if (isset($_POST['upd']) && in_array($_POST['st'] ?? '', ['New', 'Current', 'Final'])) {
    $id = (int)$_POST['id'];
    $st = $_POST['st'];
    mysqli_query($conn, "UPDATE eoi SET status='$st' WHERE EOInumber=$id");
}

$jobs = mysqli_query($conn, "SELECT job_ref, title FROM jobs ORDER BY job_ref");

$ref  = trim($_GET['ref'] ?? '');
$fn   = trim($_GET['fn'] ?? '');
$ln   = trim($_GET['ln'] ?? '');
$sort = in_array($_GET['sort'] ?? '', ['EOInumber', 'job_ref', 'first_name', 'last_name', 'status']) ? $_GET['sort'] : 'EOInumber';
$dir  = ($_GET['dir'] ?? '') === 'DESC' ? 'DESC' : 'ASC';

$w = [];
if ($ref !== '') $w[] = "e.job_ref='" . mysqli_real_escape_string($conn, $ref) . "'";
if ($fn !== '')  $w[] = "e.first_name LIKE '%" . mysqli_real_escape_string($conn, $fn) . "%'";
if ($ln !== '')  $w[] = "e.last_name LIKE '%" . mysqli_real_escape_string($conn, $ln) . "%'";
$where = $w ? "WHERE " . implode(" AND ", $w) : "";

$sql = "SELECT e.*, GROUP_CONCAT(js.skill_name SEPARATOR ', ') AS skills
        FROM eoi e
        LEFT JOIN eoi_skills es ON e.EOInumber = es.EOInumber
        LEFT JOIN job_skills js ON es.skill_id = js.skill_id
        $where GROUP BY e.EOInumber ORDER BY e.$sort $dir";
$res = mysqli_query($conn, $sql);
?>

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
</head>
<body>
    <?php include"common_html/nav.inc"; ?>

    <div class="manage-wrap">
        <aside class="sidebar">
            <div class="side-section">
                <a href="manage.php">List All EOIs</a>
                <a href="logout.php">Logout</a>
            </div>

            <form class="side-section" method="get" novalidate>
                <span class="side-title">Job Ref</span>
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
                <input name="fn" value="<?=htmlspecialchars($fn)?>" placeholder="First name">
                <input name="ln" value="<?=htmlspecialchars($ln)?>" placeholder="Last name">
                <button>List by Name</button>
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

        <section class="main-panel">
            <div class="sort-bar">
                <span>Sort by:</span>
                <?php foreach (['EOInumber'=>'EOI Num','job_ref'=>'Job Ref','first_name'=>'First Name','last_name'=>'Last Name','status'=>'Status'] as $col=>$lbl) {
                    $nd = ($sort === $col && $dir === 'ASC') ? 'DESC' : 'ASC';
                    $q = http_build_query(['ref'=>$ref, 'fn'=>$fn, 'ln'=>$ln, 'sort'=>$col, 'dir'=>$nd]);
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
                            <form method="post" novalidate>
                                <input type="hidden" name="id" value="<?=$r['EOInumber']?>">
                                <select name="st">
                                    <?php foreach (['New','Current','Final'] as $st) echo "<option ".($r['status']==$st?'selected':'').">$st</option>"; ?>
                                </select>
                                <button name="upd">Save</button>
                            </form>
                        </div>
                    </div>
                <?php } } ?>
            </div>
        </section>
    </div>

    <?php include"common_html/footer.inc"; ?>
</body>
</html>
