<!DOCTYPE html>
<html lang="en">

<?php 
    include('social/classes/DB.php'); 
    include('social/classes/Login.php'); 
    include 'includes/head.php'; 
    ini_set('display_errors', 1); 
    ini_set('display_startup_errors', 1); 
    error_reporting(E_ALL); 
?>

<body>

<?php 
    include 'includes/navbar.php'; 
    if (Login::isLoggedIn()) { 
        $user_id = Login::isLoggedIn(); 
    } 
?>

<!-- Top Section -->
<section class="hero">
    <div class="container">
        <h1>Modern Web & Application Development</h1>
        <p>We build high-performance websites, custom applications, and scalable systems designed for real results.</p>

        <a href="#services" class="btn btn-light btn-lg me-2">Explore Services</a>
        <a href="#projects" class="btn btn-outline-light btn-lg">View Projects</a>
    </div>
</section>


<section class="section" id="services">
    <div class="container">

        <div class="section-title">
            <h2>What We Do</h2>
            <p>Full-stack solutions built for performance and scalability</p>
        </div>

        <div class="row g-4 fade-up">
            <div class="col-md-4">
                <div class="card h-100 card-btn" data-location="web-design">
                    <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?q=80&w=1200&auto=format&fit=crop" class="card-img-top">
                    <div class="card-body">
                        <h5>Web Design</h5>
                        <p>Modern responsive websites optimized for conversions.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 card-btn" data-location="software-development">
                    <img src="https://images.unsplash.com/photo-1555949963-aa79dcee981c?q=80&w=1200&auto=format&fit=crop" class="card-img-top">
                    <div class="card-body">
                        <h5>Application Development</h5>
                        <p>Custom software built for your business workflow.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 card-btn" data-location="it-support">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=1200&auto=format&fit=crop" class="card-img-top">
                    <div class="card-body">
                        <h5>IT Support</h5>
                        <p>Maintenance, fixes, and long-term technical support.</p>
                    </div>
                </div>
            </div>
        </div>
         <div class="row g-4 fade-up">
            <div class="col-md-4">
                <div class="card h-100 card-btn" data-location="seo">
                    <img src="img/seo.png" class="card-img-top">
                    <div class="card-body">
                        <h5>Search Engine Optimization</h5>
                        <p>Search Engine Optimization (SEO) is essential for increasing online visibility and driving organic traffic to your website.</p>
                    </div>
                </div>
            </div> 
             <div class="col-md-4">
                <div class="card h-100 card-btn" data-location="repair">
                    <img src="img/repair.png" class="card-img-top">
                    <div class="card-body">
                        <h5>Computer and Mobile Repair</h5>
                        <p>Fast, reliable repair services for laptops, smartphones, and tablets.</p>
                    </div>
                </div>
            </div>
              <div class="col-md-4">
                <div class="card h-100 card-btn" data-location="repair">
                    <img src="img/database.jpg" class="card-img-top">
                    <div class="card-body">
                        <h5>Database Management</h5>
                        <p>Scalable and secure database solutions to store, manage and protect your critical business data.</p>
                    </div>
                </div>
            </div> 
        </div>
    </div>
</section>


<section class="section bg-light" id="bootstrap">
    <div class="container">

        <div class="section-title">
            <h2>Built With Modern Tools</h2>
            <p>We use industry-standard frameworks for speed, security, and scalability</p>
        </div>

        <div class="row text-center g-4 fade-up">

            <div class="col-md-4">
                <i class="fab fa-bootstrap fa-3x text-primary mb-3"></i>
                <h5>Bootstrap 5</h5>
                <p>Responsive UI frameworks for fast development.</p>
            </div>

            <div class="col-md-4">
                <i class="fab fa-php fa-3x text-dark mb-3"></i>
                <h5>PHP Backend</h5>
                <p>Secure server-side logic and dynamic systems.</p>
            </div>

            <div class="col-md-4">
                <i class="fab fa-js fa-3x text-warning mb-3"></i>
                <h5>JavaScript</h5>
                <p>Interactive and modern frontend experiences.</p>
            </div>

        </div>
    </div>
</section>



<section class="section" id="projects">
    <div class="container">

        <div class="section-title">
            <h2>Current Projects</h2>
            <p>Live systems and active client work we maintain</p>
        </div>

        <div class="row g-4 fade-up">

            
            <div class="col-md-4">
                <div class="card project-card h-100">
                    <div class="project-img">
                        <img src="https://acadiawindows.com/wp-content/uploads/sites/2/2025/09/logofb-300x162.jpg">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5>Acadia Windows & Doors</h5>
                        <p>Full business website + maintenance + updates.</p>
                        <a href="https://acadiawindows.com" target="_blank" class="btn btn-project mt-auto">
                            Visit Website
                        </a>
                    </div>
                </div>
            </div>

            
            <div class="col-md-4">
                <div class="card project-card h-100">
                    <div class="project-img">
                        <img src="https://static.wixstatic.com/media/67a979_c5caf0ef057b49dcbe7ae54609b3c544~mv2.png">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5>A Hand From Above</h5>
                        <p>Disaster relief organization platform & backend support.</p>
                        <a href="https://mahollandpc.com/ahfa" target="_blank" class="btn btn-project mt-auto">
                            Visit Website
                        </a>
                    </div>
                </div>
            </div>

            
            <div class="col-md-4">
                <div class="card project-card h-100">
                    <div class="project-img">
                        <img src="img/newlogo.png">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5>Social Network Project</h5>
                        <p>Custom PHP social platform with messaging + posts.</p>
                        <a href="social" class="btn btn-project mt-auto">
                            Explore Project
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<section class="section" id="takeovers">
    <div class="container">

        <div class="section-title">
            <h2>Project Takeovers</h2>
            <p>We fix, rebuild, and modernize broken or outdated systems</p>
        </div>

        <div class="row g-4 fade-up">

            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h5>Legacy System Modernization</h5>
                        <p>Upgrade outdated applications into secure modern systems.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h5>Bug Fix & Recovery</h5>
                        <p>Fix broken systems, APIs, authentication, and logic issues.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h5>Performance Optimization</h5>
                        <p>Speed up slow websites and optimize backend performance.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h5>Full Rebuilds</h5>
                        <p>Complete rebuilds using modern frameworks and architecture.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>



<?php include 'includes/footer.php'; ?>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="js/close-flyout.js"></script>


    
<script>
    /* scrolling annimation */
const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('show');
        }
    });
});

document.querySelectorAll('.fade-up').forEach((el, index) => {
    el.style.transitionDelay = (index * 0.1) + 's';
    observer.observe(el);
});
</script>

<script>
	window.addEventListener('scroll', function () {
        const nav = document.querySelector('.navbar');
        nav.classList.toggle('shadow-sm', window.scrollY > 20);
    });
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Event listener for clicks on elements with the class 'card-btn'
    document.addEventListener("click", function (e) {
        // Use closest to get the nearest parent with the class 'card-btn'
        const card = e.target.closest(".card-btn");
        if (card) { // Ensure the clicked element is inside a .card-btn
            const location = card.getAttribute("data-location");
            window.location = location;
        }
    });
});
</script>
    
    
</body>
</html>