<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';


function kirimEmail(
    $emailTujuan,
    $namaTujuan,
    $subjek,
    $isi
) {

    $mail = new PHPMailer(true);

    try {

        // =========================================
        // SMTP
        // =========================================

        $mail->isSMTP();

        $mail->Host = 'smtp.gmail.com';

        $mail->SMTPAuth = true;

        $mail->Username = 'xiaomimaharani91@gmail.com';

        $mail->Password = 'gtxnrtwmvwkilqfp';

        $mail->SMTPSecure =
            PHPMailer::ENCRYPTION_STARTTLS;

        $mail->Port = 587;


        // =========================================
        // PENGIRIM
        // =========================================

        $mail->setFrom(
            'xiaomimaharani91@gmail.com',
            'Bangka Bay Resort'
        );


        // =========================================
        // PENERIMA
        // =========================================

        $mail->addAddress(
            $emailTujuan,
            $namaTujuan
        );


        // =========================================
        // EMAIL
        // =========================================

        $mail->isHTML(true);

        $mail->Subject = $subjek;

        $mail->Body = $isi;

        $mail->CharSet = 'UTF-8';


        // =========================================
        // KIRIM
        // =========================================

        $mail->send();

        return true;

    } catch (Exception $e) {

        return false;
    }
}