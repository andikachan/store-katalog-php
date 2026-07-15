<?php
/**
 * Sends the order confirmation email.
 *
 * PHPMailer usage (recommended for real SMTP delivery):
 *   1. On your hosting, run: composer require phpmailer/phpmailer
 *      (cPanel > Terminal, or install locally and upload the /vendor folder)
 *   2. Fill in SMTP_* constants below with your hosting's mail server details.
 *
 * If PHPMailer / vendor/autoload.php is not present, this falls back to PHP's
 * built-in mail() function, which works on most cPanel shared hosting out of
 * the box but has weaker deliverability.
 */

define('SMTP_HOST', 'mail.yourdomain.com');
define('SMTP_USER', 'noreply@yourdomain.com');
define('SMTP_PASS', 'CHANGE_ME');
define('SMTP_PORT', 587);
define('SMTP_FROM_NAME', 'MONOCHROME Store');

function send_order_email(string $toEmail, string $toName, array $order): void
{
    $subject = 'Konfirmasi Pesanan #' . $order['order_code'];
    $body = build_order_email_body($order);

    $vendorAutoload = ROOT_PATH . '/vendor/autoload.php';

    if (file_exists($vendorAutoload)) {
        require_once $vendorAutoload;
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USER;
        $mail->Password = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = SMTP_PORT;
        $mail->setFrom(SMTP_USER, SMTP_FROM_NAME);
        $mail->addAddress($toEmail, $toName);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;
        $mail->AltBody = strip_tags($body);
        $mail->send();
        return;
    }

    // Fallback: native mail()
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    $headers .= 'From: ' . SMTP_FROM_NAME . ' <' . SMTP_USER . ">\r\n";
    mail($toEmail, $subject, $body, $headers);
}

function build_order_email_body(array $order): string
{
    $rows = '';
    foreach ($order['items'] as $item) {
        $rows .= '<tr>'
            . '<td style="padding:8px;border-bottom:1px solid #eee;">' . e($item['product_name']) . '</td>'
            . '<td style="padding:8px;border-bottom:1px solid #eee;">' . e($item['size'] ?? '-') . ' / ' . e($item['color'] ?? '-') . '</td>'
            . '<td style="padding:8px;border-bottom:1px solid #eee;">' . (int)$item['quantity'] . '</td>'
            . '<td style="padding:8px;border-bottom:1px solid #eee;">' . rupiah($item['price']) . '</td>'
            . '</tr>';
    }

    return '
    <div style="font-family:Arial,sans-serif;max-width:600px;margin:0 auto;">
      <h2 style="color:#0a0a0a;">Terima kasih atas pesanan Anda!</h2>
      <p>Nomor pesanan: <strong>' . e($order['order_code']) . '</strong></p>
      <table style="width:100%;border-collapse:collapse;margin-top:16px;">
        <thead><tr style="text-align:left;">
          <th style="padding:8px;border-bottom:2px solid #0a0a0a;">Produk</th>
          <th style="padding:8px;border-bottom:2px solid #0a0a0a;">Varian</th>
          <th style="padding:8px;border-bottom:2px solid #0a0a0a;">Qty</th>
          <th style="padding:8px;border-bottom:2px solid #0a0a0a;">Harga</th>
        </tr></thead>
        <tbody>' . $rows . '</tbody>
      </table>
      <p style="margin-top:16px;font-size:18px;"><strong>Total: ' . rupiah($order['total']) . '</strong></p>
      <p style="margin-top:24px;color:#666;font-size:13px;">Tim kami akan menghubungi Anda melalui WhatsApp untuk konfirmasi pengiriman.</p>
    </div>';
}
