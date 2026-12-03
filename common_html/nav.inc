<?php
  $page = $page ?? ""; /* each page sets $page before including, e.g. $page = "jobs"; */
?>

<!-- ---------  Navigation Row  ----------- -->
<nav class="nav-row">
    <a href="index.php" class="logo-link"><img src="Media/Navigation_bar/logo-ngan.svg" alt="Meowdia Agency"
            class="logo"></a>

    <details class="main-nav norm_text" open>

        <summary><img src="Media/Navigation_bar/Paw.svg" alt="navigation bar button" class="icon"></summary>

        <div>
            <a href="index.php" <?php if ($page == "home") echo 'class = "active" aria-current="page"'; else echo 'class="cyan"'; ?> style="padding-left: 0.2em;">Home</a>
            <a href="jobs.php" <?php if ($page == "jobs") echo 'class = "active" aria-current="page"'; else echo 'class="cyan"'; ?>>Jobs</a>
            <a href="apply.php" <?php if ($page == "apply") echo 'class = "active" aria-current="page"'; else echo 'class="cyan"'; ?>>Apply</a>
            <?php if ($page == "confirm") {?>
            <a href="#!" <?php if ($page == "confirm") echo 'class = "active" aria-current="page"'; else echo 'class="cyan"'; ?>>Confirm</a>
            <?php }?>
            <a href="about.php" <?php if ($page == "about") echo 'class="active" aria-current="page"'; else echo 'class="cyan"'; ?>>About</a>
            <a href="manage.php" <?php if ($page == "manage") echo 'class="active" aria-current="page"'; else echo 'class="cyan"'; ?>>Manage</a>

            <?php if ($page == "jobs") {?>
            <!--Search box is only on the jobs page-->
            <form class="nav-search" action="search.php" method="get" role="search">
                <input type="search" class="norm-text cyan" id="search-box" name="search" placeholder="Search"
                value="<?php if (isset($_GET['search'])) echo htmlspecialchars($_GET['search']); ?>">
                <button type="submit">
                    <img src="Media/Navigation_bar/maginifying-glass-navbar.svg" alt="Search button">
                </button>
            </form>
            <?php }?>
        </div>
    </details>
</nav>