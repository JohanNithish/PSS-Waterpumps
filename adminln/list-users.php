<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

 
if($_POST['act']=='ust')
{
   ob_clean();
   //echo $Status;
   if($id != '' && $status != '')
   {
      $rs_UpdReg = mysqli_query($conn,"update registration set is_active = '$status' where id = '$id'");
   }
   ?>
<?
    $rs_SelReg = mysqli_query($conn,"select * from registration where id = '$id'");
   if(mysqli_num_rows($rs_SelReg)>0)
   {
      $rows_Reg = mysqli_fetch_array($rs_SelReg);
   }        
   ?>
<script>drwStatus('<?=$rows_Reg['id']?>', '<?=$rows_Reg['is_active']?>')</script>
<?
   exit();
}

//ajax status activation ends
?>

<!-- ajax admin status activation and inactivation start !-->
<script language="javascript">

function chStatus(id,st){
      //alert(id);
             $.ajax({
            url:'list-users.php',
            data:'act=ust&id='+id+"&status="+st,      
            type:'POST',
            success:function(data){
            //alert(data)  
            drwStatus(id, st)
            }        
         });
}//alert(act);


</script>
   <script>
function drwStatus(id, St){

   if(St=='1'){
     
      document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'0\')" title="Click To Change Active" class="btn btn-success padx-5 radius-30">Active</span>';
   }  
   else{
       document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'1\')" title="Click To change Inactive" class="btn btn-danger padx-5 radius-30">Inactive</span>';
     
   }
}



   </script>
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
          <div class="breadcrumb-title pe-3">Customers</div>
          <div class="ps-3">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-0d6f00"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">List Customers</li>
              </ol>
            </nav>
          </div>
        <!--  <div class="ms-auto">
            <div class="col">
                
                    <a href="add-product.php" class="btn btn-primary">Add Product</a>
                  
                  </div>
          </div> -->
        </div>
        
        <h6 class="mb-0 text-uppercase">List Customers</h6>
        <hr/>
          <?  $sel_values=mysqli_query($conn,"select * from registration order by id desc"); 

                        if(mysqli_num_rows($sel_values)>>0){ 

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
                           <th>Name</th>
                           <th>Email</th>
                           <th>Mobile</th>
                           <th>Address</th>
                           <th>Landmark</th>
                           <th>Status</th>
                           
                          
                  </tr>
                </thead>
                <tbody>
                     <?   

                                  $SNo = 0;
                                  if($offset ==0)
                                  {
                                  $SNo = 0;
                                  }
                                  else
                                  {
                                  $SNo = $offset;
                                  }

                                 while($rows_values=mysqli_fetch_array($sel_values))
                                   
                                 { 
                                  $SNo = $SNo + 1; 
                                  $user_id=$rows_values['id'];
                                  $name=$rows_values['name'];
                                  $lname=$rows_values['lname'];
                                  $email=$rows_values['email'];
                                  $mobile=$rows_values['mobile'];
                                  $address=$rows_values['address'];
                                  $city=$rows_values['city'];
                                  $state=$rows_values['state'];
                                  $landmark=$rows_values['landmark'];
                                  $zipcode=$rows_values['zipcode'];
                                  $is_active=$rows_values['is_active'];

                                

                                 ?>
                      <tr>
                     
                      <td><?=$name.' '.$lname; ?></td>
                      <td><?=$email; ?></td>
                      <td><?=$mobile; ?></td>
                      <td><?=wordwrap($address, 30, "<br />\n").',<br>'.$city.',<br>'.$state; ?> - <?=$zipcode?></td>
                      <td><?=$landmark; ?></td>
                     <td><div id="spSt<?=$user_id?>"></div>
            <script>drwStatus('<?=$user_id?>', '<?=$is_active?>')</script></td>
                      </tr>
                  <? } ?>
                  
                </tbody>
                
              </table>
            </div>
          </div>
        </div>
      <? } else { echo "No Records Found";  } ?>




<?php

}

include 'template.php';

?>