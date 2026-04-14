<?php
require_once __DIR__ . '/phpMailer/PHPMailerAutoload.php';

if (isset($_POST['Review'])) {
    $mail = new PHPMailer();
    try {
        $body = '<table class="table table-bordered"> <tr><td>'.$_POST['Review'].'</td></tr></table>';
        $mail->isSMTP();
        $mail->Host       = 'mailserver02.eplanet.tech';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'olivesupport@safedataxchange.com';
        $mail->Password   = 'fWy3^7(k9G<xC#';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        //Recipients
        $mail->setFrom('info@digitdesign360.com', '');
        $mail->addAddress('info@digitdesign360.com', '');

        //Content
        $mail->isHTML(true);
        $mail->Subject = 'Customer Review from digitdesignstudios.com';
        $mail->Body    = $body;

        $mail->send();
        echo json_encode(["status" => true, "message" => "Message has been sent"]);
    } catch (Exception $e) {
        echo json_encode(["status" => false, "message" => "Unable to send the message"]);
    }
} else {
    echo json_encode(["status" => false, "message" => "Review text required"]);
}
