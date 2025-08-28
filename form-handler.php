<?php
$name=$_POST['name'];
$visitor_email=$_POST['email'];
$subject=$_POST['subject'];
$message=$_POST['message'];

$email_from ="NewWebsite@mywebsite.com";
$email_subject="New Form Submission";
$email_body="Username: $name.\n"."Username: $visitor_email.\n"."Username: $subject.\n"."Username: $message.\n";
$to="ahmedsalamafcis@gmail.com";
$headers="From: $email_from \r\n";

$headers.= "Reply-To: $visitor_email \r\n";

mail($to,$subject,$message,$email_body,$headers);

header("LocationL contact.html");
?>