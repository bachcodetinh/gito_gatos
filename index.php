<?php $page = "home"; ?>
<!-- 

filename: index.html
author: Nguyen Hoang Dang Duong

created: October 8, 2026
last modified: December 6, 2026
description: php file for index page

AI acknowledgement: Dang Duong use Gemini (Google, October 2026) for brain storming codes and fixing minor problems
                    All AI-generated code was for referencing and reviewed before adapted

-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Duong">
    <meta name="description" content="This page gives a introduction about Meowdia as an agency, listed products made.">
    <title>Home - Meowdia Agency</title>
    <link rel="icon" type="image/x-icon" href="Media/Navigation_bar/logo-ngan.svg">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="page_css/Index/index.css">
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

        main {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        div + img {
            margin: 0;
        }

        .main_logo img {
            height: 5rem;
            width: auto;
            display: inline-block;
            margin-right: 0.7rem;
        }

        .nav-search input::placeholder {
            font-family: var(--nokio-font);
        }

        .main-nav a {
            color: var(--main-color);
            font-family: var(--nokio-font);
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

        .norm_text {
            font-family: var(--nokio-font);
            font-size: var(--body-font-size);
            letter-spacing: var(--nokio-spacing);
        }

        .nav-row {
            margin: 0;
            margin-top: var(--margin-outer);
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
        <h1>
            <span class="slogan-block top-text">
                <span class="top-text">GIVE US</span>
                <span class="yellow-text">PAWSOME</span> IDEAS
            </span>
            <br>
            <span class="slogan-block bottom-text">
                <span class="top-text">WE BRING</span>
                <span class="yellow-text">PURR-FECT</span> PRODUCTS
            </span>
        </h1>
    </header>

    <div class="yel_bar_section"></div>
    
    <!-- ----------  Body Section  ---------- -->
    <main>

        <!-- ----------  About Meowdia (Who We Are) Section  ---------- -->
        <section class="who_we_are_card">
            <h2 class="section_title underline_title">Who We Are</h2>

            <div class="about-intro-flex">
                <div class="intro-media">
                    <img src="Media/Index/clapperboard.png" alt="Neon cyan and yellow cinema clapperboard illustration representing Meowdia's film and digital production">
                </div>
                <div class="intro_text">
                    <div class="main_logo">
                        <img src="Media/Index/logo-text.svg" alt="Meowdia agency wordmark logo">is a creative digital media agency.
                    </div>
                    We design responsive, engaging websites, build distinctive brand identities, and produce digital content that connects clients with their audiences.
                </div>
            </div>

            <div class="pillars-flex">
                <article class="pillar-item">
                    <h3>Our Vision</h3>
                    <p><strong>Bringing Creativity to Life.</strong> To become the leading digital agency where creativity meets front-end development, turning visionary ideas into reality.</p>
                </article>
                <article class="pillar-item">
                    <h3>Our Mission</h3>
                    <p><strong>Fostering Digital Success</strong> for our clients. Through collaborative teamwork, we build top-notch web products that give our clients an excellent digital presence.</p>
                </article>
                <article class="pillar-item">
                    <h3>Why Meowdia?</h3>
                    <p><strong>Design and development meet here.</strong> We combine creativity and code without compromising either, and we iterate quickly so every design is ready for launch.</p>
                </article>
            </div>
        </section>

        <div class="yel_bar_section"></div>

        <!-- ----------  Services & Pricing Table Section  ---------- -->
        <section class="who_we_are_card">
            <h2 class="section_title underline_title">Services &amp; Packages</h2>
            <div class="table-responsive">
                <table class="services_table">
                    <caption>Comparison of Meowdia digital agency service packages and timelines</caption>
                    <thead>
                        <tr>
                            <th rowspan="2" scope="col">Department</th>
                            <th rowspan="2" scope="col">Service</th>
                            <th colspan="2" scope="colgroup">Package Tiers (AUD)</th>
                        </tr>
                        <tr>
                            <th scope="col">Starter</th>
                            <th scope="col">Full Production</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th rowspan="2" scope="rowgroup">Web &amp; UI</th>
                            <td>Responsive Website Development</td>
                            <td>$1,500</td>
                            <td>$3,500</td>
                        </tr>
                        <tr>
                            <td>UI/UX Design System &amp; Prototyping</td>
                            <td>$1,200</td>
                            <td>$2,800</td>
                        </tr>
                        <tr>
                            <th rowspan="2" scope="rowgroup">Media &amp; Motion</th>
                            <td>3D Product Animation &amp; Motion Ads</td>
                            <td>$1,000</td>
                            <td>$2,500</td>
                        </tr>
                        <tr>
                            <td>Brand Identity &amp; Promotional Poster</td>
                            <td>$800</td>
                            <td>$1,800</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <div class="yel_bar_section"></div>

        <!-- ----------  Products Section  ---------- -->
        <section class="who_we_are_card">
            <h2 class="section_title underline_title">Our Products</h2>
            <div class="product_gallery">
                <div class="work">
                    <img src="Media/Index/to_gai.jpg" alt="Promotional still from Tổ Gai short film shortlisted at the Vietnam Micro Film festival">
                    <div class="layer">
                        <h3>Tổ Gai short film</h3>
                        <p>Inspiring <strong>Viet Nam Micro Film</strong> shortlist.</p>
                    </div>
                </div>
                <div class="work">
                    <video src="Media/Index/Pepsi-motion-concept.mp4" autoplay loop muted playsinline controls></video>
                    <div class="layer">
                        <h3>Pepsi: Motion concept</h3>
                        <p><strong>3D product animation</strong> with<br>realistic condensation and cinematic lighting, made for digital ads.</p>
                    </div>
                </div>
                <div class="work">
                    <img src="Media/Index/Meowdia_web.png" alt="Screenshot of the Meowdia creative digital agency home page interface">
                    <div class="layer">
                        <h3>Meowdia Home Page</h3>
                        <p>Our <strong>Meowdia agency website</strong> developed by us.</p>
                    </div>
                </div>
                <div class="work">
                    <img src="Media/Index/Screenshot(343).png" alt="Promotional game poster artwork for Armored Core: For Answer">
                    <div class="layer">
                        <h3>AC4A</h3>
                        <p>Promotional poster for the game<br><strong>Armored Core: 4 Answer.</strong></p>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <!-- ----------End Button Content---------- -->

    <div id="end_button">
        <a class="norm_text cyan button" href="#top">Back to Top</a>
        <a class="norm_text cyan button" href="./jobs.php">Explore Careers</a>
    </div>

    <!-- ----------Footer Content---------- -->

    <?php include 'common_html/footer.inc' ?>
</body>
</html>
