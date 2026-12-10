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


<section class="hero">
    <div class="container text-center">
        <h1>Reliable IT Support for Growing Businesses</h1>
        <p>From network security to cloud infrastructure — we keep your business running, secure, and scalable.</p>
        <a href="#form" class="btn btn-light btn-lg mt-3">Request IT Support</a>
    </div>
</section>


<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Our IT Services</h2>
            <p>Comprehensive solutions to support, secure, and scale your business</p>
        </div>

        <div class="row g-4">

            
            <?php 
            $services = [
                ["Network Infrastructure","Design and deployment of secure, scalable network systems to support your operations."],
                ["Network Monitoring","24/7 monitoring to detect issues early and ensure maximum uptime."],
                ["Disaster Planning","Strategic planning to protect your business from unexpected disruptions."],
                ["Disaster Recovery","Rapid recovery solutions to restore systems and data after outages or cyber incidents."],
                ["Network Security","Advanced protection against threats, including firewalls, intrusion detection, and prevention."],
                ["Email Services","Secure, reliable email setup and management for your organization."],
                ["Telecommunications","VoIP and communication systems to keep your team connected efficiently."],
                ["IT Forensics & Pen Testing","Identify vulnerabilities and investigate incidents with advanced testing and analysis."],
                ["Project Management","Structured IT project planning and execution to ensure successful delivery."],
                ["Web & Database","Management of websites, servers, and databases to ensure performance and security."],
                ["Private Cloud Services","Custom cloud environments with enhanced control, security, and scalability."],
                ["PCI Compliance","Ensure your systems meet PCI standards for secure payment processing."]
            ];

            foreach($services as $service) {
                echo '
                <div class="col-md-4" data-aos="fade-up">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5>'.$service[0].'</h5>
                            <p>'.$service[1].'</p>
                        </div>
                    </div>
                </div>';
            }
            ?>

        </div>
    </div>
</section>


<section class="section bg-light">
    <div class="container text-center">
        <h2>Why Businesses Choose Us</h2>
        <div class="row mt-4">
            <div class="col-md-4">
                <h5>⚡ Fast Response</h5>
                <p>Quick support when you need it most.</p>
            </div>
            <div class="col-md-4">
                <h5>🔒 Security Focused</h5>
                <p>Protecting your systems and data is our priority.</p>
            </div>
            <div class="col-md-4">
                <h5>📈 Scalable Solutions</h5>
                <p>IT systems that grow with your business.</p>
            </div>
        </div>
    </div>
</section>


<section class="section text-center">
    <div class="container">
        <h2>Need IT Help Right Now?</h2>
        <p>Submit a request and our team will get back to you quickly.</p>
        <a href="#form" class="btn btn-primary btn-lg">Get Support</a>
    </div>
</section>


<section id="form" class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card shadow-sm border-0 p-4">

                    <h3 class="mb-3">Request IT Support</h3>
                    <p class="text-muted">We typically respond within 1 business day.</p>

                    <form id="itSupportForm">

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
                                <label class="form-label">Help Topic *</label>
                                <select id="topic" class="form-select" required>
                                    <option value="">Select an issue</option>
                                    <option>Network Issues</option>
                                    <option>Email Problems</option>
                                    <option>Security Concern</option>
                                    <option>Website Down</option>
                                    <option>Cloud Services</option>
                                    <option>Slow Systems</option>
                                    <option>Data Recovery</option>
                                    <option>Other</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Describe the Problem *</label>
                                <textarea id="message" rows="5" class="form-control" required></textarea>
                            </div>

                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn w-100" style="background:#013c8b; color:white;">
                                Submit Support Request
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

document.getElementById("itSupportForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const formMessage = document.getElementById("formMessage");

    const data = {
        name: document.getElementById("name").value,
        business: document.getElementById("business").value,
        email: document.getElementById("email").value,
        phone: document.getElementById("phone").value,
        topic: document.getElementById("topic").value,
        message: document.getElementById("message").value
    };

    fetch("api/it-support-form", {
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
            document.getElementById("itSupportForm").reset();
        } else {
            formMessage.innerHTML = res.error;
        }
    })
    .catch(() => {
        formMessage.innerHTML = res.error;
    });
});
</script>
<script>
document.getElementById("phone").addEventListener("input", function(e) {
    let value = e.target.value.replace(/\D/g, ""); 

    if (value.length > 3 && value.length <= 6) {
        value = value.slice(0,3) + "-" + value.slice(3);
    } else if (value.length > 6) {
        value = value.slice(0,3) + "-" + value.slice(3,6) + "-" + value.slice(6,10);
    }

    e.target.value = value;
});
</script>
</body>
</html>