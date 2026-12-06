<?php
    require_once "settings.php";
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = @mysqli_connect($host, $user, $pwd, $sql_db);
    $page = "about";

    $members = [];
    $contributions = [];
    $db_error = "";

    $photos = [
        '106913256' => 'Media/About/1920_1280_pics/Ngan-profile-pic.jpg',
        '106913104' => 'Media/About/1920_1280_pics/DSC_1714_1.jpg',
        '106913544' => 'Media/About/1920_1280_pics/DSC01519-3.jpg'
    ];

if (!$conn) {
    $db_error = "Meow! Our cat chewed through the database cable. Try again later!";
} else {
    $mem_sql = "SELECT m.*,
                       GROUP_CONCAT(DISTINCT mr.role_name ORDER BY mr.id SEPARATOR ', ') AS roles,
                       GROUP_CONCAT(DISTINCT ms.section_name ORDER BY ms.id SEPARATOR ', ') AS sections
                FROM members m
                LEFT JOIN member_roles mr ON m.student_id = mr.student_id
                LEFT JOIN member_sections ms ON m.student_id = ms.student_id
                GROUP BY m.student_id
                ORDER BY FIELD(m.student_id, '106913256', '106913104', '106913544')";
    $mem_res = mysqli_query($conn, $mem_sql);

    if (!$mem_res) {
        $db_error = "A cat walked across the keyboard and broke the query. Debugging meow...";
    } else {
        while ($row = mysqli_fetch_assoc($mem_res)) {
            $members[] = $row;
        }
        mysqli_free_result($mem_res);
    }

    $sql = "SELECT student_id, project_part, project_contributions FROM contributions ORDER BY project_part ASC";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $contributions[$row['student_id']][] = $row;
        }
        mysqli_free_result($result);
    }
    mysqli_close($conn);
}
?>
<!-- 

filename: about.html
author: Nguyen Hoang Dang Duong

created: October 8, 2026
last modified: December 6, 2026
description: php file for about page

AI acknowledgement: Dang Duong use Gemini (Google, October 2026) for brain storming codes and fixing minor problems
                    All AI-generated code was for referencing and reviewed before adapted

-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Duong">
    <meta name="description" content="This page give a short introduction about our team and information about each member. With Acknowledgement of Country at the end.">
    <title>About Us - Meowdia Agency</title>
    <link rel="icon" type="image/x-icon" href="Media/Navigation_bar/logo-ngan.svg">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="page_css/About/about.css">
    <style>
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

        .swin-id {
            color: var(--secondary-color);
            font-style: italic;
        }

        #end_button a {
            color: var(--main-color);
            font-family: var(--nokio-font);
            text-decoration: none;
        }

        #end_button a:hover {
            color: var(--background-color);
        }

        .yel_bar_section {
            margin-left: auto;
            margin-right: auto;
        }

        a {
            position: relative;
            z-index: 9999;
        }
    </style>
</head>
<body>
    <a id="top"></a>
    <!-- ---------  Navigation Row  ----------- -->

    <?php include "common_html/nav.inc"; ?>

    <!-- ----------  Header Section  ---------- -->
    <header>
        <div class="header-main-content">
            <div class="header-text">
                <h1>ABOUT <br><span style="color: var(--secondary-color);">OUR TEAM</span></h1>
                <div class="team-meta-list">
                    <ul>
                        <li><strong>Group:</strong> Gito_gatos</li>
                        <li><strong>Class:</strong> COS10026 (Sem 1 AY 26-27)</li>
                        <li><strong>Schedule:</strong>
                            <ul>
                                <li>Friday | 8:00 - 12:00</li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
            <figure class="main-group-photo">
                <img src="Media/About/about_image_cleaned.jpg" alt="Gito gatos group photo">
                <figcaption>Our Team Photo</figcaption>
            </figure>
        </div>
    </header>
    
    <div class="yel_bar_section"></div>

    <!-- ----------  Members Section  ---------- -->
    <main>
        <div class="team-profiles-container">
            <?php if ($db_error) { ?>
                <p><?= htmlspecialchars($db_error) ?></p>
            <?php } else { foreach ($members as $i => $m) {
                $sid = $m['student_id'];
                $email = $sid . '@student.swin.edu.au';
                $card_cls = ($i % 2 === 0) ? "profile-card image-left" : "profile-card";
            ?>
                <div class="<?= $card_cls ?>">
                    <h2 class="member-name underline-title"><?= htmlspecialchars($m['member_name']) ?></h2>
                    <div class="card-body">
                        <div class="member-info">
                            <h3>Contribution</h3>
                            <dl>
                                <dt>Roles</dt>
                                <dd><?= htmlspecialchars($m['roles'] ?? '') ?></dd>
                                <dt>Sections</dt>
                                <dd><?= htmlspecialchars($m['sections'] ?? '') ?></dd>
                                <?php foreach ($contributions[$sid] ?? [] as $item) { ?>
                                    <dt>Project part <?= htmlspecialchars($item['project_part']) ?></dt>
                                    <dd><?= htmlspecialchars($item['project_contributions']) ?></dd>
                                <?php } ?>
                            </dl>
                            <h3>Personal Information</h3>
                            <dl>
                                <dt>Full name</dt>
                                <dd><?= htmlspecialchars($m['member_name']) ?></dd>
                                <dt>Nick name</dt>
                                <dd><?= htmlspecialchars($m['nick_name']) ?></dd>
                                <dt>Student ID</dt>
                                <dd class="swin-id"><?= htmlspecialchars($sid) ?></dd>
                                <dt>Email Swinburne</dt>
                                <dd class="swin-email">
                                    &laquo;<a href="mailto:<?= htmlspecialchars($email) ?>"><?= htmlspecialchars($email) ?></a>&raquo;
                                </dd>
                                <dt>Quote (Vi)</dt>
                                <dd lang="vi">&quot;<?= htmlspecialchars($m['quote_vi']) ?>&quot;</dd>
                                <dt>Quote (En)</dt>
                                <dd><?= htmlspecialchars($m['quote_en']) ?></dd>
                            </dl>
                        </div>
                        <div class="member-photo-box">
                            <img src="<?= htmlspecialchars($photos[$sid] ?? '') ?>" alt="<?= htmlspecialchars($m['member_name']) ?>">
                        </div>
                    </div>
                </div>
            <?php } } ?>
        </div>

        <div class="yel_bar_section"></div>

        <!-- ----------  Fun Fact Table  ---------- -->
        <div class="table-container">
            <table>
                <caption>Table consist of every member's fun fact</caption>
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Random Fun Fact</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($db_error) { ?>
                        <tr>
                            <td colspan="2"><?= htmlspecialchars($db_error) ?></td>
                        </tr>
                    <?php } else { foreach ($members as $m) { ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($m['short_name']) ?></strong></td>
                            <td><?= htmlspecialchars($m['fun_fact']) ?></td>
                        </tr>
                    <?php } } ?>
                </tbody>
            </table>
        </div>

        <div class="yel_bar_section"></div>

        <!-- ----------  Acknowledgement of Country Section  ---------- -->
        <!-- 
        Acknowledgement of Country was generated using AI and revised by Cao Minh
        Overleaf was used to generate html codes
        https://overleaf.com
        -->
        <article class="latex-content">
            <h2 class="member-name underline-title">Acknowledgement of Country</h2>
            <h3 id="statement">Statement</h3>

            <p>Meowdia was created by students of Swinburne Vietnam in Can Tho, a
            city in the Mekong Delta. This region is shared by many communities,
            including the Kinh majority and the Khmer, Hoa and other ethnic groups
            whose cultures have shaped it over generations. We acknowledge these
            communities and pay our respects to their traditions and elders, post
            and present. We recognise that language, culture and connection to place
            are central to who people are.</p>

            <p>We are also building this site for an audience in Australia, and we
            acknowledge Aboriginal and Torres Strait Islander peoples as the
            Traditional Owners and Custodians of Country throughout Australia.</p>

            <h3 id="why-this-is-here">Why this is here</h3>

            <p>Creative work shapes how people see themselves and each other, so we
            start from respect. Recognising the peoples who share Can Tho is the
            first step in showing the workplace Meowdia wants to be: one that
            welcomes people of every ethnic background, language and culture. We
            want our work to represent the communities around us fairly and with
            care.</p>

            <h3 id="what-we-do-about-it">What we do about it</h3>

            <p>We encourage applications from people of all ethnic backgrounds,
            including Khmer, Hoa and other ethnic minority communities.</p>

            <p>We design this site to be accessible, so everyone can use it.</p>

            <p>We do not use cultural symbols, patterns, music or festival imagery
            from any community without permission and credit.</p>

            <p>We commit to learning from the communities around us and to listening
            when they tell us how we can represent them better.</p>

            <h3 id="what-we-do-about-it-1">What we do about it</h3>

            <p><em>Cần Thơ boosts policies to improve Khmer livelihoods.</em> (2025, September 23). Việt Nam News.<br>
            <a href="https://vietnamnews.vn/society/1725746/can-tho-boosts-policies-to-improve-khmer-livelihoods.html" target="_blank">https://vietnamnews.vn/society/1725746/can-tho-boosts-policies-to-improve-khmer-livelihoods.html</a></p>

            <p><em>Bảo tàng Dân tộc học Việt Nam [Vietnam Museum of Ethnology].</em>  (2021).<br>
            <a href="https://www.vme.org.vn/" target="_blank">https://vme.org.vn</a></p>

            <figure class="aoc-figure">
                <img class="aoc-photo" src="./Media/About/10-facts-about-khmer-new-year-celebration-1690159571-1024x703.jpg" alt="Khmer community members celebrating Chol Chnam Thmay (Khmer New Year) in traditional attire">
                <figcaption class="aoc-caption">
                    Image source: <em>10 Facts About Khmer New Year Celebration</em>, <a href="https://vietnamnet.vn" target="_blank">VietNamNet</a> (Used for educational purposes).
                </figcaption>
            </figure>
        </article>

    </main>

    <!-- ----------End Button Content---------- -->

        <div id="end_button">
        <a class="norm_text cyan button" href="./jobs.php">Return to Jobs</a>
        <a class="norm_text cyan button" href="#top">Back to Top</a>
        <a class="norm_text cyan button" href="./index.php">About Meowdia</a>
    </div>

    <!-- ----------Footer Content---------- -->

    <?php include 'common_html/footer.inc' ?>
</body>
</html>
