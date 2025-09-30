<?php
session_start();

// Database configuration
$host = 'localhost';
$dbname = 'rollsroyce_db';
$username = 'root';
$password = 'root';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    switch ($_POST['action']) {
        case 'save_config':
            $config_id = 'RR_CONFIG_' . time() . '_' . bin2hex(random_bytes(4));
            $config_data = json_decode($_POST['config'], true);
            
            $stmt = $pdo->prepare("INSERT INTO configurations (id, model, base_price, color, options, total_price, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
            $stmt->execute([
                $config_id,
                $config_data['model'],
                $config_data['basePrice'],
                $config_data['color'],
                json_encode($config_data['options']),
                $config_data['totalPrice']
            ]);
            
            echo json_encode(['success' => true, 'configId' => $config_id]);
            exit;
            
        case 'load_config':
            $config_id = $_POST['config_id'];
            $stmt = $pdo->prepare("SELECT * FROM configurations WHERE id = ?");
            $stmt->execute([$config_id]);
            $config = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($config) {
                echo json_encode(['success' => true, 'config' => $config]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Configuration not found']);
            }
            exit;
            
        case 'request_quote':
            $quote_id = 'RR' . date('Y') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            $config_data = json_decode($_POST['config'], true);
            $customer_data = json_decode($_POST['customer'], true);
            
            // Save quote to database
            $stmt = $pdo->prepare("INSERT INTO quotes (quote_id, customer_name, customer_email, customer_phone, model, configuration, total_price, status, created_at, expires_at) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY))");
            $stmt->execute([
                $quote_id,
                $customer_data['name'],
                $customer_data['email'],
                $customer_data['phone'],
                $config_data['model'],
                json_encode($config_data),
                $config_data['totalPrice']
            ]);
            
            // Send email
            $to = $customer_data['email'];
            $subject = "Your Rolls-Royce Quote Request - " . $quote_id;
            
            // Build options list for email
            $options_list = "";
            foreach ($config_data['options'] as $option => $price) {
                if ($price > 0) {
                    $option_name = ucfirst(str_replace('_', ' ', $option));
                    $options_list .= "- {$option_name}: £" . number_format($price) . "\n";
                }
            }
            
            $message = "Dear " . $customer_data['name'] . ",\n\n";
            $message .= "Thank you for your interest in Rolls-Royce Motor Cars.\n\n";
            $message .= "QUOTE DETAILS:\n";
            $message .= "Quote ID: " . $quote_id . "\n";
            $message .= "Model: " . strtoupper(str_replace('-', ' ', $config_data['model'])) . "\n";
            $message .= "Base Price: £" . number_format($config_data['basePrice']) . "\n";
            $message .= "Color: " . ucfirst($config_data['color']) . "\n\n";
            $message .= "SELECTED OPTIONS:\n";
            $message .= $options_list ?: "No additional options selected\n";
            $message .= "\nTOTAL ESTIMATED PRICE: £" . number_format($config_data['totalPrice']) . "\n\n";
            $message .= "Our luxury automotive specialist will contact you within 24 hours to discuss your bespoke configuration.\n\n";
            $message .= "This quote is valid for 30 days from the date of issue.\n\n";
            $message .= "Best regards,\n";
            $message .= "Rolls-Royce Motor Cars Team\n";
            $message .= "www.rolls-roycemotorcars.com";
            
            $headers = "From: quotes@rolls-roycemotorcars.com\r\n";
            $headers .= "Reply-To: quotes@rolls-roycemotorcars.com\r\n";
            $headers .= "X-Mailer: PHP/" . phpversion();
            
            $email_sent = mail($to, $subject, $message, $headers);
            
            // Also send internal notification
            $internal_message = "New Quote Request:\n\n";
            $internal_message .= "Quote ID: " . $quote_id . "\n";
            $internal_message .= "Customer: " . $customer_data['name'] . "\n";
            $internal_message .= "Email: " . $customer_data['email'] . "\n";
            $internal_message .= "Phone: " . $customer_data['phone'] . "\n";
            $internal_message .= "Model: " . strtoupper(str_replace('-', ' ', $config_data['model'])) . "\n";
            $internal_message .= "Total Price: £" . number_format($config_data['totalPrice']) . "\n";
            
            mail('sales@rolls-roycemotorcars.com', 'New Quote Request - ' . $quote_id, $internal_message, $headers);
            
            echo json_encode([
                'success' => true, 
                'quoteId' => $quote_id, 
                'emailSent' => $email_sent
            ]);
            exit;
    }
}
?>
