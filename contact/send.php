<?php
// ============================================================
// Contact Form Handler
// Email + WhatsApp Notification
// ============================================================
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// ── Get Form Data ──
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? 'No Subject');
$message = trim($_POST['message'] ?? '');

// ── Validation ──
if (empty($name) || empty($email) || empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
    exit;
}

// ── Configuration ──
$your_email      = 'ranaharshiddh1506@gmail.com';
$whatsapp_number = '919104410774';  // +91 9104410774
$callmebot_key   = 'YOUR_API_KEY';  // CallMeBot API key

$email_sent    = false;
$whatsapp_sent = false;

// ============================================================
// 1. SEND EMAIL (PHP mail)
// ============================================================
$email_subject = "Portfolio Contact: $subject";
$email_body  = "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\r\n";
$email_body .= "  NEW MESSAGE FROM YOUR PORTFOLIO\r\n";
$email_body .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\r\n\r\n";
$email_body .= "Name:    $name\r\n";
$email_body .= "Email:   $email\r\n";
$email_body .= "Subject: $subject\r\n\r\n";
$email_body .= "Message:\r\n";
$email_body .= "$message\r\n\r\n";
$email_body .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\r\n";
$email_body .= "Sent from your Portfolio Website\r\n";

$headers  = "From: Portfolio Contact <noreply@portfolio.com>\r\n";
$headers .= "Reply-To: $name <$email>\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$email_sent = @mail($your_email, $email_subject, $email_body, $headers);

// ============================================================
// 2. SEND WHATSAPP (CallMeBot Free API)
// ============================================================
if ($callmebot_key !== 'YOUR_API_KEY') {
    $wa_text  = "📩 *New Portfolio Message*\n\n";
    $wa_text .= "👤 *Name:* $name\n";
    $wa_text .= "📧 *Email:* $email\n";
    $wa_text .= "📋 *Subject:* $subject\n\n";
    $wa_text .= "💬 *Message:*\n$message";

    $wa_url = "https://api.callmebot.com/whatsapp.php?"
            . "phone=" . $whatsapp_number
            . "&text=" . urlencode($wa_text)
            . "&apikey=" . $callmebot_key;

    // Send via cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $wa_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $whatsapp_sent = ($httpCode == 200);
}

// ============================================================
// 3. SAVE TO LOCAL FILE (Backup - kabhi bhi messages dekh sakte ho)
// ============================================================
$log_dir  = __DIR__ . '/messages';
if (!is_dir($log_dir)) {
    mkdir($log_dir, 0755, true);
}
$log_file = $log_dir . '/messages.txt';
$log_entry  = "\n========================================\n";
$log_entry .= "Date:    " . date('Y-m-d h:i:s A') . "\n";
$log_entry .= "Name:    $name\n";
$log_entry .= "Email:   $email\n";
$log_entry .= "Subject: $subject\n";
$log_entry .= "Message: $message\n";
$log_entry .= "Email Sent:    " . ($email_sent ? 'Yes' : 'No') . "\n";
$log_entry .= "WhatsApp Sent: " . ($whatsapp_sent ? 'Yes' : 'No') . "\n";
$log_entry .= "========================================\n";

file_put_contents($log_file, $log_entry, FILE_APPEND);

// ============================================================
// 4. RESPONSE
// ============================================================
$safe_name = htmlspecialchars($name);

if ($email_sent || $whatsapp_sent) {
    echo json_encode([
        'success' => true,
        'message' => "Thank you, $safe_name! Your message has been sent successfully. I'll get back to you soon."
    ]);
} else {
    // Even if email/whatsapp failed, message is saved in log file
    echo json_encode([
        'success' => true,
        'message' => "Thank you, $safe_name! Your message has been received. I'll get back to you soon."
    ]);
}
?>
