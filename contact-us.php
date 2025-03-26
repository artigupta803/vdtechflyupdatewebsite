<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/fontawesome.min.css" integrity="sha512-v8QQ0YQ3H4K6Ic3PJkym91KoeNT5S3PnDKvqnwqFD1oiqIl653crGZplPdU5KKtHjO0QKcQ2aUlQZYjHczkmGw==" crossorigin="anonymous" referrerpolicy="no-referrer" />


  <?php include('links.php');?>
  
<?php include('bottom-header.php');?>


<!-- carousel section  -->
<section id="contact">
    <div class="contact-banner" style="background-image:url('assets/images/contact/contact.jpg');">
      <div class="container">
        <div class="main-heading wow fadeInDown" data-wow-duration="1s">
          <h2 class="text-center text-white">Contact US</h2>
          <p>
            <?= $website_name?> delivers digital transformation and technology services from ideation to execution, enabling our clients to outperform the competition
          </p>
        </div>
      </div>
    </div>
	 <!-- craousel section end/ -->
<div class="container contact-section">
    <div class="row">
        <div class="col-md-6 info-section">
            <h4><strong style="color: navy;">OUR</strong> INFORMATION</h4>
            <p>We provide knowledge with the personal touch of the students. We're here for you forever.</p> 
			<br> 
            <p><i class="fa-solid fa-location-dot"></i><strong >ADDRESS :</strong> <?= $website_address?></p> 
			 <br> 
            <p><i class="fa-solid fa-envelope"></i><strong>EMAIL : </strong><?= $contact_email?></p> 
			 <br> 
            <p><i class="fa-solid fa-phone"></i><strong>PHONE : </strong> <?= $contact_phone ?></p>
        </div>

        <div class="col-md-6">
            <h4><strong style="color:navy;">ASK</strong> YOUR QUERY</h4>
            <form action="" method="post">
                <input type="text" name="name" class="form-control" placeholder="NAME" required>
                <input type="email" name="email" class="form-control" placeholder="EMAIL" required>
                <input type="tel" name="contact" class="form-control" placeholder="123-456-7890"  required>
                <textarea class="form-control" name="message" rows="4" placeholder="MESSAGE" required></textarea>
                <button type="submit" name="send" class="btn btn-primary w-100 form-control">Submit</button>
            </form>
        </div>
    </div>
</div>
	</section>
   
 <?php include('footer.php');?>
	

 <?php 

  //Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

 if(isset($_POST['send'])){
  $name=$_POST['name'];
  $email=$_POST['email'];
  $contact=$_POST['contact'];
  $message=$_POST['message'];


//Load Composer's autoloader
require 'phpmailer\Exception.php';
require 'phpmailer\PHPMailer.php';
require 'phpmailer\SMTP.php';

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    // $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'artiguptaflyfair@gmail.com';                     //SMTP username
    $mail->Password   = 'zoor jqpa hcnz edjq';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('artiguptaflyfair@gmail.com', ' Vdtech world Contactus  form');
    $mail->addAddress('aguptaskb@gmail.com', 'flyfairtrvaeles');     //Add a recipient
    // $mail->addAddress('ellen@example.com');               //Name is optional
    // $mail->addReplyTo('info@example.com', 'Information');
    // $mail->addCC('cc@example.com');
    // $mail->addBCC('bcc@example.com');

    //Attachments
    // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
    // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Thank you for sending the message.';
    $mail->Body = "
    <strong>Sender Name:</strong> $name <br>
    <strong>Sender Email:</strong> $email <br>
    <strong>Sender Contact:</strong> $contact <br>
    <strong>Sender Message:</strong> $message
";

    // $mail->Body    = "'Sender name '  = $name <br> 'Sender Email ' =  $email <br>' Sender Contact' = $contact <br> 'Sender Message  '= $message";
    // $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    $mail->send();
    echo "<script>alert('Message has been sent!');</script>";

    // echo "<div class='alert'>Message has been sent! </div>";
} catch (Exception $e) {
  echo  "<script>alert(Message could not be sent. Mailer Error:);{$mail->ErrorInfo}</script>";
}


 }

 ?>




