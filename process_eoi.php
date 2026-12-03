<?php
/* 
filename: process_eoi.php
author: le ba cao minh

created: October 8, 2026
last modified: December 4, 2026
description: process file for EOIs submitted from apply page

AI acknowledgement: Cao Minh use Claude and Gemini for:
                    - cross checking requirements with project descriptions.
                    - debugging
                    - program task planning
                    - technical solution search
                    - syntax and technical explain
*/

/* ----------------------------------------------------------------
                    Session Initialization
----------------------------------------------------------------*/
session_start();
$page = "confirm";
// Block direct URL or Get method
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: apply.php#form_sec");
    exit;
}

/* ----------------------------------------------------------------
                    Helper Functions
----------------------------------------------------------------*/
// Input cleaning functions
function clean_string(string $data): string
{
    if (!isset($_POST[$data]) || !is_string($_POST[$data])) {
        return '';
    }
    $a = trim($_POST[$data]);
    $b = stripslashes($a);
    return $b;
}

function clean_array(string $data): array
{
    if (!isset($_POST[$data]) || !is_array($_POST[$data])) {
        return [];
    }
    $clean_array = [];
    foreach ($_POST[$data] as $a) {
        if (is_string($a)) {
            $b = stripslashes($a);
            $c = trim($b);
            if ($c !== '') {
                $clean_array[] = $c;
            }
        }
    }
    return $clean_array;
}

// helper functions
function string_max_length(string $str, int $max): bool
{
    $length = mb_strlen($str, 'UTF-8');
    if ($length > $max) {
        return TRUE;
    };
    return FALSE;
}

/* ----------------------------------------------------------------
                    Input Data Gathering
----------------------------------------------------------------*/
// error array that gather every error messages
$error = [];

// everything the user filled in the form put in an associative array
$filled = [
    'last_name' => clean_string('L_name'),
    'first_name' => clean_string('F_name'),
    'dob' => clean_string('bdate'),
    'gender' => clean_string('gender'),
    'email' => clean_string('email'),
    'phone' => clean_string('phone'),
    'street' => clean_string('street'),
    'suburb' => clean_string('suburb'),
    'state' => clean_string('state'),
    'post_code' => clean_string('postcode'),
    'ref_num' => strtoupper(clean_string('ref_num')),
    'skills' => clean_array('skills'),
    'other_skill' => clean_string('other_skill'),
    'consent' => clean_string('consent'),
];

/* ----------------------------------------------------------------
                    Server-side Input Validation
----------------------------------------------------------------*/
// first name
if ($filled['first_name'] === '') {
    $error[] = 'You need to enter your first name.';
} elseif (!preg_match('/^[A-Za-z]+$/', $filled['first_name'])) {
    $error[] = 'Your first name contain non-letter character.';
} elseif (string_max_length($filled['first_name'], 20) == TRUE) {
    $error[] = 'Your first name is longer than 20 characters.';
};

// last name
if ($filled['last_name'] === '') {
    $error[] = 'You need to enter your last name.';
} elseif (!preg_match('/^[A-Za-z]+$/', $filled['last_name'])) {
    $error[] = 'Your last name contain non-letter character.';
} elseif (string_max_length($filled['last_name'], 20) === TRUE) {
    $error[] = 'Your last name is longer than 20 characters.';
};

// date of birth
$min_age = 15;
$max_age = 80;
$format = 'd/m/Y';
$dob = DateTime::createFromFormat($format, $filled['dob']);

if ($filled['dob'] === '') {
    $error[] = 'You need to enter your birth date.';
} elseif (!$dob || $dob->format($format) !== $filled['dob']) {
    $error[] = 'Your birth date is not valid or wrong format.';
} else {
    $dob->setTime(0, 0, 0);
    $today = new DateTime('today');
    $age = $today->diff($dob)->y;
    if ($dob > $today) {
        $error[] = 'Your birth date is in the future.';
    } elseif ($age < $min_age) {
        $error[] = 'You are too young for this position.';
    } elseif ($age > $max_age) {
        $error[] = 'You are too old for this position.';
    }
}

// gender
$allowed_gender = ['Female', 'Male', 'Others'];
if ($filled['gender'] === '') {
    $error[] = 'You need to choose your gender.';
} elseif (!in_array($filled['gender'], $allowed_gender, TRUE)) {
    $error[] = 'Your gender choice is not valid.';
};

// email
if ($filled['email'] === '') {
    $error[] = 'You need to enter your email.';
} elseif (strlen($filled['email']) > 254) {
    $error[] = 'Your email is too long.';
} elseif (filter_var($filled['email'], FILTER_VALIDATE_EMAIL) === FALSE) {
    $error[] = 'Your email format is not valid.';
};

// phone number
$pattern = '/^[0-9]{8,12}$/';
if ($filled['phone'] === '') {
    $error[] = 'You need to enter your phone number.';
} elseif (!preg_match($pattern, $filled['phone'])) {
    $error[] = 'Your phone number must be 8 to 12 digits.';
};
// street
if ($filled['street'] === '') {
    $error[] = 'You need to enter your street address.';
} elseif (mb_strlen($filled['street']) > 40) {
    $error[] = 'Your street address is longer than 40 characters.';
}

// suburb
if ($filled['suburb'] === '') {
    $error[] = 'You need to enter your sub-urban address.';
} elseif (mb_strlen($filled['suburb']) > 40) {
    $error[] = 'Your sub-urban address is longer than 40 characters.';
}

// state $ post code 
$allowed_state = ['VIC', 'NSW', 'QLD', 'NT', 'WA', 'SA', 'TAS', 'ACT'];
$state_valid = FALSE;
if ($filled['state'] === '') {
    $error[] = 'You need to choose your state.';
} elseif (!in_array($filled['state'], $allowed_state, TRUE)) {
    $error[] = 'Your state choice is not valid.';
} else {
    $state_valid = TRUE;
};
$pattern = '/^[0-9]{4}$/';
$post_code_valid = FALSE;
if ($filled['post_code'] === '') {
    $error[] = 'You need to enter your post code.';
} elseif (!preg_match($pattern, $filled['post_code'])) {
    $error[] = 'Your post code must be 4 digits.';
} else {
    $post_code_valid = TRUE;
};
// cross check matched state % post code
$post_code_prefix = [
    'VIC' => ['3', '8'],
    'NSW' => ['1', '2'],
    'QLD' => ['4', '9'],
    'NT' => ['0'],
    'WA' => ['6'],
    'SA' => ['5'],
    'TAS' => ['7'],
    'ACT' => ['0'],
];
if ($post_code_valid && $state_valid) {
    $first_number = $filled['post_code'][0];
    if (!in_array($first_number, $post_code_prefix[$filled['state']], TRUE)) {
        $error[] = 'Your post code does not match your state.';
    }
};

// empty reference number
if ($filled['ref_num'] === '') {
    $error[] = 'You need to choose your job reference number.';
};

// empty other skills
if ($filled['other_skill'] === ''){
    $other_skills = null;
} else {
    $other_skills = $filled['other_skill'];
}

// consent check
if ($filled['consent'] === '') {
    $error[] = 'You need tick to agree to consent terms.';
} elseif ($filled['consent'] !== 'consent') {
    $error[] = 'Your consent input is not valid.';
};

/* ----------------------------------------------------------------
                    Database Connection
----------------------------------------------------------------*/
require_once "settings.php";
mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect($host, $user, $pwd, $sql_db);

if (!$conn) {
    $error[] = "Our system is temporarily unavailable. 
    Please try submitting your application again later.";
    header('Location: apply.php#form_sec');
    $_SESSION['flash_error'] = $error;
    $_SESSION['flash_valid'] = $filled;
    exit;
} else {
    // creating tables if they're not existed
    $sql_jobs = "CREATE TABLE IF NOT EXISTS `jobs`(
    `job_ref` char(5) NOT NULL PRIMARY KEY,
    `title` varchar(50) NOT NULL,
    `salary` decimal(8,2) NOT NULL,
    `reporting_to` varchar(100) NOT NULL,
    `job_level` varchar(30) NOT NULL,
    `description` text NOT NULL
    )ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";

    $sql_job_skills = "CREATE TABLE IF NOT EXISTS `job_skills` (
    `skill_id` int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
    `job_ref` char(5) NOT NULL,
    `skill_name` varchar(100) NOT NULL,
    FOREIGN KEY (`job_ref`) REFERENCES `jobs` (`job_ref`) ON DELETE CASCADE ON UPDATE CASCADE
    )ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";

    $sql_eoi = "CREATE TABLE IF NOT EXISTS `eoi`(
    `EOInumber` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `job_ref` char(5) NOT NULL,
    `first_name` varchar(20) NOT NULL,
    `last_name` varchar(20) NOT NULL,
    `dob` date NOT NULL,
    `gender` varchar(15) NOT NULL,
    `street_address` varchar(40) NOT NULL,
    `suburb` varchar(40) NOT NULL,
    `state` enum('VIC','NSW','QLD','NT','WA','SA','TAS','ACT') NOT NULL,
    `postcode` char(4) NOT NULL,
    `email` varchar(254) NOT NULL,
    `phone` varchar(12) NOT NULL,
    `other_skills` text DEFAULT NULL,
    `status` enum('New','Current','Final') NOT NULL DEFAULT 'New',
    
    FOREIGN KEY (`job_ref`) REFERENCES `jobs` (`job_ref`) ON UPDATE CASCADE ON DELETE RESTRICT
    )ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";

    $sql_eoi_skills = "CREATE TABLE IF NOT EXISTS `eoi_skills` (
    `EOInumber` int(11) NOT NULL,
    `skill_id` int(11) NOT NULL,
    PRIMARY KEY (`EOInumber`,`skill_id`),
    FOREIGN KEY (`skill_id`) REFERENCES `job_skills`(`skill_id`),
    FOREIGN KEY (`EOInumber`) REFERENCES `eoi`(`EOInumber`) ON DELETE CASCADE
    )ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
    
    if (!mysqli_query($conn, $sql_jobs) || 
        !mysqli_query($conn, $sql_job_skills) ||
        !mysqli_query($conn, $sql_eoi) ||
        !mysqli_query($conn, $sql_eoi_skills)){
        $error[] = 'System eror: cannot create database tables';
    };
}


/* ----------------------------------------------------------------
                    Cross check skill list, ref num with database
----------------------------------------------------------------*/
// Skill list validation
if (empty($error)) {
    $stmt = $conn->prepare("
        SELECT j.job_ref, js.skill_id 
        FROM jobs j 
        LEFT JOIN job_skills js ON j.job_ref = js.job_ref 
        WHERE j.job_ref = ?
    ");
    $stmt->bind_param("s",$filled['ref_num']);
    $stmt->execute();
    $result = $stmt->get_result();
    if (mysqli_num_rows($result) === 0){
        $error[] = 'Your reference number does not exist.';
    } else {
        $valid_skill_ids = [];
        while ($row = mysqli_fetch_assoc($result)){
            if ($row['skill_id'] !== null) {
                $valid_skill_ids[] = (string)$row['skill_id'];
            }
        }
        $stmt -> close();
        if (empty($filled['skills'])){
        $error[] = 'You need to tick at least one skill.';
        } else {
            foreach ($filled['skills'] as $skill_id){
                if (!in_array($skill_id, $valid_skill_ids, true)){
                    $error[] = 'Your skill does not exist in our skill list. 
                    Or you ticked the skill that is not belong to your position.';
                    break;
                }
            }
        }
    }
}

/* ----------------------------------------------------------------
                    Error Handling
----------------------------------------------------------------*/
// send error and valid inputs back to apply
if (!empty($error)) {
    mysqli_close($conn);
    $_SESSION['flash_error'] = $error;
    $_SESSION['flash_valid'] = $filled;
    header("Location: apply.php#form_sec");
    exit;
}

/* ----------------------------------------------------------------
                    Insert Data ONLY when ther's no error
----------------------------------------------------------------*/
// save validated data to the database
$mysql_dob = $dob -> format('Y-m-d');
$sql_insert = "
        INSERT INTO eoi 
        (job_ref, first_name, last_name, dob, 
        gender, street_address, suburb, state, 
        postcode, email, phone, other_skills)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?)
";
$stmt_eoi = $conn -> prepare($sql_insert);
$stmt_eoi -> bind_param("ssssssssssss", 
    $filled['ref_num'],
    $filled['first_name'],
    $filled['last_name'],
    $mysql_dob,
    $filled['gender'],
    $filled['street'],
    $filled['suburb'],
    $filled['state'],
    $filled['post_code'],
    $filled['email'],
    $filled['phone'],
    $other_skills);
$stmt_eoi -> execute();

// get eoi number
$eoi_number = $conn -> insert_id;
$stmt_eoi -> close();

// insert EOI number to eoi_skill table
$sql_eoi_skill_insert = "
        INSERT INTO eoi_skills (EOInumber, skill_id) VALUES (?,?)
";
$stmt_skill = $conn -> prepare($sql_eoi_skill_insert);
foreach ($filled['skills'] as $sid){
    $skill_id_int = (int)$sid;
    $stmt_skill -> bind_param("ii", $eoi_number, $skill_id_int);
    $stmt_skill -> execute();
}
$stmt_skill -> close();
$conn -> close();

// delete old inputs (if there's any)
unset($_SESSION['flash_error'], $_SESSION['flash_valid']);
?>

<!-- ----------------------------------------------------------------
                    HTML User Interface
---------------------------------------------------------------- -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="styles.css" rel="stylesheet">
    <link href="page_css/Apply/apply_var_style.css" rel="stylesheet">
    <link href="page_css/Apply/process_eoi.css" rel="stylesheet">
    <title>EOI</title>
    <style>
        body {
            background: repeating-linear-gradient(35deg,
                    #000000, var(--background-color),
                    #000000, var(--background-color),
                    #000000);
        }
    </style>
</head>

<body>
<!--Navigation Row-->
    <?php include 'common_html/nav.inc' ?>
<!-- EOI number and CTA -->
    <section>
        <p class="imp_text cyan">Your application number is: <span class="yellow"><?php echo htmlspecialchars((string)$eoi_number); ?></span></p>
        <p class="norm_text cyan">Congratulation! Your application is <span class="yellow">submitted</span></p>
    </section>
    
    <div id="end_button">
        <a class="norm_text cyan button" href="./apply.php">Return to Apply</a>
        <a class="norm_text cyan button" href="./index.php">Back to Home</a>
        <a class="norm_text cyan button" href="./about.php">About Meowdia</a>
    </div>
 <!--Footer Content-->
    <?php include 'common_html/footer.inc' ?>
</body>

</html>