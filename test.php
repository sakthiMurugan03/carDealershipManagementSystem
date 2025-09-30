<?php
// QUICK EMAIL TEST - Open this in browser to test email
$testEmail = "71762305054@cit.edu.in"; // Your email

$subject = "Test from Rolls-Royce System";
$message = "This is a test email.\n\nIf you received this, your email is working!";
$headers = "From: test@rolls-royce.com";

echo "<h2>Testing Email...</h2>";
echo "Sending to: <strong>$testEmail</strong><br><br>";

if (mail($testEmail, $subject, $message, $headers)) {
    echo "✅ <span style='color:green;'>Email sent successfully!</span><br>";
    echo "Check your inbox at: $testEmail";
} else {
    echo "❌ <span style='color:red;'>Failed to send email</span><br>";
    echo "Check: C:\\xampp\\sendmail\\error.log for details";
}

echo "<br><br><strong>PHP Mail Settings:</strong><br>";
echo "SMTP: " . ini_get('SMTP') . "<br>";
echo "Port: " . ini_get('smtp_port') . "<br>";
?>
