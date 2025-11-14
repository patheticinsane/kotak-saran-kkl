<?php

include 'config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $penerima = $_POST['penerima'];
    $pesan = $_POST['pesan'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];

    // Simpan data ke database
    $sql = "INSERT INTO kotaksaran (penerima, pesan, nama, email) VALUES ('$penerima', '$pesan', '$nama', '$email')";
    if ($conn->query($sql) === TRUE) {
        // Jika data berhasil disimpan, kirim email
        $mail = new PHPMailer(true);

        try {
            //Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';  // Set the SMTP server to send through
            $mail->SMTPAuth   = true;
            $mail->Username   = 'kotaksarandigital@gmail.com'; // SMTP username
            $mail->Password   = 'fxcm kjua tjbf okvz'; // SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            //Recipients
            $mail->setFrom('kotaksarandigital@gmail.com', 'Kotak Saran');
            $mail->addAddress($penerima);

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Saran Baru dari ' . $nama;
            $mail->Body    = 'Pesan: ' . $pesan . '<br>Nama: ' . $nama . '<br>Email: ' . $email;

            $mail->send();
            echo 'Saran telah dikirim.';
        } catch (Exception $e) {
            echo "Pesan tidak dapat dikirim. Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
