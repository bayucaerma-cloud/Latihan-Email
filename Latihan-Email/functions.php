<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
require 'config.php';

function kirimEmailKonfirmasi($email, $nama) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;

        $mail->setFrom(SMTP_USER, 'Sistem Registrasi');
        $mail->addAddress($email, $nama);

        $mail->isHTML(true);
        $mail->Subject = 'Konfirmasi Pendaftaran Berhasil';
        $mail->Body    = "<h1>Selamat Datang, $nama!</h1>
                          <p>Pendaftaran Anda telah kami terima.</p>";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return "Gagal mengirim email. Error: " . $mail->ErrorInfo;
    }
}
?>