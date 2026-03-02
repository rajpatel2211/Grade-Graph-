<?php
session_start();
include("php/config.php");

//import php mailer classes 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//load composer's autoloader
require 'vendor/autoload.php';

if(isset($_POST["submit"])){

    $user_email=$_POST['email']; // Renamed variable to avoid conflict with PHPMailer object
    

    // Check if the email already exists in the database
$email_check_query = "SELECT * FROM admin WHERE email='$email' LIMIT 1";
$result = mysqli_query($con, $email_check_query);
$admin = mysqli_fetch_assoc($result);

    if ($admin) { // If email exists
        //instantiation and passing true enables exceptions
        $mail = new PHPMailer(true); // Changed variable name to avoid conflict

        try{
            //enable verbose debug output;
            $mail->SMTPDebug = 2; //smtp::debug_server;

            //send using SMTP
            $mail->isSMTP();

            //set the SMTP server to send through
            $mail->Host = 'smtp.gmail.com';

            //enable SMTP authentication
            $mail->SMTPAuth = true;

            //SMTP username
            $mail->Username = '21se02ce026@ppsu.ac.in';

            //SMTP password
            $mail->Password = 'harsh8844'; // Provide your Gmail app password here

            //enable TLS encryption;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

            //TCP port to connect to, use 465 for 'phpmailer::encryption_ststtls' above
            $mail->Port = 587;

            //recipients
            $mail->setFrom('21se02ce026@ppsu.ac.in', 'Gradegraph.com');

            //add a recipient
            $mail->addAddress($email); // Use $user_email here

            //set email format to HTML
            $mail->isHTML(true);
            $verification_code = substr(number_format(time() * rand(), 0, '', ''), 0, 6);
            $_SESSION['verification_code'] = $verification_code; // Store verification code in session for comparison later
            $mail->Subject = 'Email verification';
            $mail->Body = '<p> Your verification code is: <b style="font-size:30px;">' . $verification_code .'</b></p>';
            

            $mail->send();
            echo '<script>alert("Code successfully sent to your email, please check your email..")</script>';

            // Redirect to verification page
            header("Location: verification.php?email=" .$email);
            exit();
        } catch(Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    } else { // If email doesn't exist
        echo '<script>alert("Please enter a valid registered email address..");</script>';
    }

}

// Check if the verification code is submitted
if(isset($_POST['verify'])){
    $email = $_POST['email'];
    $otp = $_POST['otp'];

    // Check if the OTP matches the stored verification code
    if($_SESSION['verification_code'] == $otp){
        // OTP verified, redirect to the next page
        header("Location: next_page.php");
        exit();
    } else {
        echo '<script>alert("Invalid OTP, please try again.");</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>
</head>
<body>
    <h1>Email Verification</h1>
    <?php if(!isset($_POST['verify'])){ ?>
    <form method="POST" action="">
        <label for="email">Enter your email:</label><br>
        <input type="email" id="email" name="email" required><br>
        <input type="submit" name="submit" value="Send Verification Code">
    </form>
    <?php } else { ?>
    <form method="POST" action="">
        <input type="hidden" name="email" value="<?php echo $_POST['email']; ?>">
        <label for="otp">Enter OTP:</label><br>
        <input type="text" id="otp" name="otp" required><br>
        <input type="submit" name="verify" value="Verify OTP">
    </form>
    <?php } ?>
</body>
</html>
