<?php 

// Function to get the complete current page URL
function getCurrentUrl() {
    // Determine http or https
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
    
    // Get the host name 
    $host = $_SERVER['HTTP_HOST'];
    
    // Get the request URI 
    $uri = $_SERVER['REQUEST_URI'];
    
    // Combine the parts to create the full URL
    $fullUrl = $protocol . $host . $uri;
    
    return $fullUrl;
}
//get the nth position on a character in a string
function nth_strpos($str, $substr, $n, $stri = false) {
    if ($stri) {
        $str = strtolower($str);
        $substr = strtolower($substr);
    }
    $ct = 0;
    $pos = 0;
    while (($pos = strpos($str, $substr, $pos)) !== false) {
        if (++$ct == $n) {
            return $pos;
        }
        $pos++;
    }
    return false;
}
$currentUrl = getCurrentUrl();
$url = htmlspecialchars($currentUrl, ENT_QUOTES, 'UTF-8');
$subtxt = '.com';
$nth = nth_strpos($url, $subtxt, 1, true);
$page = substr($url, $nth);
$page = substr($page, 5);
if ($page == "" || $page == "?i=1") {
    $subTitle = "Perry Maholland Jr";
    $description = "Perry Maholland Jr offers professional IT support, web design, and software development services at Maholland PC. Contact us today for expert solutions.";
}
elseif (($page == "about") || ($page == "about.php")) {
    $subTitle = "About Perry Maholland Jr";
    $description = "Learn more about Perry Maholland Jr and Maholland PC. Discover our commitment to providing top-quality IT support, web design, and software development services. Find out how our expertise can help your business succeed with customized technology solutions.";
}
elseif (($page == "web-design") || ($page == "web-design.php")) {
    $subTitle = "Web Designer Perry Maholland Jr";
    $description = "Explore professional web design services by Perry Maholland Jr at Maholland PC. We create modern, responsive websites tailored to your business needs. Let us help you establish a strong online presence with custom web solutions.";
}
elseif (($page == "software-development") || ($page == "software-development.php")) {
    $subTitle = "Software Developer - Perry Maholland Jr";
    $description = "Discover expert software development services by Perry Maholland Jr at Maholland PC. We build custom, scalable software solutions to enhance your business operations and drive growth. Contact us today for tailored software development services.";
}
elseif (($page == "it-support") || ($page == "it-support.php")) {
    $subTitle = "IT Support - Perry Maholland Jr";
    $description = "Get reliable IT support from Perry Maholland Jr at Maholland PC. We provide comprehensive IT solutions, troubleshooting, and technical assistance to keep your business running smoothly. Contact us for expert IT support tailored to your needs.";
}
elseif (($page == "portfolio") || ($page == "portfolio.php")) {
    $subTitle = "Portfolio for Perry Maholland Jr";
    $description = "The portfolio of Perry Maholland Jr at Maholland PC. Browse our completed projects in web design, software development, and IT support. See how our custom solutions help businesses succeed and grow.";
}
elseif (($page == "contact") || ($page == "contact.php")) {
    $subTitle = "Contact Perry Maholland Jr";
    $description = "Get in touch with Perry Maholland Jr at Maholland PC. Whether you need IT support, web design, or software development services, contact us today to discuss your project or ask questions. We're here to help your business succeed.";
}
elseif (($page == "web-hosting") || ($page == "web-hosting.php")) {
    $subTitle = "Web Hosting by Perry Maholland Jr";
    $description = "Explore professional web design services by Perry Maholland Jr at Maholland PC. We create modern, responsive websites tailored to your business needs. Let us help you establish a strong online presence with custom web solutions.";
}
elseif (($page == "perry-maholland-jr") || ($page == "perry-maholland-jr.php")) {
    $subTitle = "Perry Maholland Jr";
    $description = "Explore Perry Maholland Jr at Maholland PC.";
}
elseif (($page == "perry-maholland") || ($page == "perry-maholland.php")) {
    $subTitle = "Perry Maholland Jr";
    $description = "Explore Perry Maholland Jr at Maholland PC.";
}
else {
    $subTitle = "";
    $description = "";
}
?>
<head>
  
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>MahollandPC | <?php echo $subTitle; ?></title>
    
    <meta name="description" content="<?php echo $description;?>" />

    <meta name="keywords" content="Perry Maholland, Maholland PC, Perry Maholland Jr, IT Support, Web Design, Software Development, Tech Solutions" />

    <!-- Open Graph tags  -->
    <meta property="og:title" content="Maholland PC | <?php echo $subTitle; ?>" />
    <meta property="og:description" content="<?php echo $description;?>" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?php echo $url; ?>" />
    <meta property="og:image" content="https://www.mahollandpc.com/img/newlogo.png" />

    <!-- X Card tags  -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Maholland PC | <?php echo $subTitle; ?>" />
    <meta name="twitter:description" content="<?php echo $description;?>" />
    <meta name="twitter:image" content="https://www.mahollandpc.com/img/newlogo.png" />   
    
    <link rel="apple-touch-icon" sizes="180x180" href="favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="favicon/favicon-16x16.png">
    <link rel="manifest" href="favicon/site.webmanifest">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,700" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
	<link href="style.css" rel="stylesheet">
    
    
</head>