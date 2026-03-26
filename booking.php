<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader

require 'vendor/autoload.php';

if(isset($_POST['submit']))
{           
            $name=$_POST['name'];
            $email=$_POST['email'];
            $mobile=$_POST['mobile'];
            $requirment=$_POST['requirment'];
            $location=$_POST['location'];
            	if(isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response'])){ 
            
		$verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret=6LcaTX4pAAAAAGzVUSQl7qNt8_Nhj-DEDlxzHfwB&response='.$_POST['g-recaptcha-response']);
		
		$responseData = json_decode($verifyResponse); 

		if($responseData->success){ 
             $mail = new PHPMailer(true); 

        	$mail->IsSMTP();                           
        	$mail->SMTPAuth   = false;                 
        	$mail->Port       = 465;                    
        	$mail->Host       = "mail.firowshospitality.com"; 
        	$mail->Username   = "info@firowshospitality.com";   
        	$mail->Password   = "Firows@1122";            
        
        	$mail->IsSendmail();  
        
        	$mail->From       = "info@firowshospitality.com";
        	$mail->FromName   = "Firows Hospitality Cleaning";
        
        	$mail->AddAddress('phptestmail2712@gmail.com');
            $mail->Subject  = 'Cleint Service Details - '.$name.'';
        	$mail->WordWrap   = 80; 
        
            $mail->MsgHTML('<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title></title>
    <style>
        
* {
    margin: 0;
    padding: 0;
}

* {
    font-family: "Helvetica Neue", "Helvetica", Helvetica, Arial, sans-serif;
}

img {
    max-width: 100%;
}

.collapse {
    margin: 0;
    padding: 0;
}

body {
    -webkit-font-smoothing: antialiased;
    -webkit-text-size-adjust: none;
    width: 100%!important;
    height: 100%;
}

a {
    color: #0060ff;
}

table.head-wrap {
    width: 100%;
  border-bottom:1px solid #ccc;
}

.header.container table td.logo {
    padding: 15px;
}

.header.container table td.label {
    padding: 15px;
    padding-left: 0px;
}

table.body-wrap {
    width: 100%;
}

h5,h3 {
    font-family: "HelveticaNeue-Light", "Helvetica Neue Light", "Helvetica Neue", Helvetica, Arial, "Lucida Grande", sans-serif;
    line-height: 1.1;
    margin-bottom: 15px;
    color: #777;
}
h3 small, h5 small {
    font-size: 60%;
    color: #6f6f6f;
    line-height: 0;
    text-transform: none;
}

h3 {
    font-weight: 500;
    font-size: 22px;
}


h5 {
    font-weight: 900;
    font-size: 16px;
}

p, ul {
    margin-bottom: 10px;
    font-weight: normal;
    font-size: 14px;
    line-height: 1.6;
    color:#7f8c8d
}

p.lead {
    font-size: 17px;
  margin-bottom:30px
}

p.last {
    margin-bottom: 0px;
}

.container {
	display:block!important;
	max-width:600px!important;
	margin:0 auto!important;
	clear:both!important;
}


.content {
	padding:15px;
	max-width:600px;
	margin:0 auto;
	display:block; 
}

.content table {
    width: 100%;
}

.column {
    width: 300px;
    float: left;
}

.column tr td {
    padding: 15px;
}

.column-wrap {
    padding: 0!important;
    margin: 0 auto;
    max-width: 600px!important;
}

.column table {
    width: 100%;
}

.social .column {
    width: 280px;
    min-width: 279px;
    float: left;
}


.clear {
    display: block;
    clear: both;
}

@media only screen and (max-width: 600px) {
    div[class="column"] {
        width: auto!important;
        float: none!important;
    }

}

    </style>
  </head>
  <body>
    <table class="head-wrap">
      <tr>
        <td class="header container">
          <div class="content">
            <table>
              <tr>
                <td>
                  <img src="https://firowshospitality.com/img/logo.jpg" width="169px" height="78px" />
                </td>
              </tr>
            </table>
          </div>
        </td>
      </tr>
    </table>
    <!-- BODY -->
    <table class="body-wrap">
      <tr>
        <td class="container">
          <div class="content">
            <table>
              <tr>
                <td>
                <table align="left" class="column">
                    <tr>
                      <td>
                        <h5 class="">ENQUIRY DETAILS</h5>
                        <p>
                          Name: <strong>'.$name.'</strong><br />
                          Email: <strong>'.$email.'</strong><br />
                          Phone: <strong>'.$mobile.'</strong><br />
                          Location : <strong>'.$location.'</strong><br />
                        </p>
                      </td>
                    </tr>
                  </table>
                  <p class="lead">
                    '.$requirment.'
                  </p>
                  <span class="clear"></span>
                </td>
              </tr>
            </table>
          </div>
        </td>
      </tr>
    </table>
  </body>
</html>
');
        	$mail->IsHTML(true); 

    
                 
            if(!$mail->Send())
            {
                   echo '<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title></title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
      body {
        font-family: "Open Sans", -apple-system, BlinkMacSystemFont, "Segoe UI",
          Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", Helvetica,
          Arial, sans-serif;
      }
      div:where(.swal2-container) button:where(.swal2-styled).swal2-confirm {
        border: 0;
        border-radius: 0.25em;
        background: initial;
        background-color: #0060ff;
        color: #fff;
        font-size: 1em;
      }
    </style>
  </head>
  <body>
    <script>
      (async () => {
        await Swal.fire({
        icon: "error",
        title: "Firows Hospitality Cleaning",
        text: "Your message not sent please try again",
        timer: 2000,
        showCancelButton: false,
        showConfirmButton: false,
      });
        await window.location.replace("https://firowshospitality.com/book-now.html");
      })();
    </script>
  </body>
</html>';
            }
            else
            {
               	echo '<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title></title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
      body {
        font-family: "Open Sans", -apple-system, BlinkMacSystemFont, "Segoe UI",
          Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", Helvetica,
          Arial, sans-serif;
      }
      div:where(.swal2-container) button:where(.swal2-styled).swal2-confirm {
        border: 0;
        border-radius: 0.25em;
        background: initial;
        background-color: #0060ff;
        color: #fff;
        font-size: 1em;
      }
    </style>
  </head>
  <body>
    <script>
      (async () => {
        await Swal.fire({
          icon: "success",
          title: "Firows Hospitality Cleaning",
          text: "Thank You Contacting Us We Will Response You As Early Possible",
          timer: 2000,
          showCancelButton: false,
          showConfirmButton: false,
        });
        await window.location.replace("https://firowshospitality.com/thank-you.html");
      })();
    </script>
  </body>
</html>';


            
            $mail = new PHPMailer(true); 

        	$mail->IsSMTP();                           
        	$mail->SMTPAuth   = false;                 
        	$mail->Port       = 465;                    
        	$mail->Host       = "mail.firowshospitality.com"; 
        	$mail->Username   = "info@firowshospitality.com";   
        	$mail->Password   = "Firows@1122";            
        
        	$mail->IsSendmail();  
        
        	$mail->From       = "info@firowshospitality.com";
        	$mail->FromName   = "Firows Hospitality Cleaning";
        
        	$mail->AddAddress($email);
            $mail->Subject  = 'Your Inquiry at Firows Hospitality Cleaning - Confirmation and Details';
        	$mail->WordWrap   = 80; 
        
            $mail->MsgHTML('<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title></title>
    <style>
        
* {
    margin: 0;
    padding: 0;
}

* {
    font-family: "Helvetica Neue", "Helvetica", Helvetica, Arial, sans-serif;
}

img {
    max-width: 100%;
}

.collapse {
    margin: 0;
    padding: 0;
}

body {
    -webkit-font-smoothing: antialiased;
    -webkit-text-size-adjust: none;
    width: 100%!important;
    height: 100%;
}

a {
    color: #0060ff;
}

table.head-wrap {
    width: 100%;
  border-bottom:1px solid #ccc;
}

.header.container table td.logo {
    padding: 15px;
}

.header.container table td.label {
    padding: 15px;
    padding-left: 0px;
}

table.body-wrap {
    width: 100%;
}

h5,h3 {
    font-family: "HelveticaNeue-Light", "Helvetica Neue Light", "Helvetica Neue", Helvetica, Arial, "Lucida Grande", sans-serif;
    line-height: 1.1;
    margin-bottom: 15px;
    color: #777;
}
h3 small, h5 small {
    font-size: 60%;
    color: #6f6f6f;
    line-height: 0;
    text-transform: none;
}

h3 {
    font-weight: 500;
    font-size: 22px;
}


h5 {
    font-weight: 900;
    font-size: 16px;
}

p, ul {
    margin-bottom: 10px;
    font-weight: normal;
    font-size: 14px;
    line-height: 1.6;
    color:#7f8c8d
}

p.lead {
    font-size: 17px;
  margin-bottom:30px
}

p.last {
    margin-bottom: 0px;
}

.container {
	display:block!important;
	max-width:600px!important;
	margin:0 auto!important;
	clear:both!important;
}


.content {
	padding:15px;
	max-width:600px;
	margin:0 auto;
	display:block; 
}

.content table {
    width: 100%;
}

.column tr td {
    padding: 15px;
}

.column-wrap {
    padding: 0!important;
    margin: 0 auto;
    max-width: 600px!important;
}

.column table {
    width: 100%;
}

.social .column {
    width: 280px;
    min-width: 279px;
    float: left;
}


.clear {
    display: block;
    clear: both;
}

@media only screen and (max-width: 600px) {
    div[class="column"] {
        width: auto!important;
        float: none!important;
    }

}

    </style>
  </head>
  <body>
    <table class="head-wrap">
      <tr>
        <td class="header container">
          <div class="content">
            <table>
              <tr>
                <td>
                  <img src="https://firowshospitality.com/img/logo.jpg" width="169px" height="78px" />
                </td>
              </tr>
            </table>
          </div>
        </td>
      </tr>
    </table>
    <!-- BODY -->
    <table class="body-wrap">
      <tr>
        <td class="container">
          <div class="content">
            <table>
              <tr>
                <td>
                  <h3>Dear, '.$name.'</h3>
                  <p class="lead">
                    Thank you for reaching out to Firows Hospitality Cleaning with your inquiry. We have received your message and are currently reviewing the details to provide you with the best possible solution or information.
                  </p>
                  <p class="lead">
                   One of our coordinators will contact you shortly to address your concerns. However, if your matter is urgent, we encourage you to call us directly at the number provided below.
                  </p>
                   <p class="lead">
                   We appreciate your interest in our services and are dedicated to ensuring your satisfaction.
                  </p>
                  <table>
                    <tr>
                      <td>
                        <h5>Contact Details</h5>
                        <p>
                        Website: <strong
                            ><a href="https://firowshospitality.com/"
                              >www.firowshospitality.com</a
                            ></strong
                          ><br />
                          Email:
                          <strong
                            ><a href="emailto:info@firowshospitality.com"
                              >info@firowshospitality.com</a
                            ></strong
                          ><br />
                          Phone: <strong>709 709 29 (For urgent matters)</strong><br />
                        </p>
                      </td>
                    </tr>
                  </table>
                  <table>
              <tr>
                <td>
                 <h5>Warm regards,</h5>
                 <p class="lead">
                   Firows Tech Customer Service Team.
                  </p>
                </td>
              </tr>
            </table>
                  <span class="clear"></span>
                </td>
              </tr>
            </table>
          </div>
        </td>
      </tr>
    </table>
  </body>
</html>
');
        	$mail->IsHTML(true); 
        	$mail->Send();
            } 
		}else{ 
                	echo '<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title></title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
      body {
        font-family: "Open Sans", -apple-system, BlinkMacSystemFont, "Segoe UI",
          Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", Helvetica,
          Arial, sans-serif;
      }
      div:where(.swal2-container) button:where(.swal2-styled).swal2-confirm {
        border: 0;
        border-radius: 0.25em;
        background: initial;
        background-color: #0060ff;
        color: #fff;
        font-size: 1em;
      }
    </style>
  </head>
  <body>
    <script>
      (async () => {
        await Swal.fire({
          icon: "error",
          title: "Firows Hospitality Cleaning",
          text: "Robot verification failed, please try again",
          timer: 2000,
          showCancelButton: false,
          showConfirmButton: false,
        });
        await window.location.replace("https://firowshospitality.com/book-now.html");
      })();
    </script>
  </body>
</html>'
        ; 
            } 
	}else{ 
		
	echo '<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title></title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
      body {
        font-family: "Open Sans", -apple-system, BlinkMacSystemFont, "Segoe UI",
          Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", Helvetica,
          Arial, sans-serif;
      }
      div:where(.swal2-container) button:where(.swal2-styled).swal2-confirm {
        border: 0;
        border-radius: 0.25em;
        background: initial;
        background-color: #0060ff;
        color: #fff;
        font-size: 1em;
      }
    </style>
  </head>
  <body>
    <script>
      (async () => {
        await Swal.fire({
          icon: "error",
          title: "Firows Hospitality Cleaning",
          text: "Please check on the reCAPTCHA box",
          timer: 2000,
          showCancelButton: false,
          showConfirmButton: false,
        });
        await window.location.replace("https://firowshospitality.com/book-now.html");
      })();
    </script>
  </body>
</html>'
        
; 
	} 
        	
} 
?>