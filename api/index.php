<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);    
 
require_once("DB.php");
require_once("Login.php");
require_once("Mail.php");

//database detailed redacted
$db = new DB("xxxxx", "xxxxx", "xxxxx", "xxxxx");

	if ($_SERVER['REQUEST_METHOD'] == "GET") {
       
		if ($_GET['url'] == "auth") {
			
		} 

	}
	elseif ($_SERVER['REQUEST_METHOD'] == "POST") {
        if ($_GET['url'] == "auth") {
            
            
        }
		elseif ($_GET['url'] == "contact-page-form") {
            header('Content-Type: application/json'); 
            $postBody = file_get_contents("php://input");
            $postBody = json_decode($postBody);
            $name = $postBody->name ?? null;
            $business = $postBody->business ?? null;
            $email = $postBody->email ?? null;
            $phone = $postBody->phone ?? null;
            $service = $postBody->service ?? null;
            $message = $postBody->message ?? null;

            if (!$name) {
                http_response_code(400);
                echo json_encode(['error' => 'Name is required']);
                exit;
            }
            if (!$email) {
                http_response_code(400);
                echo json_encode(['error' => 'Email is required']);
                exit;
            }
            if (!$service) {
                http_response_code(400);
                echo json_encode(['error' => 'Choose a service type']);
                exit;
            }
            if (!$message) {
                http_response_code(400);
                echo json_encode(['error' => 'Enter a message']);
                exit;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid email']);
                exit;
            }
            
            

            $db->query('INSERT INTO submissions (name, business, email, phone, service, message) VALUES (:name, :business, :email, :phone, :service, :message)', array(':name'=>$name, ':business'=>$business, ':email'=>$email, ':phone'=>$phone, ':service'=>$service, ':message'=>$message));
            $message = nl2br(htmlspecialchars($message));
			$subject = "New Form Submission";
            $emailBody = "Name: ".$name."<br>
            			  Business: ".$business."<br>
                          Email: ".$email."<br>
                          Phone: ".$phone."<br>
                          Service: ".$service."<br><br>
                          Message: ".$message."<br>
                          ";
            Mail::sendEmail("info@mahollandpc.com", $subject, $emailBody);
            
            $subject = "Email Received";
            $emailBody = "We have received your form submission and we will get back to you shortly.<br><br>
            			  Thank you,<br>
                          Maholland PC";
            Mail::sendEmail($email, $subject, $emailBody);
            echo json_encode(['success' => true, 'message' => 'Form submitted successfully']);
            exit;
        }
        elseif ($_GET['url'] == "it-support-form") {
            header('Content-Type: application/json'); 
            $postBody = file_get_contents("php://input");
            $postBody = json_decode($postBody);
            $name = $postBody->name ?? null;
            $business = $postBody->business ?? null;
            $email = $postBody->email ?? null;      
            $phone = $postBody->phone ?? null;
            $topic = $postBody->topic ?? null;
            $message = $postBody->message ?? null;
            if (!$name) {
                http_response_code(400);
                echo json_encode(['error' => 'Name is required']);
                exit;
            }
            if (!$email) {
                http_response_code(400);
                echo json_encode(['error' => 'Email is required']);
                exit;
            }
            
            if (!$topic) {
                http_response_code(400);
                echo json_encode(['error' => 'Topic is required']);
                exit;
            }
            if (!$message) {
                http_response_code(400);
                echo json_encode(['error' => 'Enter a message']);
                exit;
            }
            if (strlen($phone) < 12) {
                http_response_code(400);
                echo json_encode(['error' => 'Please enter a 10 digit phone number']);
                exit;
            }
            
            
            $db->query('INSERT INTO it_support_form (name, business, email, phone, topic, message) VALUES (:name, :business, :email, :phone, :topic, :message)', array(':name'=>$name, ':business'=>$business, ':email'=>$email, ':phone'=>$phone, ':topic'=>$topic, ':message'=>$message));
            echo json_encode(['success' => true, 'message' => 'Form submitted successfully']);
            exit;
        }
        elseif ($_GET['url'] == "web-design-form") {
            header('Content-Type: application/json'); 
            $postBody = file_get_contents("php://input");
            $postBody = json_decode($postBody);
            $name = $postBody->name ?? null;
            $business = $postBody->business ?? null;
            $email = $postBody->email ?? null;      
            $phone = $postBody->phone ?? null;
            $domain = $postBody->domain ?? null;
            $primary_color = $postBody->primary_color ?? null;
            $secondary_color = $postBody->secondary_color ?? null;
            $message = $postBody->message ?? null;
            if (!$name) {
                http_response_code(400);
                echo json_encode(['error' => 'Name is required']);
                exit;
            }
            if (!$email) {
                http_response_code(400);
                echo json_encode(['error' => 'Email is required']);
                exit;
            }
            
            if (!$message) {
                http_response_code(400);
                echo json_encode(['error' => 'Enter a message']);
                exit;
            }
            
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid email']);
                exit;
            }
            
            $db->query('INSERT INTO web_design_form (name, business, email, domain, phone, primary_color, secondary_color, message) VALUES (:name, :business, :email, :domain, :phone, :primary_color, :secondary_color, :message)', array(':name'=>$name, ':business'=>$business, ':email'=>$email, ':domain'=>$domain, ':phone'=>$phone, ':primary_color'=>$primary_color, ':secondary_color'=>$secondary_color, ':message'=>$message));
            $message = nl2br(htmlspecialchars($message));
			$subject = "Web Design Form Submission";
            $emailBody = "Name: ".$name."<br>
            			  Business: ".$business."<br>
                          Email: ".$email."<br>
                          Phone: ".$phone."<br>
                          Domain: ".$domain."<br>
                          Primary Color: ".$primary_color."<br>
                          Secondary Color: ".$secondary_color."<br><br>
                          Project Details:<br> ".$message."<br>
                          ";
            Mail::sendEmail("info@mahollandpc.com", $subject, $emailBody);
            $subject = "Email Received";
            $emailBody = "We have received your request for web design work and we will get back to you shortly.<br><br>
            			  Thank you,<br>
                          Maholland PC";
            Mail::sendEmail($email, $subject, $emailBody);
            echo json_encode(['success' => true, 'message' => 'Form submitted successfully']);
            exit;
        }
        
        
        
	}  
	elseif ($_SERVER['REQUEST_METHOD'] == "DELETE") {
        if ($_GET['url'] == "auth") {
            
            
        }
        
    } 
    else {
            http_response_code(405);
    }

?>