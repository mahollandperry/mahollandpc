<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
    <div class="container-fluid">

        <a class="navbar-brand" href="/">
            <img class="navbar-logo d-inline-block align-middle" src="img/newlogo.png" alt="Logo">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarResponsive">
            
            <button class="btn btn-sm btn-light close-flyout d-md-none" type="button" aria-label="Close">
                &times;
            </button>

           
            <ul class="navbar-nav ms-auto align-items-md-center">
                <li class="nav-item">
                    <a class="nav-link <?= ($page == "about.php" || $page == "about") ? 'active' : ''; ?>" href="about">About</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="servicesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Services
                    </a>
              
                    <ul class="dropdown-menu" aria-labelledby="servicesDropdown">
                        <li><a class="dropdown-item <?= ($page == "web-design.php" || $page == "web-design") ? 'active' : ''; ?>" href="web-design">Web Design</a></li>
                        <li><a class="dropdown-item <?= ($page == "software-development.php" || $page == "software-development") ? 'active' : ''; ?>" href="software-development">Software Development</a></li>
                        <li><a class="dropdown-item <?= ($page == "takeovers.php" || $page == "takeovers") ? 'active' : ''; ?>" href="takeovers">Project Takeovers</a></li>
                        <li><a class="dropdown-item <?= ($page == "it-support.php" || $page == "it-support") ? 'active' : ''; ?>" href="it-support">IT Support</a></li>
                        <li><a class="dropdown-item <?= ($page == "web-hosting.php" || $page == "web-hosting") ? 'active' : ''; ?>" href="web-hosting">Web Hosting</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= ($page == "portfolio.php" || $page == "portfolio") ? 'active' : ''; ?>" href="portfolio">Portfolio</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= ($page == "contact.php" || $page == "contact") ? 'active' : ''; ?>" href="contact">Contact</a>
                </li>

                <?php if (Login::isLoggedIn()) { ?>
                    <li class="nav-item"><a class="nav-link" href="social/logout.php">Logout</a></li>
                <?php } else { ?>
                    <li class="nav-item"><a class="nav-link" href="social/login.php">Login</a></li>
                <?php } ?>
            </ul>
        </div>
    </div>
</nav>