<!DOCTYPE html>
<html lang="en">

<?php 
include('social/classes/DB.php'); 
include('social/classes/Login.php'); 
include 'includes/head.php'; 

ini_set('display_errors', 1);
error_reporting(E_ALL);
?>

<body>

<?php include 'includes/navbar.php'; ?>


<section class="hero" style="padding:100px 0; background:#013c8b; color:white;">
    <div class="container text-center">
        <h1>Professional Web Design</h1>
        <p>Modern, high-performance websites built for speed, scalability, and conversions.</p>
        <a href="#form" class="btn btn-light btn-lg mt-3">Start Your Project</a>
    </div>
</section>


<section class="section py-5">
    <div class="container">
        <div class="section-title text-center mb-5">
            <h2>Built for Performance</h2>
            <p>We use modern technologies to deliver fast and scalable websites</p>
        </div>

        <div class="row g-4">

            
            <div class="col-md-4" data-aos="fade-up">
                <div class="card h-100 shadow-sm">
                    <img src="https://images.pexels.com/photos/3861969/pexels-photo-3861969.jpeg?auto=compress&cs=tinysrgb&w=1200" 
                         class="card-img-top" alt="Bootstrap Web Design">
                    <div class="card-body">
                        <h5>Bootstrap 5</h5>
                        <p>Mobile-first responsive layouts that adapt beautifully to any device.</p>
                    </div>
                </div>
            </div>

            
            <div class="col-md-4" data-aos="fade-up">
                <div class="card h-100 shadow-sm">
                    <img src="https://images.pexels.com/photos/3861972/pexels-photo-3861972.jpeg?auto=compress&cs=tinysrgb&w=1200" 
                         class="card-img-top" alt="PHP Backend Development">
                    <div class="card-body">
                        <h5>PHP Backend</h5>
                        <p>Secure server-side processing and powerful database interactions.</p>
                    </div>
                </div>
            </div>

            
            <div class="col-md-4" data-aos="fade-up">
                <div class="card h-100 shadow-sm">
                    <img src="https://images.pexels.com/photos/3861970/pexels-photo-3861970.jpeg?auto=compress&cs=tinysrgb&w=1200" 
                         class="card-img-top" alt="JavaScript Interactive UI">
                    <div class="card-body">
                        <h5>JavaScript</h5>
                        <p>Dynamic and interactive user experiences that engage your visitors.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<section class="section bg-light py-5">
    <div class="container">
        <div class="row align-items-center g-5" data-aos="fade-up">

            <div class="col-md-6">
                <img src="https://images.pexels.com/photos/1181675/pexels-photo-1181675.jpeg?auto=compress&cs=tinysrgb&w=900" 
                     class="img-fluid rounded shadow" alt="Website Redesign">
            </div>

            <div class="col-md-6">
                <h2 style="color:#013c8b;">We Take Over Existing Websites</h2>
                <p>Already have a website? No problem — we can take over any site, no matter how it was built.</p>
                <ul>
                    <li>Bootstrap & custom-built platforms</li>
                    <li>Wix & Squarespace</li>
                    <li>WordPress & CMS platforms</li>
                    <li>Sites built by other designers</li>
                </ul>
                <p>Whether it needs fixes, redesign, performance improvements, or full modernization, we can help.</p>
                <a href="#form" class="btn btn-primary mt-2" style="background:#013c8b; border:none;">
                    Request Help
                </a>
            </div>

        </div>
    </div>
</section>


<section class="section py-5 text-center">
    <div class="container">
        <h2>Ready to Build or Upgrade Your Website?</h2>
        <p>Let’s create something modern, fast, and built to convert.</p>
        <a href="#form" class="btn btn-primary btn-lg" style="background:#013c8b; border:none;">
            Get Started
        </a>
    </div>
</section>


<section id="form" class="section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card shadow-sm border-0 p-4">

                    <h3 class="mb-4" style="color:#013c8b;">Start Your Web Design Project</h3>

                    <form id="webDesignForm">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Full Name *</label>
                                <input type="text" id="name" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Business Name</label>
                                <input type="text" id="business" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Email *</label>
                                <input type="email" id="email" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="text" id="phone" class="form-control">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Domain Name</label>
                                <input type="text" id="domain" class="form-control" placeholder="example.com">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Primary Color</label>
                                <input type="color" id="primary_color" class="form-control form-control-color w-100">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Secondary Color</label>
                                <input type="color" id="secondary_color" class="form-control form-control-color w-100">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Project Details *</label>
                                <textarea id="message" rows="5" class="form-control" required></textarea>
                            </div>

                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn w-100" style="background:#013c8b; color:white;">
                                Submit Request
                            </button>
                        </div>

                        <div id="formMessage" class="mt-2"></div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script type="text/javascript" src="js/close-flyout.js"></script>
<script>
AOS.init();

document.getElementById("webDesignForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const formMessage = document.getElementById("formMessage");
	console.log(document.getElementById("primary_color").value);
    const data = {
        name: document.getElementById("name").value,
        business: document.getElementById("business").value,
        email: document.getElementById("email").value,
        phone: document.getElementById("phone").value,
        domain: document.getElementById("domain").value,
        primary_color: document.getElementById("primary_color").value,
        secondary_color: document.getElementById("secondary_color").value,
        message: document.getElementById("message").value
    };

    fetch("api/web-design-form", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(res => {
        if(res.success) {
            formMessage.innerHTML = '<div class="alert alert-success">' + res.message + '</div>';
            document.getElementById("webDesignForm").reset();
        } else if(res.error) {
            formMessage.innerHTML = '<div class="alert alert-danger">' + res.error + '</div>';
        }
    })
    .catch(() => {
        formMessage.innerHTML = '<div class="alert alert-danger">Error submitting form</div>';
    });
});
</script>

</body>
</html>