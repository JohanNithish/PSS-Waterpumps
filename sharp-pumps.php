<?
ob_start();
ob_clean();
include 'adminln/dilg/cnt/join.php';
extract($_REQUEST);
include "global-values.php";
include "global-functions.php";
$Date=date('Y-m-d h:m:s',time());
if(isset($_POST['Submit']))
{    
    

        $messages= '<table width="683" border="0" align="left" style="font-family:Verdana,Arial,Helvetica,sans-serif;font-size:12px">
 <tbody>
   <tr>
     <td width="677"><table width="680" border="0" align="left" cellpadding="0" cellspacing="0">
         <tbody>
           <tr>
             <td height="40">&nbsp;</td>
             <td colspan="2" align="left" style="font-size:22px; font-weight:bold; color:#009541;"><strong>Point Sales & Services</strong></td>
           </tr>
            <tr>
             <td height="40">&nbsp;</td>
             <td colspan="2" align="left" style="color:#f57900;font-size:16px;font-weight:bold"><strong> Website Enquiry Details '.$name.' </strong></td>
           </tr>

          
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Name </strong></td>
             <td width="70%">'.$name.'</td>
           </tr>
            <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Phone Number</strong></td>
             <td width="70%">'.$phone.'</td>
           </tr>
            <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Email Address </strong></td>
             <td width="70%">'.$email.'</td>
           </tr>
           
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Subject</strong></td>
             <td width="70%">'.$subject.'</td>
           </tr>
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Message</strong></td>
             <td width="70%">'.$message.'</td>
           </tr>

           
         </tbody>
       </table></td>
   </tr>
   <tr>
     <td><table width="680" border="0" align="left" cellpadding="0" cellspacing="0">
         <tbody>
           <tr>
             <td height="40">&nbsp;</td>
             <td>Warm Regards, </td>
             <td>&nbsp;</td>
           </tr>
           <tr>
             <td height="40">&nbsp;&nbsp;</td>
 <td><a href="#" target="_blank" style="color: #f57900;"><strong> Point Sales & Services</strong></a></td>
             <td>&nbsp;</td>
           </tr>
         </tbody>
       </table></td>
   </tr>
 </tbody>
</table>';
        $subject="Website Enquiry Details From ".$name;
        $to="pointsalesandservice@gmail.com";
    
        // Additional headers
        $headers  = 'MIME-Version: 1.0' . "\r\n";
        $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
        $headers .= 'Sender: <noreply@pointsalesandservice.com>' . "\r\n";
        $headers .= 'From: '.$name.' <noreply@pointsalesandservice.com>' . "\r\n";
        $headers .= 'Reply-To: '.$name.' <'.$email.'>' . "\r\n";
            
        $res1=mail($to , $subject, $messages, $headers, '-fnoreply@pointsalesandservice.com');
       if($res1)
{
  $msg="Thanks for Applying with us. We will get back you shortly !!!";
  header('location:sharp-pumps.php?msg='.$msg);
  
   
}
else
{
    $errors = "Error Occured.Try Once Again";
 
  // echo "<script>window.top.location.href ='career.php'; window.close();</script>";
}
}

//echo $messages;
?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="utf-8">
<meta name="description" content="Buy Pumps Online | Wholesale & Retail Pump Store in Coimbatore - Point sales and service is the best retailer of Kiloaskar pumps and sharp pumps and Crompton. We sale Swimming Pool Pumps at cheapest price in Coimbatore, Chennai, Erode, Salem, Trichy, Tamil Nadu, Kerala, Bangalore, Pondicherry, India">
<meta name="keyword" content="Buy pumps online, wholesale and retail pump store in Coimbatore, online pumps, cost of pumps, buy pumps online, buy motor pumps online, best pump store near me, best pump stores in Coimbatore, best motors store online, best motors store">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="revisit after" content="8 days">
<meta name="robots" content="INDEX,FOLLOW">
<meta name="Googlebot" content="all, index, follow">
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
<link rel="canonical" href="https://psswaterpumps.com/sharp-pumps.php">
<meta http-equiv="Cache-control" content="Public">
<meta name="author" content="Point Sales and Service">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Buy Pumps Online | Wholesale & Retail Pump Store in Coimbatore</title>
<link rel="icon" type="image/x-icon" href="images/webimages/pss-fav-icon.png">
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/animations.css">

<link rel="stylesheet" href="css/fontawesome.min.css">
<link rel="stylesheet" href="css/font-awesome.css">
<link rel="stylesheet" href="css/main.css" class="color-switcher-link">
<link rel="stylesheet" href="css/shop.css" class="color-switcher-link">

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-8ZW3KRSFRS"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-8ZW3KRSFRS');
</script>

</head>

<body>

<div id="canvas">
<div id="box_wrapper">
<div class="header_absolute ds cover-background">
	
<? include "header-1.php" ?>

<section class="page_title padding-mobile cs s-py-30 s-py-md-50 s-pt-xl-30 s-pb-xl-110">
<div class="container">
<div class="row">


<div class="col-md-12">
<ul class="breadcrumb">
<li class="breadcrumb-item">
<a href="index.php">Home</a>
</li>

<li class="breadcrumb-item active">
enquiry
</li>
</ul>

</div>

</div>
</div>
</section>

</div>

<section class="ls ms s-py-40 s-py-md-55 s-pt-lg-141 s-pb-lg-110">
<div class="cover-image s-cover-left"></div>
<h1 class="dis-full-none">Buy Pumps Online | Wholesale & Retail Pump Store in Coimbatore</h1>
<h2 class="dis-full-none">Buy Motors Online</h2>
<h3 class="dis-full-none">Pumps Online</h3>
<div class="container">
<div class="row">
<div class="col-12 col-lg-6">
<img class="dis-n" src="images/webimages/foot-mount-pumps-in-coimbatore.jpg" alt="point pumps">
<div class="divider-0 d-lg-none d-md-block"></div>
</div>

<div class="col-12 col-lg-6 content-left-padding ls ms">

<h6 class="special-heading">
<span class="above">Enquiry</span>
</h6>

<h3 class="special-heading fw-300">
<span class="text-transform-uppercase"> <strong class="fnt-30">Send us a Mail</strong></span>
</h3>
<div class="divider-35"></div>
<div class="text-center"><? if($msg !=''){ ?>
<div class="alert alert-success mt-3" role="alert"><?=$msg; ?></div>

<? } ?>
<? if($errors !=''){ ?>
<div class="alert alert-danger mt-3" role="alert"><?=$errors; ?></div>

<? } ?></div>
<form class="c-mb-20 " method="post" action="sharp-pumps.php">

<div class="row">
<div class="col-12 col-sm-6">
<div class="form-group has-placeholder">
<label for="name">Full Name <span class="required">*</span></label>
<input type="text" aria-required="true" size="30" value="" name="name" id="name" class="form-control" placeholder="Full Name">
</div>
</div>
<div class="col-12 col-sm-6">
<div class="form-group has-placeholder">
<label for="email">Email Address<span class="required">*</span></label>
<input type="email" aria-required="true" size="30" value="" name="email" id="email" class="form-control" placeholder="E-mail">
</div>
</div>
</div>

<div class="row">

<div class="col-12 col-sm-6">
<div class="form-group has-placeholder">
<label for="phone">Phone Number<span class="required">*</span></label>
<input type="text" aria-required="true" size="30" value="" name="phone" id="phone" class="form-control" placeholder="Phone Number">
</div>
</div>
<!-- <div class="col-12 col-sm-6">
<div class="form-group has-placeholder">
<label for="subject">Subject<span class=""></span></label>
<input type="text" aria-required="true" size="30" value="" name="subject" id="subject" class="form-control" placeholder=" Subject">
</div>
</div> -->
<div class="col-12 col-sm-6">
<div class="form-group has-placeholder">
<select name="subject" class="country_to_state country_select  select2-hidden-accessible">
<option value="">Select Subject</option>

<option value="Customer">Customer</option>
<option value="Want to beacame a Distributor">Want to beacame a Distributor</option>



</select>
</div>
</div>
</div>

<div class="row">
<div class="col-sm-12">
<div class="form-group has-placeholder">
<label for="message">Message</label>
<textarea aria-required="true" rows="4" cols="35" name="message" id="message" class="form-control" placeholder="Message..."></textarea>
</div>
</div>
</div>

<div class="row">
<div class="col-sm-12">
<div class="form-group has-placeholder mt-25 text-center">
<button type="submit" name="Submit" id="contact_form_submit" name="contact_submit" class="btn btn-maincolor">Submit
</button>
</div>
</div>
</div>

</form>


</div>
</div>
</div>
</section>


<? include "footer.php" ?>
</div>
</div>
<script src="js/compressed.js"></script>
<script src="js/main.js"></script>


</body>