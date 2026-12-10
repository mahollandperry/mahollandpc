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

<?php include 'includes/navbar.php'; ?>

<section class="hero" style="padding:80px 0; background:#013c8b; color:white;">
    <div class="container text-center">
        <h1>Contact Us</h1>
        <p>Tell us what you need and we’ll get back to you shortly</p>
    </div>
</section>

<section class="section py-5">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-lg-7">

                <div class="card shadow-sm border-0 p-4">

                    <h3 class="mb-4" style="color:#013c8b;">Project Inquiry</h3>

                    <form id="contactForm" method="POST">

                        <div class="row g-3">

                            
                            <div class="col-md-6">
                                <label class="form-label">Full Name *</label>
                                <input 
                                       type="text" 
                                       name="name" 
                                       id="name"
                                       class="form-control" 
                                       required
                                >
                            </div>
                           

                            
                            <div class="col-md-6">
                                <label class="form-label">Business Name</label>
                                <input 
                                       type="text" 
                                       name="business" 
                                       id="business"
                                       class="form-control"
                                >
                            </div>

                            
                            <div class="col-md-6">
                                <label class="form-label">Email Address *</label>
                                <input 
                                       type="email" 
                                       name="email" 
                                       id="email"
                                       class="form-control" 
                                       required
                                >
                            </div>

                            
                            <div class="col-md-6">
                                <label class="form-label">Phone Number</label>
                                <input 
                                       type="text" 
                                       name="phone" 
                                       id="phone"
                                       class="form-control"
                              	>
                            </div>

                            
                            <div class="col-12">
                                <label class="form-label">Service Interested In *</label>
                                <select name="service" id="service" class="form-select" required>
                                    <option value="">Select a service</option>
                                    <option>Web Design</option>
                                    <option>Application Development</option>
                                    <option>IT Support</option>
                                    <option>Search Engine Optimization (SEO)</option>
                                    <option>Computer & Mobile Repair</option>
                                    <option>Database Management</option>
                                    <option>Other</option>
                                </select>
                            </div>


                            <div class="col-12">
                                <label class="form-label">Message *</label>
                                <textarea name="message" id="message" rows="5" class="form-control" placeholder="Tell us how we can help..." required></textarea>
                            </div>

                        </div>

                       
                        <div class="mt-4">
                            <button id="submit-form" class="btn w-100" style="background:#013c8b; color:white;">
                                Send Message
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="js/close-flyout.js"></script>
<script type="text/javascript">


document.addEventListener("DOMContentLoaded", function() {

    document.getElementById("contactForm")
        .addEventListener("submit", function(e) {
        e.preventDefault();
        console.log($('#name').val());
       	const formMessage = document.getElementById("formMessage");
        const formData = new FormData();
        
        const name = $('#name').val();
        formData.append('name', name);
        const business = $('#business').val();
        formData.append('business', business);
        const email = $('#email').val();
        formData.append('email', email);
        const phone = $('#phone').val();
        formData.append('phone', phone);
        
        //textbox
        var message = $('#message').val();
        message = message.replace(/"/g, "''");
        
        formData.append('message', message);
        
        const service = $('#service').val();
        formData.append('service', service);
        
        
         $.ajax({
             type: "POST",
             url: "api/contact-page-form",
             data: JSON.stringify({
                name,
                business,
                email,
                phone,
                service,
                message
            }),
             contentType: "application/json",
             success: function (r) {
                document.getElementById("formMessage").innerHTML =
                    '<div class="alert alert-success">Message sent!</div>';
                 document.getElementById("contactForm").reset();
            },
            error: function (r) {
                const res = JSON.parse(r.responseText);
                document.getElementById("formMessage").innerHTML =
                    '<div class="alert alert-danger">' + res.error + '</div>';
            }
         });
        
        
        
    });
	
});
</script>
</body>
</html>