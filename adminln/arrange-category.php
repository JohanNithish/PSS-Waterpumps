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
<select class="form-select" name="menu" id="select"  required="">
<option value="">Select Menu</option>
<? 
$sql=mysqli_query($conn,"select * from  subcategory  where status = '1' group by rcategory_id ORDER BY rcategory_id asc"); 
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

$select_sub_menu=mysqli_query($conn,"select * from subcategory where rcategory_id='$menu' order by sorting_order asc  "); 
if(mysqli_num_rows($select_sub_menu)>>0){ 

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
                              
                               <th>Category</th>
                              <th>Menu</th>
                           </tr>
                        </thead>
                        <tbody class="row_position" style="cursor: move;">
                           <?   
                                 $SNo = 0;
                                 while($row_category=mysqli_fetch_array($select_sub_menu))
                                   
                                 { 
                                 $SNo = $SNo + 1; 
                                 $rcategory_id=$row_category['rcategory_id'];
                                 $category_id=$row_category['category_id'];
                                 $CatId=$row_category['id'];
                                  $category_name=$row_category['category_name'];
                                 $menu_priority=$row_category['sorting_order'];
                                 $status=$row_category['status'];
                                  $created_by=$row_category['created_by'];

                                 $select_menu_category=mysqli_query($conn,"select * from  category where id='$rcategory_id' ");
                                 $row=mysqli_fetch_array($select_menu_category);
                               
                                 $menu_name =stripslashes($row['category_name']);

                                 // if($status == 1){
                                 //    $status='<span class="label-custom label label-default">Active</span>';
                                 // }else{
                                 //     $status='<span class="label-danger label label-default">Inactive</span>'; 
                                 // }
                                
                                $select_name=mysqli_query($conn,"select * from user where Id='$created_by'");
                           $row_name=mysqli_fetch_array($select_name); 
                           $created_name =stripslashes($row_name['name']);      

                                 ?>
                           <tr id="<?=$CatId ?>">
                            <td class="dot-btn"><img src="assets/images/Our/dots.png" class="dot-img"></td>
                             <td><?=$category_name; ?></td>
                             <td><?=$rcategory_id; ?></td>
                              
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
url: 'ajax-category.php',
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