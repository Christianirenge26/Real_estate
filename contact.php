<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
include('include/header.php');?>
<!-- main header end -->

<!-- Sub banner start -->
<div class="sub-banner overview-bgi">
    <div class="container">
        <div class="breadcrumb-area">
            <h1>Contact Us</h1>
            <ul class="breadcrumbs">
                <li><a href="index.php">Home</a></li>
                <li class="active">Contact Us</li>
            </ul>
        </div>
    </div>
</div>
<!-- Sub banner end -->

<!-- Contact 1 start -->
<div class="contact-1 content-area-7">
    <div class="container">
        <div class="main-title">
            <h1>Contact Us</h1>
            <p> If you have a question not answered in our Frequently Asked Questions or need to alert staff to new House Details uploaded to the System, you may send us a secure message.</p>
        </div>
        <?php
                        if(isset($_POST['Submiti'])){
                            $name=$_POST['name'];
                            $emailer=$_POST['email'];
                            $subject=$_POST['subject'];
                            $phone=$_POST['phone'];
                            $messa=$_POST['message'];
                            $message="hello, my name is ".$name." and my contact numer is ".$phone." <br/> ".$messa;



require "PHPMailer/src/PHPMailer.php";
require "PHPMailer/src/OAuth.php";
require "PHPMailer/src/SMTP.php";
require "PHPMailer/src/POP3.php";
require "PHPMailer/src/Exception.php";
//Create a new PHPMailer instance
$mail = new PHPMailer();  // Passing `true` enables exceptions
try {
//Server settings
$mail->SMTPDebug = 0;                              // Enable verbose debug output
$mail->isSMTP();    
$mail->Mailer = "smtp";                                  // Set mailer to use SMTP
$mail->Host ='smtp.gmail.com'; // Specify main and backup SMTP servers
$mail->SMTPAuth = true;                               // Enable SMTP authentication
$mail->Username = 'inf.realestates@gmail.com';                 // SMTP username
$mail->Password = 'Real@estate.123';                           // SMTP password
$mail->SMTPSecure = 'ssl';                           // Enable TLS encryption, `ssl` also accepted
$mail->Port = 465;   
$mail->SMTPOptions = [
'ssl' => [
    'verify_peer' => false,
    'verify_peer_name' => false,
    'allow_self_signed' => true,
]
];                               // TCP port to connect to
$emails=$emailer;
//Recipients
$mail->setFrom($emailer,$name);

 $ema=mysqli_query($con,"select * from admin where status='1'");
 $em=mysqli_fetch_array($ema);
 $addm=$em['email'];
 $adna=$em['name'];
$mail->addAddress($addm,$adna);     // Add a recipient
$mail->addBCC($addm);
//$mail->addAddress($addm);

       // Name is optional
$mail->addReplyTo($addm,$adna);
// $mail->addCC('cc@yahoo.com');
// $mail->addBCC('bcc@yahoo.com');

//Attachments
// $mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
// $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name

//Content
$mail->isHTML(true);                                  // Set email format to HTML
$mail->Subject = $subject;
$mail->Body    = $message;
$mail->WordWrap = 50;
$mail->send();


} catch (Exception $e) {
echo 'Message could not be sent. Mailer Error: ', $mail->ErrorInfo;
}
 echo "<font color='green' >sent.</font>";


}

                        ?>

        <div class="row">
            <div class="col-lg-7 col-md-7 col-md-7">
                <form method="post" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group name">
                                <input type="text" name="name" class="form-control" placeholder="Name">
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group email">
                                <input type="email" name="email" class="form-control" placeholder="Email">
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group subject">
                                <input type="text" name="subject" class="form-control" placeholder="Subject">
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group number">
                                <input type="text" name="phone" class="form-control" placeholder="Number">
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group message">
                                <textarea class="form-control" name="message" placeholder="Write message"></textarea>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                            <div class="send-btn">
                                <button type="submit" name="Submiti" class="btn btn-color btn-md btn-message">Send Message</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class=" offset-lg-1 col-lg-4 offset-md-0 col-md-5">
                <div class="contact-info">
                    <h3>Contact Info</h3>
                    <div class="media">
                        <i class="fa fa-map-marker"></i>
                        <div class="media-body">
                            <h5 class="mt-0">Office Address</h5>
                            <p>Tirupati Mazima Mall
Kampala, Uganda</p>
                        </div>
                    </div>
                    <div class="media">
                        <i class="fa fa-phone"></i>
                        <div class="media-body">
                            <h5 class="mt-0">Phone Number</h5>
                            <p>Office<a href="tel:0477-0477-8556-552">: +256 787293050</a> </p>
                            <p>Mobile<a href="tel:+0477-85x6-552">: +256 759386745</a> </p>
                        </div>
                    </div> 
                    <div class="media mrg-btn-0">
                        <i class="fa fa-envelope"></i>
                        <div class="media-body">
                            <h5 class="mt-0">Email Address</h5>
                            <p><a href="#">info@realestate.com</a></p>
                            <p><a href="#">http://localhost/realestate/</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Contact 1 end -->

<!-- Google map start -->
<!-- <div class="section">
    <div class="map">
        <div id="contactMap" class="contact-map"></div>
    </div>
</div> -->
<!-- Google map end -->

<!-- Footer start -->
<?php include('include/footer.php');?>