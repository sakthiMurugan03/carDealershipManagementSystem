<?php
// Simple Email Sender for Rolls-Royce Quotes
// No complicated setup - just works!

// Error handling
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors in output
ini_set('log_errors', 1);

header('Content-Type: application/json');

try {
    // Get data from POST request
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $model = $_POST['model'] ?? '';
    $color = $_POST['color'] ?? '';
    $basePrice = $_POST['basePrice'] ?? 0;
    $totalPrice = $_POST['totalPrice'] ?? 0;
    $options = $_POST['options'] ?? '';

    // Validate
    if (empty($name) || empty($email) || empty($model)) {
        echo json_encode(['success' => false, 'error' => 'Missing required fields', 'debug' => $_POST]);
        exit;
    }

// Generate Quote ID
$quoteId = 'RR' . date('Y') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

// Build email message
$message = "Dear $name,\n\n";
$message .= "Thank you for your interest in Rolls-Royce Motor Cars.\n\n";
$message .= "QUOTE DETAILS:\n";
$message .= "================\n";
$message .= "Quote ID: $quoteId\n";
$message .= "Model: " . strtoupper($model) . "\n";
$message .= "Base Price: £" . number_format($basePrice) . "\n";
$message .= "Color: $color\n";
if (!empty($options)) {
    $message .= "\nSelected Options:\n$options\n";
}
$message .= "\nTOTAL PRICE: £" . number_format($totalPrice) . "\n\n";
$message .= "Our specialist will contact you within 24 hours.\n";
$message .= "This quote is valid for 30 days.\n\n";
$message .= "Best regards,\n";
$message .= "Rolls-Royce Motor Cars Team";

// Email headers
$headers = "From: quotes@rolls-roycemotorcars.com\r\n";
$headers .= "Reply-To: quotes@rolls-roycemotorcars.com\r\n";

// Send email
$emailSent = mail($email, "Your Rolls-Royce Quote - $quoteId", $message, $headers);

    // Save to database (using your existing database)
    $dbSaved = false;
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=rollsroyce_db", "root", "root");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $stmt = $pdo->prepare("INSERT INTO quotes (quote_id, customer_name, customer_email, customer_phone, model, configuration, total_price, status, created_at, expires_at) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY))");
        
        $config = json_encode([
            'model' => $model,
            'color' => $color,
            'basePrice' => $basePrice,
            'totalPrice' => $totalPrice,
            'options' => $options
        ]);
        
        $stmt->execute([$quoteId, $name, $email, $phone, $model, $config, $totalPrice]);
        $dbSaved = true;
        
    } catch (Exception $e) {
        // Database save failed, but email might have sent
        error_log("Database error: " . $e->getMessage());
    }

    // Return response
    echo json_encode([
        'success' => true, // Always return success if we got this far
        'quoteId' => $quoteId,
        'emailSent' => $emailSent,
        'dbSaved' => $dbSaved,
        'message' => 'Quote submitted successfully!'
    ]);

} catch (Exception $e) {
    // Catch any unexpected errors
    echo json_encode([
        'success' => false,
        'error' => 'Server error: ' . $e->getMessage()
    ]);
}
?>
