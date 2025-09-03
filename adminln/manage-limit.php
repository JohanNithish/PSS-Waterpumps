<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');


if($Submit=='Add')
{

// $slug_url = UniqueSlugGenerator('category', $category_name, 0);

   $insert_limit=mysqli_query($conn,"INSERT INTO shipping_limit set type = '$type', min_amount = '$min_amount', max_amount = '$max_amount', created_datetime = '$currentTime' ");

      if($insert_limit)
   {
      $msg = 'Limit Added Successfully';
      header('Location:manage-limit.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to add try once again!!!';
      // header('Location:manage-menu.php?msg='.$alert_msg);
   }

}

if($Submit=='Update')
{

   $update_limit=mysqli_query($conn,"update shipping_limit set type = '$type', min_amount = '$min_amount', max_amount = '$max_amount', created_datetime = '$currentTime' where id='$MenuId' ");


      if($update_limit)
   {
      $msg = 'Limit Updated Successfully';
      header('Location:manage-limit.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
   }

}

if($act=='delete' && $id>0) 
{

    
    $limit_DeleteValues = mysqli_query($conn,"delete from shipping_limit where id = '$ID' ");
   if($pincode_DeleteValues)
   {
      $alert_msg = 'Limit Details Deleted Successfully';
      header('Location:manage-limit.php?alert_msg='.$alert_msg);
   }
   else
   {
      $alert_msg = 'Could not able to delete try once again!!!';
      header('Location:manage-limit.php?alert_msg='.$alert_msg);
   }

}

?>
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
               <div class="breadcrumb-title pe-3">Manage Limit</div>
               <div class="ps-3">
                  <nav aria-label="breadcrumb">
                     <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-0d6f00"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Manage Limit</li>
                     </ol>
                  </nav>
               </div>
               <div class="ms-auto">
                  <div class="col">
                              <!-- Button trigger modal -->
                            <!--   <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(0)">Add Limit</button> -->
                              <!-- Modal -->
                              
                           </div>
               </div>
            </div>
            
            <h6 class="mb-0 text-uppercase">List Limit</h6>
            <hr/>
            
                        <?  $select_limits=mysqli_query($conn,"select * from shipping_limit order by id desc "); 

                        if(mysqli_num_rows($select_limits)>>0){ 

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
                              <!-- <th>Date</th> -->
                              <th>Type</th>
                              <th>Min Amount</th>
                               <th>Max Amount</th>

                              <th>Action</th>
                              
                           </tr>
                        </thead>
                        <tbody>
                           <?   
                                 $SNo = 0;
                                 while($row_limits=mysqli_fetch_array($select_limits))
                                   
                                 { 
                                 $SNo = $SNo + 1; 
                                 $limit_id=$row_limits['id'];
                                  $max_amount=$row_limits['max_amount'];
                                 $min_amount=$row_limits['min_amount'];
                                 $type=$row_limits['type'];
                                 ?>
                           <tr>
                              <? /* <td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td> */ ?>
                              <td><?=$type; ?></td>
                              <td><?=$min_amount; ?></td>
                              <td><?=$max_amount; ?></td>
                              <td>
                                 <div class="d-flex order-actions">
                                    
                                     <a href="#" class="btn btn-add btn-sm" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(<?=$limit_id; ?>)"><i class="bx bxs-edit"></i></a>

                                    <!-- <a href="#" class="ms-3" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='manage-pincode.php?act=delete&id=<?=$pincode_id ?> ' }"><i class="bx bxs-trash"></i></a> -->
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

<div class="modal fade" id="exampleExtraLargeModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-xl">
<div class="modal-content">
<div class="modal-header">
<!-- <h5 class="modal-title">Add Menu</h5> -->
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
   <div class="card border-top border-0 border-4 border-primary">
                     <div class="card-body p-5">
                        <div class="card-title d-flex align-items-center">
                           <div><i class="bx bxs-user me-1 font-22 color-0d6f00"></i>
                           </div>
                           <h5 class="mb-0 text-primary color-0d6f00">Add Limit</h5>
                        </div>
                        <hr>
                        
                           <div id="output"></div>
                     </div>
                  </div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
<!-- <button type="button" class="btn btn-primary">Save changes</button> -->
</div>
</div>
</div>
</div>
   
<script>

  function getedit(val){
   
  
   $.ajax({
     url: "ajax-modal.php", 
     type: "POST",
     data: "id="+val+"&act=limit",
     success: function(result){

       $("#output").html(result);
  }});
}

</script>   
<?php

}

include 'template.php';

?>