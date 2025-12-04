<?php

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer
{
  private array $config;

  public function __construct()
  {
    $this->config = require __DIR__ . '/../../config/mail.php';
  }

  public function send(string $to, string $subject, string $html): bool
  {
    $mail = new PHPMailer(true);

    try {
      // Server settings
      $mail->SMTPDebug = 0;
      $mail->isSMTP();
      $mail->Host       = $this->config['host'];
      $mail->SMTPAuth   = true;
      $mail->Username   = $this->config['username'];
      $mail->Password   = $this->config['password'];
      $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
      $mail->Port       = $this->config['port'];

      // Recipients
      $mail->setFrom($this->config['from_address'], $this->config['from_name']);
      $mail->addAddress($to);

      // Content
      $mail->isHTML(true);
      $mail->Subject = $subject;
      $mail->Body    = $html;

      $mail->send();
      return true;
    } catch (Exception $e) {
      // Log error saja, JANGAN echo
      error_log("Email failed: " . $mail->ErrorInfo);
      return false;
    }
  }
}
