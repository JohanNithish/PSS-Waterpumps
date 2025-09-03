<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

if(isset($_POST['Submit']))
{

if($Submit=='Add')
{

$duplicat_coupon_code=mysqli_query($conn,"select * from  coupon where coupon_code='$coupon_code' "); 

if(mysqli_num_rows($duplicat_coupon_code)>>0){

$alert_msg = 'Coupon Code had been already used!!!';

} else {
$insert_coupon=mysqli_query($conn,"insert into coupon set type = 1, min_amount = '$min_amount', menu_id = '$MenuId',  coupon_code = '$coupon_code', discount = '$discount', discount_type = '$discount_type',  no_purchase = '$no_purchase', from_date = '$from_date', to_date = '$to_date', created_by = ".$_SESSION['UID'].", created_datetime = '$currentTime'");
if($insert_coupon)
{
$msg = 'Coupon Code Added Successfully';
header('Location:manage-coupon.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}

}

if($Submit=='Updates')
{

$update_coupon=mysqli_query($conn,"update coupon set type = '$type', min_amount = '$min_amount', menu_id = '$MenuId',  coupon_code = '$coupon_code', discount = '$discount', discount_type = '$discount_type', no_purchase = '$no_purchase', from_date = '$from_date', to_date = '$to_date', modified_by = ".$_SESSION['UID'].", modified_datetime=NOW() where id='$ID' ");

if($update_coupon)
{
$msg = 'Coupon Code Updated Successfully';
header('Location:manage-coupon.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}

}

}

if($ID !='') {
$select_coupon_id=mysqli_query($conn,"select * from  coupon where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_coupon_id);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

$menu_id=explode(',',$menu_id);
$TypeLoad = $type;
// $TypeLoad =0;  
}else{
$TypeLoad =0;  
}

if($act=='delete' && $id>0) 
{

$coupon_DeleteValues = mysqli_query($conn,"delete from coupon where id = '$ID' ");

if($coupon_DeleteValues)
{
$alert_msg = 'Coupon Details Deleted Successfully';
header('Location:manage-coupon.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';

}

}

?>
<body onload="gettype(<?=$TypeLoad; ?>);">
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
<div class="col-xl-12" style="margin:0 auto; ">

<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">

<h5 class="mb-0 text-uppercase">Add Coupon Code</h5>
<hr/>
</div>

<hr>
<div class="row g-3">
<div class="col-3">
<label for="inputAddress" class="form-label width-100" >Coupon Code</label>
<input type="text" class="form-control" id="coupon_code" name="coupon_code" placeholder="Coupon Code" value="<?=$coupon_code; ?>" required>
</div>
<div class="col-3" id="AmountType">
<label for="inputAddress" class="form-label width-100" >Min Amount</label>
<input type="text" class="form-control" id="min_amount" name="min_amount" placeholder="Enter Min Amount" value="<?=$min_amount; ?>">
</div>

<div class="col-3">
<label for="inputAddress" class="form-label width-100" >Type</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="discount_type" id="discount_type" value="0" <? if($discount_type =='0' || $discount_type=='') { echo 'checked'; } ?> onclick="getdtype(0);">
<label class="form-check-label" for="inlineRadio1">Amount</label>

</div>
<div class="form-check form-check-inline">

<input class="form-check-input" type="radio" name="discount_type" id="discount_type" value="1" <? if($discount_type =='1' ) { echo 'checked'; } ?> onclick="getdtype(1);">
<label class="form-check-label" for="inlineRadio1">Percentage</label>

</div>


</div>

<div class="col-3" id="AmountType">
<label for="inputAddress" class="form-label width-100" ><span id="discountype">Amount(Rs.)</span></label>
<input type="text" class="form-control" id="discount" name="discount" placeholder="Enter" value="<?=$discount; ?>" required>
</div>
<div class="col-3" id="AmountType">
<label for="inputAddress" class="form-label width-100" >No of Purchase</label>
<input type="text" class="form-control" id="no_purchase" name="no_purchase" placeholder="No of Purchase" value="<?=$no_purchase; ?>" required>
</div>
<div class="col-3" id="AmountType">
<label for="inputAddress" class="form-label width-100" >From Date</label>
<input type="date" class="form-control" id="from_date" name="from_date" placeholder="From Date" value="<?=$from_date; ?>">
</div>
<div class="col-3" id="AmountType">
<label for="inputAddress" class="form-label width-100" >To Date</label>
<input type="date" class="form-control" id="to_date" name="to_date" placeholder="To Date" value="<?=$to_date; ?>">
</div>
<div class="col-12 ">

<input type="submit" name="Submit" class="btn btn-primary px-5 aling-cent" value="<? if($ID !='') {   echo  "Update"; } else echo "Add";?>" >
</div>

<hr/>

</div>
</div>
</div>
</div>  
</div>
</form>

<h6 class="mb-0 text-uppercase">List Coupon Code</h6>
<hr/>
<?  $select_coupon=mysqli_query($conn,"select * from coupon order by id desc"); 

if(mysqli_num_rows($select_coupon)>>0){ 
?>                    
<div class="card">
<div class="card-body">
<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->
<th>SNO</th>
<th>Category</th>
<th>Coupon Code</th>
<th>Discount</th>
<th>No of <br>Purchase</th>
<th>From Date</th>
<th>To Date</th>
<th>Created By</th>
<th>Action</th>

</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_coupon=mysqli_fetch_array($select_coupon))

{ 
$SNo = $SNo + 1; 
$coupon_id=$row_coupon['id'];
$coupon_code=$row_coupon['coupon_code'];
$discount=$row_coupon['discount'];
$discount_type=$row_coupon['discount_type'];
$menu_id=$row_coupon['menu_id'];
$min_amount=$row_coupon['min_amount'];
$no_purchase=$row_coupon['no_purchase'];
$from_date=$row_coupon['from_date'];
$to_date=$row_coupon['to_date'];
$type=$row_coupon['type'];
$created_datetime=$row_coupon['created_datetime'];
$created_by=$row_coupon['created_by'];

// if($type == 1){
//    $Category=$min_amount;
// }else{
//    $Category = str_replace(',', '<br />', $menu_id);

// }
$select_name=mysqli_query($conn,"select * from user where Id='$created_by'");
$row_name=mysqli_fetch_array($select_name); 
$created_name =stripslashes($row_name['name']);      

if($discount_type == 1){
$discount =$discount.'%';
}else{
 $discount ='Rs.'.$discount; 
}
?>
<tr>
<td><?=$SNo; ?></td>
<td><?=$min_amount; ?></td>
<td><?=$coupon_code; ?></td>

<td><?=$discount; ?></td>
<td><?=$no_purchase; ?></td>
<td><?=date('d-m-Y', strtotime($from_date))?></td>

<td><?=date('d-m-Y', strtotime($to_date))?></td>
<td><?=$created_name; ?></td>
<td>
<div class="d-flex order-actions">

<!--  <a href="manage-coupon.php?id=<?=$coupon_id ?>" class="btn btn-add btn-sm" ><i class="bx bxs-edit"></i></a> -->

<a href="#" class="ms-3" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='manage-coupon.php?act=delete&id=<?=$coupon_id ?> ' }"><i class="bx bxs-trash"></i></a>
</div>
</td>
</tr>
<? } ?>

</tbody>

</table>
</div>
</div>
</div>
<? } else { echo "No Records Found";  } ?>  
<!--  -->


<script>
function getdtype(val){

if(val == 1){
  $("#discountype").html('Percentage(%) ');
}else{
   $("#discountype").html('Amount(Rs.)');
}

}
</script>
<?php

}

include 'template.php';

?>