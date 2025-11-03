<?php
require_once('php-mailer/PHPMailerAutoload.php');
$mail = new PHPMailer();

$firstname = $_POST["widget-contact-form-first-name"];
$lastname = $_POST["widget-contact-form-last-name"];
$name = $firstname . " " . $lastname;
$email = $_POST["widget-contact-form-email"];
$phone = isset($_POST["widget-contact-form-phone"]) ? $_POST["widget-contact-form-phone"] : null;
$company = isset($_POST["widget-contact-form-company"]) ? $_POST["widget-contact-form-company"] : null;
$address = isset($_POST["widget-contact-form-address"]) ? $_POST["widget-contact-form-address"] : null;
$city = isset($_POST["widget-contact-form-city"]) ? $_POST["widget-contact-form-city"] : null;
$postal = isset($_POST["widget-contact-form-postal"]) ? $_POST["widget-contact-form-postal"] : null;
$subject = isset($_POST["widget-contact-form-subject"]) ? $_POST["widget-contact-form-subject"] : 'Products Order';
$message = "";
$i = 1;
$x = 0;
foreach ($_SESSION['cart'] as $item_cart) {
    $x = $x + ($item_cart[1] * $itemCart[0]['short_des_eng']);
    $itemCart = $itemModel->fetchItemById($item_cart[0]);
    $Image = $itemModel->fetchMainImage($itemCart[0]['images_id']);
    $message = $message . $i++ . '- Product Name: ' . $itemCart[0]['name_eng'] . '/' . $itemCart[0]['name_ar'] . ' - Qty : ' . $item_cart[1] . ' Subtotal Price : ' . $item_cart[1] * $itemCart[0]['short_des_eng']. '<br>';
}
$message = $message . '<br>Total Price :'.$x.' JOD';
$antispam = $_POST['widget-contact-form-antispam'];
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($antispam) && $antispam == '') {

    if ($email != '' && $message != '') {

        //If you don't receive the email, enable and configure these parameters below: 
        //$mail->isSMTP();                                      // Set mailer to use SMTP
        //$mail->Host = 'mail.yourserver.com';                  // Specify main and backup SMTP servers, example: smtp1.example.com;smtp2.example.com
        //$mail->SMTPAuth = true;                               // Enable SMTP authentication
        //$mail->Username = 'SMTP username';                    // SMTP username
        //$mail->Password = 'SMTP password';                    // SMTP password
        //$mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
        //$mail->Port = 587;                                    // TCP port to connect to 

        $mail->IsHTML(true);                                    // Set email format to HTML
        $mail->CharSet = 'UTF-8';

        $mail->From = $email;
        $mail->FromName = $name;
        $mail->AddAddress($to);
        $mail->AddReplyTo($email, $name);
        $mail->Subject = $subject;

        $name = isset($name) ? "Name: $name<br><br>" : '';
        $email = isset($email) ? "Email: $email<br><br>" : '';
        $phone = isset($phone) ? "Phone: $phone<br><br>" : '';
        $company = isset($company) ? "Company: $company<br><br>" : '';
        $address = isset($address) ? "Address: $address<br>" : '';
        $postal = isset($postal) ? "$postal " : '';
        $city = isset($city) ? "$city<br><br>" : '';
        $message = isset($message) ? "Order Items:<br> $message<br><br>" : '';

        $mail->Body = $name . $email . $phone . $company . $address . $postal . $city . $message . '<br><br><br>This email was sent from: '.$rows[0]['website_title_eng'].' Website / ' . $_SERVER['HTTP_REFERER'];


        if (!$mail->send()) {
            $msg .= '<div class="alert alert-danger"><strong>Error!</strong> There was an error sending your Order.<span class="font-size-xs mt-sm display-block">' . $mail->ErrorInfo . '</span></div>';
        } else {
            unset($_SESSION['cart']);
            $err = 0;
            $msg .= '<div class="alert alert-success"><strong>Success!</strong> Your order has been sent to us. we will contact you as soon as possible.</div>';
        }
      
    } 
}
?>
