<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

if($Submit=='Update')
{

$del_cost = mysqli_query($conn,"delete from shipping_cost ");
$tot_count = 0;
for($i=0; $i<count($locationtype); $i++)
{
if($locationtype[$i] !=''){
$LocatType=addslashes($locationtype[$i]);
$LimitPrice1=addslashes($limit_type1[$i]);
$LimitPrice2=addslashes($limit_type2[$i]);
$LimitPrice3=addslashes($limit_type3[$i]);

$Update_price=mysqli_query($conn,"insert into shipping_cost set location_type='$LocatType', limit_type1='$LimitPrice1', limit_type2 = '$LimitPrice2', limit_type3 = '$LimitPrice3',  created_datetime = '$currentTime'");
}
}
if($Update_price)
{
$msg = 'Price Updated Successfully';
header('Location:manage-shipping-amount.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}
 
}

?>
         
<body>
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Home</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">Manage Cost</li>
</ol>
</nav>
</div>

</div>

<form action="#" method="post" enctype="multipart/form-data" name="form1">
<div class="row form-label">
<? if($msg !=''){ ?><div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Success Alerts</h6>
<div class="text-white"><?=$msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<? if($alert_msg !=''){ ?> <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Alerts</h6>
<div class="text-white"><?=$alert_msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<div class="col-xl-12 ">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">

<h5 class="mb-0 text-uppercase">Manage Cost</h5>
<hr/>
</div>
<hr>
<div class="row g-3">

<div class="col-12">
  <div class="col-12">
<table class="table table-bordered mb-0">
<tr class="tbl-head"><th class="text-center">Location Type</th>
<? $select_limit=mysqli_query($conn,"select * from  shipping_limit order by id asc "); 
while($row_limit=mysqli_fetch_array($select_limit))
{ ?>
<th class="text-center"><?='Rs.'.$row_limit['min_amount'].' - Rs.'.$row_limit['max_amount']; ?></th><? } ?></tr>

<? $select_shippingcost=mysqli_query($conn,"select * from  shipping_cost order by id asc "); 
while($row_shipping=mysqli_fetch_array($select_shippingcost))
{ 
$location_type=$row_shipping['location_type'];
if($location_type == 'A'){ $kms = '< 5Kms';}
else if($location_type == 'B'){ $kms = '5 - 10Kms';}
else if($location_type == 'C'){ $kms = '> 10 Kms - Inside Chennai';}
else if($location_type == 'D'){ $kms = 'Out Station';}
?>
<tr>
<td class="text-center"><?=$kms; ?><input type="hidden" value="<?=$location_type; ?>" name="locationtype[]" placeholder="" ></td>
<td><input type="text" class="form-control tbletd-price" id="limit_type1" name="limit_type1[]" value="<?=$row_shipping['limit_type1']; ?>" placeholder="Rs." ></td>
<td><input type="text" class="form-control tbletd-price" id="limit_type2" name="limit_type2[]" value="<?=$row_shipping['limit_type2']; ?>" placeholder="Rs." ></td>
<td><input type="text" class="form-control tbletd-price" id="limit_type3" name="limit_type3[]" value="<?=$row_shipping['limit_type3']; ?>" placeholder="Rs." ></td></tr><? } ?>

</table>
</div></div>

<div class="col-12 ">

<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='') {   echo  "Update"; } else echo "Update";?>" >

</div> 

</div>
</form>

<?php

}

include 'template.php';

?>