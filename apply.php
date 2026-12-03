<?php
/* 
filename: apply.php
author: le ba cao minh

created: September 21, 2026
last modified: December 4, 2026
description: php file for apply page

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
// page tag
$page = "apply";

// reset form
if(isset($_GET['reset'])){
    header("Location: apply.php#form_sec");
    exit;
}

// error and valid input handling
$error = $_SESSION['flash_error'] ?? [];
$valid = $_SESSION['flash_valid'] ?? [];

// database error
$db_error = [];

// Skill list array
$job_data = [];

// delete old inputs (if there's any) and then INSERT into MySQL
unset($_SESSION['flash_error'], $_SESSION['flash_valid']);

/* ----------------------------------------------------------------
                    Helper Functions
----------------------------------------------------------------*/
// helper neutralize html function
function neutral_html(string $str): string
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/* ----------------------------------------------------------------
                    Database Connection
----------------------------------------------------------------*/
require_once "settings.php";
mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect($host, $user, $pwd, $sql_db);

/* ----------------------------------------------------------------
                    Import job & skill from database
----------------------------------------------------------------*/
if (!$conn) {
    $db_error[] = "No database connection";
} else {
    $sql = "SELECT s.skill_id, s.skill_name, j.job_ref, j.title
    FROM job_skills s 
    INNER JOIN jobs j ON s.job_ref = j.job_ref
    ORDER BY j.job_ref, s.skill_id";
    $result = mysqli_query($conn, $sql);
    if (!$result) {
        $db_error[] = "Query error";
    } elseif (mysqli_num_rows($result) == 0) {
        $db_error[] = "No skill in the list";
    } else {
        while ($row = mysqli_fetch_assoc($result)) {
            $ref = $row['job_ref'];
            if (!isset($job_data[$ref])) {
                $job_data[$ref] = [
                    'title' => $row['title'],
                    'skills' => [],
                ];
            };
            if ($row['skill_id'] !== null) {
                $job_data[$ref]['skills'][] = [
                    'skill_id' => $row['skill_id'],
                    'skill_name' => $row['skill_name'],
                ];
            };
        }
    }
    mysqli_close($conn);
}

/* ----------------------------------------------------------------
                    Check job ref number
----------------------------------------------------------------*/
$selected_job = $valid['ref_num'] ?? $_GET['job_ref'] ?? '';
$selected_job = trim(strtoupper($selected_job));
$is_valid_job_ref_num = array_key_exists($selected_job, $job_data);

?>
<!-- ----------------------------------------------------------------
                    HTML User Interface
---------------------------------------------------------------- -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Mon Le">
    <meta name="description" content="This page is an application form for a job at Meowdia company.">
    <link rel="icon" type="image/svg+xml" href="Media/Navigation_bar/logo-ngan.svg">

    <link href="styles.css" rel="stylesheet">

    <link href="page_css/Apply/apply_var_style.css" rel="stylesheet">
    <link href="page_css/Apply/apply_style.css" rel="stylesheet">

    <title>Apply to Meowdia</title>

    <style>
        body {

            background: repeating-linear-gradient(35deg,
                    #000000, var(--background-color),
                    #000000, var(--background-color),
                    #000000, var(--background-color),
                    #000000);
        }

        a {
            z-index: 9999;
        }
    </style>
</head>

<body>
    <a id="top"></a>
    <!--Navigation Row-->
    <?php include 'common_html/nav.inc' ?>

    <header>
        <!--Header Content-->
        <h1 class="slogan yellow">APPLICATION</h1>
        <h1 class="slogan cyan">FORM</h1>


        <div id="header_des" class="norm_text cyan">
            <p>Join Meowdia to work performatively like the video!</p>
            <p>Please complete all fields below.</p>
        </div>

        <!--Import Timelapse Video-->

        <video width="640" height="360" autoplay controls loop muted class="video">
            <source src="Media/Apply/timelapse_small.mp4" type="video/mp4">
            Your browser does not support the video tag
        </video>

        <div id="header_info" class="imp_text cyan">
            <p><strong class="yellow">Closing date:</strong> 24 December 2026</p>
            <p><strong class="yellow">Location:</strong> Middle Street, Faker District, Summoner’s Rift City, T1 Nation
            </p>
        </div>
    </header>

    <div class="yel_bar_section"></div>

    <!--Recruitment Process Content-->
    <section id="recruit_process">

        <h2 class="heading cyan process">Our Recruitment Process</h2>
        <div class="yel_bar process"></div>

        <ol class="norm_text cyan" id="re_pro_list">
            <li><strong class="yellow">Submit the application:</strong> complete the form below.</li>
            <li><strong class="yellow">Confirmation:</strong> we will email you within 10 business days to confirm if we
                have received
                it.</li>
            <li><strong class="yellow">Screening:</strong> our recruitment team reviews applications against the
                position requirements.
            </li>
            <li><strong class="yellow">Interview:</strong> shortlisted applicants are contacted to arrange an interview.
            </li>
            <li><strong class="yellow">Outcome:</strong> all applicants are notified of the outcome 1 week after the
                interview.</li>
        </ol>
    </section>

    <div class="yel_bar_section"></div>
    <!--FAQ-->

    <section id="collection_notice">

        <h2 class="heading cyan notice">Collection Notice</h2>
        <div class="yel_bar col_not"></div>

        <div class="two_column">
            <dl class="col_1">
                <dt class="sub_heading one yellow">Who we are</dt>
                <dd class="norm_text cyan one">Meowdia collects this information.</dd>
                <dd>
                    <a href="mailto:meowdia_hr@company.com" class="norm_text cyan one mail">Contact:
                        meowdia_hr@company.com</a>
                </dd>

                <dt class="sub_heading yellow two">Why we collect it</dt>
                <dd class="norm_text cyan two">To assess your suitability for the position and to contact you after.
                </dd>

                <dt class="sub_heading yellow three">Who sees it</dt>
                <dd class="norm_text cyan three">Only our recruitment team and the hiring manager.</dd>
                <dd class="norm_text cyan three">We do not share it with third parties or send it overseas.</dd>


            </dl>
            <dl class="col_2">
                <dt class="sub_heading yellow four">If you do not provide it</dt>
                <dd class="norm_text cyan four">We cannot consider your application.</dd>

                <dt class="sub_heading yellow five" style="margin-top: 3em;">How long we keep it</dt>
                <dd class="norm_text cyan five">2 months after the position closes, then it is securely deleted.</dd>

                <dt class="sub_heading yellow six">Your rights</dt>
                <dd class="norm_text cyan six">You can ask to view, correct or delete your information at any time by
                    contacting meowdia_hr@company.com
                </dd>
            </dl>
        </div>
    </section>

    <div class="yel_bar_section"></div>

    <!--Application Form Content-->
    <section id="form_sec">
        <h2 class="heading form cyan">Form</h2>
        <div class="yel_bar form"></div>
        <em class="norm_text cyan" style="align-self: flex-start;">Every field is required except for Other Skills</em>
        <form class="form" method="post" action="process_eoi.php" novalidate>
            <h2 class="sub_heading yellow">Personal Information</h2>
            <div id="per_inf">
                <div class="field" id="first_name_holder">
                    <label for="F_name" class="norm_text yellow field_label">First name</label>
                    <div>
                        <input class="norm_text cyan input" type="text" id="F_name" name="F_name"
                            value="<?php echo neutral_html($valid['first_name'] ?? '') ?>">
                        <p class="norm_text cyan">Letters only, up to 20 characters</p>
                    </div>

                </div>
                <div class="field" id="last_name_holder">
                    <label for="L_name" class="norm_text yellow field_label">Last name</label>
                    <div>
                        <input class="norm_text cyan input" type="text" id="L_name" name="L_name"
                            value="<?php echo neutral_html($valid['last_name'] ?? '') ?>">
                        <p class="norm_text cyan">Letters only, up to 20 characters</p>
                    </div>
                </div>
                <div class="field" id="dob_holder">
                    <label for="dob" class="norm_text yellow field_label">Date of birth</label>
                    <div>
                        <input class="norm_text cyan input" type="text" id="dob" name="bdate"
                            value="<?php echo neutral_html($valid['dob'] ?? '') ?>" placeholder="dd/mm/yyyy">
                        <p class="norm_text cyan">Used to verify you meet the legal working-age requirement</p>
                    </div>
                </div>
                <fieldset class="norm_text cyan input container" id="gender_holder">
                    <legend class="norm_text yellow">Gender</legend>
                    <input class="checkmark" type="radio" id="Female" name="gender"
                        value="Female" <?php echo (($valid['gender'] ?? '') === 'Female') ? 'checked' : '' ?> />
                    <label for="Female" class="norm_text cyan">Female</label>
                    <input class="checkmark" type="radio" id="Male" name="gender"
                        value="Male" <?php echo (($valid['gender'] ?? '') === 'Male') ? 'checked' : '' ?> />
                    <label for="Male" class="norm_text cyan">Male</label>
                    <input class="checkmark" type="radio" id="Others" name="gender"
                        value="Others" <?php echo (($valid['gender'] ?? '') === 'Others') ? 'checked' : '' ?> />
                    <label for="Others" class="norm_text cyan">Others</label>
                </fieldset>
            </div>


            <h2 class="sub_heading yellow">Contact & Location</h2>
            <div id="con_loc">
                <div class="field" id="email_holder">
                    <label for="email" class="norm_text yellow field_label">Email</label>
                    <div>
                        <input class="norm_text cyan input" type="text" id="email" name="email"
                            value="<?php echo neutral_html($valid['email'] ?? '') ?>">
                        <p class="norm_text cyan">Where you receive the result</p>
                    </div>
                </div>
                <div class="field" id="phone_holder">
                    <label for="phone" class="norm_text yellow field_label">Phone</label>
                    <div>
                        <input class="norm_text cyan input" type="text" id="phone" name="phone"
                            value="<?php echo neutral_html($valid['phone'] ?? '') ?>">
                        <p class="norm_text cyan">8 to 12 digits, no space</p>
                    </div>
                </div>
                <div class="field" id="address_holder">
                    <label for="street" class="norm_text yellow field_label">Street Address</label>
                    <div>
                        <input class="norm_text cyan input" type="text" id="street" name="street"
                            value="<?php echo neutral_html($valid['street'] ?? '') ?>">
                        <p class="norm_text cyan">Up to 40 characters</p>
                    </div>
                </div>
                <div class="field" id="suburb_holder">
                    <label for="suburb" class="norm_text yellow field_label">Suburb/Town</label>
                    <div>
                        <input class="norm_text cyan input" type="text" id="suburb" name="suburb"
                            value="<?php echo neutral_html($valid['suburb'] ?? '') ?>">
                        <p class="norm_text cyan">Up to 40 characters</p>
                    </div>
                </div>
                <div class="field" id="state_holder">
                    <label for="state" class="norm_text yellow field_label">State</label>
                    <div>
                        <select class="norm_text cyan input" name="state" id="state">
                            <option value="">Please select</option>
                            <option value="VIC" <?php echo (($valid['state'] ?? '') === 'VIC') ? 'selected' : '' ?>>VIC</option>
                            <option value="NSW" <?php echo (($valid['state'] ?? '') === 'NSW') ? 'selected' : '' ?>>NSW</option>
                            <option value="QLD" <?php echo (($valid['state'] ?? '') === 'QLD') ? 'selected' : '' ?>>QLD</option>
                            <option value="NT" <?php echo (($valid['state'] ?? '') === 'NT') ? 'selected' : '' ?>>NT</option>
                            <option value="WA" <?php echo (($valid['state'] ?? '') === 'WA') ? 'selected' : '' ?>>WA</option>
                            <option value="SA" <?php echo (($valid['state'] ?? '') === 'SA') ? 'selected' : '' ?>>SA</option>
                            <option value="TAS" <?php echo (($valid['state'] ?? '') === 'TAS') ? 'selected' : '' ?>>TAS</option>
                            <option value="ACT" <?php echo (($valid['state'] ?? '') === 'ACT') ? 'selected' : '' ?>>ACT</option>
                        </select>
                    </div>
                </div>
                <div class="field" id="postcode_holder">
                    <label for="postcode" class="norm_text yellow field_label">Postcode</label>
                    <div>
                        <input class="norm_text cyan input" type="text" id="postcode" name="postcode"
                            value="<?php echo neutral_html($valid['post_code'] ?? '') ?>">
                        <p class="norm_text cyan">4 digits</p>
                    </div>
                </div>
            </div>

            <h2 class="sub_heading yellow pos_skill">Position & Skills</h2>
            <div id="ref_num_holder">
                <label class="norm_text yellow" for="ref_num">Job reference number</label>
                <input class="norm_text cyan input" id="ref_num" type="text" name="ref_num"
                    value="<?php echo neutral_html($selected_job) ?>">
                <div>
                    <p class="norm_text cyan">Front-end Developer: FED01</p>
                    <p class="norm_text cyan">UI/UX Designer: UID02</p>
                </div>
            </div>
            <div id="skill_list">
                <?php if (empty($db_error)): ?>
                    <?php if ($is_valid_job_ref_num): ?>
                        <fieldset class="skill_list">
                            <legend class="sub_heading cyan"><?= neutral_html($job_data[$selected_job]['title']) ?> (<?= neutral_html($selected_job) ?>)</legend>
                            <em class="norm_text yellow">Select all that applied</em>
                            <?php foreach ($job_data[$selected_job]['skills'] as $skill): ?>
                                <p class="norm_text cyan">
                                    <input
                                        type="checkbox"
                                        id="skill_<?= neutral_html((string)$skill['skill_id']) ?>"
                                        name="skills[]"
                                        value="<?= neutral_html((string)$skill['skill_id']) ?>"
                                        <?= in_array((string)$skill['skill_id'], $valid['skills'] ?? [], true) ? 'checked' : '' ?>>
                                    <label for="skill_<?= neutral_html((string)$skill['skill_id']) ?>">
                                        <?= neutral_html((string)$skill['skill_name']) ?>
                                    </label>
                                </p>
                            <?php endforeach; ?>
                        </fieldset>
                    <?php else: ?>
                        <?php foreach($job_data as $job_ref => $job_skill): ?>
                            <fieldset class="skill_list">
                                <legend class="sub_heading cyan"><?= neutral_html($job_skill['title'])?> (<?= neutral_html($job_ref) ?>)</legend>
                                <em class="norm_text yellow">Select all that applied</em>
                                <?php foreach ($job_skill['skills'] as $skill): ?>
                                    <p class="norm_text cyan">
                                        <input
                                            type="checkbox"
                                            id="skill_<?= neutral_html($skill['skill_id']) ?>"
                                            name="skills[]"
                                            value="<?= neutral_html($skill['skill_id']) ?>"
                                            <?= in_array((string)$skill['skill_id'], $valid['skills'] ?? [], true) ? 'checked' : '' ?>>
                                        <label for="skill_<?= neutral_html($skill['skill_id']) ?>">
                                            <?= neutral_html((string)$skill['skill_name']) ?>
                                        </label>
                                    </p>
                                <?php endforeach; ?>
                            </fieldset>
                        <?php endforeach; ?>
                    <?php endif; ?>
                <?php else: ?>
                    <?php foreach($db_error as $er): ?>
                            <em class="imp_text yellow">Database Errors: </em>
                            <p class="norm_text cyan"><?= neutral_html($er)?><span class="yellow"> X</span></p>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div id="other">
                <label class="norm_text yellow" for="other_skill">Other Skills Optional</label>
                <textarea class="norm_text cyan input" id="other_skill" name="other_skill" rows="4" cols="40"
                    placeholder="Type anything that you think is valuable for this position..."><?php echo neutral_html($valid['other_skill'] ?? '') ?></textarea>
                <div id="consent_holder">
                    <input type="checkbox" id="consent" name="consent"
                        value="consent" <?php echo (neutral_html($valid['consent'] ?? '') === 'consent') ? 'checked' : '' ?>>
                    <label class="norm_text cyan" for="consent">I have read the Collection Notice above and consent to
                        Meowdia using the information I provide in this form to assess my application.</label>
                </div>
            </div>

            <!-- Loop to print all error messages -->
            <?php if (!empty($error)): ?>
                <div class='norm_text yellow' id='error_messages'>
                    <ul>
                        <?php foreach ($error as $err): ?>
                            <li><?php echo neutral_html($err) ?></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endif ?>

            <div id="submit_reset">
                <input class=" imp_text cyan button input" id="submit" type="submit" value="Apply">
                <a href="./apply.php?reset=1" class=" imp_text cyan button input" id="reset">Reset form</a>
            </div>
        </form>
    </section>

    <!--End Button Content-->

    <div id="end_button">
        <a class="norm_text cyan button" href="./jobs.php">Return to Jobs</a>
        <a class="norm_text cyan button" href="#top">Back to Top</a>
        <a class="norm_text cyan button" href="./about.php">About Meowdia</a>
    </div>

    <!--Footer Content-->
    <?php include 'common_html/footer.inc' ?>
</body>

</html>