<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');


?>
<script src="assets/js/jquery-3.6.0.min.js"></script>
<script src="assets/js/jquery-ui.min.js"></script>
<form action="#" method="post">
<div class="row mb-20">
<div class="col-md-4">
<label for="inputFirstName" class="form-label">Select Menu</label>
<select class="form-select" name="menu" id="select"  required>
<option value="">Select Menu</option>
<? 
$sql=mysqli_query($conn,"select * from  products  where status = '1' group by rcategory_id ORDER BY rcategory_id asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['rcategory_id']?>" <? if($row['rcategory_id'] == $menu) { ?>selected <? } ?> ><? echo stripslashes($row['rcategory_id']);?></option>
<?
}
?>
</select>
</div>
<div class="col-md-4 self-end">
<label class="form-label"></label><br>
<input type="submit" class="btn btn-primary px-5" name="Submit" value="Submit">
</div>
</div> 
</form>


<?  if($menu!=''){

$select_product=mysqli_query($conn,"select * from products where rcategory_id='$menu' order by sorting_order asc  "); 
if(mysqli_num_rows($select_product)>>0){ 

?>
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
<div class="card">

<div class="card-body">

						<div class="table-responsive">
							<table id="example" class="table table-striped table-bordered" style="width:100%">
								<thead>
									<tr>
						   <th width="50px">#</th>
                           <th >Image</th>
                           <th >Menu</th>
                           <th>Product Title</th>
                          
									</tr>
								</thead>
								<tbody class="row_position" style="cursor: move;">
									<?   
                                 $SNo = 0;
                                 while($row_product=mysqli_fetch_array($select_product))
                                   
                                 { 
                                 $SNo = $SNo + 1; 
                                 $product_id=$row_product['id'];
                                 $rcategory_id=$row_product['rcategory_id'];
                                 $category_id=$row_product['category_id'];
                                 $subcategory_id=$row_product['subcategory_id'];
$select_category_name=mysqli_query($conn,"select * from  subcategory where id='$category_id' ");
                                 $row_cate_name=mysqli_fetch_array($select_category_name);
                               
                                 $CategoryName =stripslashes($row_cate_name['category_name']);
                                 $select_sub_category_name=mysqli_query($conn,"select * from  subcategory where id='$subcategory_id' ");
                                 
                                 $row_sub_cate_name=mysqli_fetch_array($select_sub_category_name);
                               
    $sub_CategoryName =stripslashes($row_sub_cate_name['category_name']);
                                  $product_name=$row_product['product_name'];
                                 $brand_id=$row_product['brand_id'];
                                 $image1=$row_product['image1'];
                                 $status=$row_product['status'];
                                
                                 $created_datetime=$row_product['created_datetime'];
                                 $created_by=$row_product['created_by'];

                                  // if($status == 1){
                                  //    $status='<span class="label-custom label label-default">Active</span>';
                                  // }else{
                                  //     $status='<span class="label-danger label label-default">Inactive</span>'; 
                                  // }
									

                                 ?>
									<tr id="<?=$product_id ?>">
										
<td class="dot-btn"><img src="assets/images/Our/dots.png" class="dot-img"></td>
										<td><? if($image1 !='') { ?><img src="uploads/<?=$image1; ?>" class="aling-cent" width="60px;;"><? } ?></td>
                              <td><?=$rcategory_id; ?></td>
                                         
										<td><? echo wordwrap($product_name, 12, "<br />\n"); ?></td>
                            
         
									</tr>
									<? } ?>
									
								</tbody>
								
							</table>
						</div>
					</div>


</div>
<? } else { echo "No Records Found";  } } ?>

<script type="text/javascript">
$(".row_position").sortable({
delay: 150,
stop: function() {

var selectedData = new Array();
$(".row_position>tr").each(function() {
selectedData.push($(this).attr("id"));
});
updateOrder(selectedData);
}
});

function updateOrder(aData) {
$.ajax({
url: 'ajax-product.php',
type: 'POST',
data: {
allData : aData
},
success: function(result) {
$("#outss").html(result);
}
});
}

</script>

<?php

}

include 'template.php';

?>