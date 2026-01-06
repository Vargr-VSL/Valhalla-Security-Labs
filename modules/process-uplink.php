<?php
/**
 * Valhalla Security Labs - Secure Uplink Processor
 * Destination: info@valhallasecuritylabs.com
 */

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Sanitize Inputs (Defending against XSS/Injection)
    $name    = filter_var(strip_tags(trim($_POST['target_name'])), FILTER_SANITIZE_SPECIAL_CHARS);
    $email   = filter_var(trim($_POST['return_signal']), FILTER_VALIDATE_EMAIL);
    $message = filter_var(strip_tags(trim($_POST['transmission_data'])), FILTER_SANITIZE_SPECIAL_CHARS);

    // 2. Validation
    if (!$email) {
        echo json_encode(['status' => 'error', 'message' => '!! INVALID_EMAIL_FORMAT']);
        exit;
    }
    if (empty($name) || empty($message)) {
        echo json_encode(['status' => 'error', 'message' => '!! EMPTY_PAYLOAD_DETECTED']);
        exit;
    }

    // 3. Mail Construction
    $to = "info@valhallasecuritylabs.com";
    $subject = "VALHALLA UPLINK: Message from $name";
    
    $headers = "From: webmaster@valhallasecuritylabs.com\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "X-Priority: 1 (Highest)\r\n"; // Mark as urgent for the Vargr workflow

    $body = "=== VALHALLA SECURITY LABS INBOUND TRANSMISSION ===\n\n";
    $body .= "SENDER: $name\n";
    $body .= "SOURCE_IP: " . $_SERVER['REMOTE_ADDR'] . "\n"; // Trace the sender IP
    $body .= "UPLINK_EMAIL: $email\n\n";
    $body .= "MESSAGE_BODY:\n$message\n\n";
    $body .= "=== END OF TRANSMISSION ===";

    // 4. Send Execution
    if (mail($to, $subject, $body, $headers)) {
        echo json_encode(['status' => 'success', 'message' => '>> UPLINK_STABLISHED. TRANSMISSION RECEIVED.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => '!! SYSTEM_FAILURE: UPLINK_DROPPED']);
    }
}
?>