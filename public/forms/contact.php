<?php
  /**
   * Contact form handler for Point of Visual.
   * Sends the enquiry to the studio inbox using the server's mail transport.
   */

  header('Content-Type: text/plain; charset=utf-8');

  if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Please submit the form from the website.';
    exit;
  }

  $receiving_email_address = 'mdruhulamindesign@gmail.com';

  $clean = function ($value) {
    return trim(strip_tags((string) $value));
  };

  $name    = $clean($_POST['name'] ?? '');
  $email   = $clean($_POST['email'] ?? '');
  $phone   = $clean($_POST['phone'] ?? '');
  $service = $clean($_POST['service'] ?? 'Not specified');
  $message = trim((string) ($_POST['message'] ?? ''));

  if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo 'Please fill in your name, a valid email address and a short message.';
    exit;
  }

  // Reject header-injection attempts in the reply-to address.
  if (preg_match('/[\r\n]/', $email)) {
    http_response_code(400);
    echo 'Please enter a valid email address.';
    exit;
  }

  $subject = 'New enquiry from ' . $name . ' — ' . $service;

  $body  = "Name: " . $name . "\n";
  $body .= "Email: " . $email . "\n";
  $body .= "Phone / WhatsApp: " . ($phone !== '' ? $phone : 'Not provided') . "\n";
  $body .= "Service: " . $service . "\n\n";
  $body .= "Message:\n" . $message . "\n";

  $headers  = "From: Point of Visual <no-reply@" . ($_SERVER['SERVER_NAME'] ?? 'localhost') . ">\r\n";
  $headers .= "Reply-To: " . $name . " <" . $email . ">\r\n";
  $headers .= "Content-Type: text/plain; charset=utf-8\r\n";
  $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";

  $sent = @mail($receiving_email_address, $subject, $body, $headers);

  if (!$sent) {
    http_response_code(500);
    echo 'We could not send your message right now. Please email mdruhulamindesign@gmail.com or message us on WhatsApp at +880 1792-238614.';
    exit;
  }

  echo 'OK';
?>
