<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$OrderType = $_GET['order'];

if($OrderType !=''){
$subqry = "and order_status='$OrderType'";
}
if($_POST['act']=='ust')
{
   ob_clean();
   //echo $Status;
   if($id != '' && $status != '')
   {
      $rs_UpdReg = mysqli_query($conn,"update products set status = '$status' where id = '$id'");
   }
   ?>
<?
    $rs_SelReg = mysqli_query($conn,"select * from products where id = '$id'");
   if(mysqli_num_rows($rs_SelReg)>0)
   {
      $rows_Reg = mysqli_fetch_array($rs_SelReg);
   }        
   ?>
<script>drwStatus('<?=$rows_Reg['id']?>', '<?=$rows_Reg['status']?>')</script>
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
            url:'list-product.php',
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
     
      document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'0\')" title="Click To Change Active" class="btn btn-success px-5 radius-30">Active</span>';
   }  
   else{
       document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'1\')" title="Click To change Inactive" class="btn btn-danger px-5 radius-30">Inactive</span>';
     
   }
}



   </script>
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
          <div class="breadcrumb-title pe-3">Orders</div>
          <div class="ps-3">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-0d6f00"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">List Orders</li>
              </ol>
            </nav>
          </div>
        <!--  <div class="ms-auto">
            <div class="col">
                
                    <a href="add-product.php" class="btn btn-primary">Add Product</a>
                  
                  </div>
          </div> -->
        </div>
        
        <h6 class="mb-0 text-uppercase">List Orders</h6>
        <hr/>
        <?  $sel_values=mysqli_query($conn,"select * from order_confirmation where 1=1 $subqry order by id desc "); 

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
                <div id="output"></div>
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
                  <th style="display: none;">Order No</th>
                           <th>Order No</th>
                           <th>Order Date</th>
                           <th>Customer Details</th>
                           <th>No of<br>Items</th>
                           <th>Order Value</th>
                            <th>Order Status</th>
                             <th>Payment<br>Method</th>
                                                           
                           <th>Action</th>
                          
                  </tr>
                </thead>
                <tbody>
                      <?  $SNo = 0;
                     
                      while($rows_values=mysqli_fetch_array($sel_values))

                      { 
                      
                      $order_id=$rows_values['id'];
                      $name=$rows_values['name'];
                      $lname=$rows_values['lname'];                      
                      $mobile=$rows_values['mobile_no'];
                      $payment_type=$rows_values['payment_type'];                      
                      $payment_status=$rows_values['payment_status'];
                      $order_status=$rows_values['order_status'];
                      $address=$rows_values['address'];
                      $total_order_amount=$rows_values['total_order_amount'];
                      $product_count=$rows_values['product_count'];
                      $zipcode=$rows_values['pincode'];
                      $landmark=$rows_values['landmark'];
                      $delivery_status=$rows_values['delivery_status'];
                      $created_datetime=$rows_values['created_datetime'];
                    
                      ?>
                      <tr><td style="display: none;"></td>
                      <td>LD<?=$order_id; ?></td>
                      <td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td>
                      <td><?=$name.' '.$lname; ?><br><?=$mobile; ?></td>
                      <td><?=$product_count; ?></td>
                      <td>Rs.<?=$total_order_amount; ?></td>
                      <td><select class="form-select" name="order_status" id="order_status" onchange="UpdateStatus(this.value,<?=$order_id; ?>)">
                      <option selected="">Select Status</option>
                      <option value="Packed" <? if($order_status == 'Packed'){ echo "selected"; } ?>>Packed</option>
                      <option value="Shipped" <? if($order_status == 'Shipped'){ echo "selected"; } ?>>Shipped</option>
                      <option value="Delivered" <? if($order_status == 'Delivered'){ echo "selected"; } ?>>Delivered</option>
                      <option value="Cancelled" <? if($order_status == 'Cancelled'){ echo "selected"; } ?>>Cancelled</option>
                      </select><label id="orderstatuslbl<?=$order_id; ?>" class="orderstatuslbl <? if($order_status == "Order Failed"){ echo "Order-failed"; } else{ echo $order_status; } ?>"><?=$order_status; ?></label></td>
                      <td><?=$payment_type; ?></td>
                      <td>
                      <div class="d-flex order-actions">
                      <a href="view-orders.php?id=<?=$order_id ?> " class="btn btn-add btn-sm" ><i class="lni lni-eye"></i></a>
                       <a href="export-invoice.php?id=<?=$order_id ?> " target="_blank"class="btn btn-add btn-sm" ><i class="lni lni-printer"></i></a>
                      <!--  <a href="#" class="" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='list-product.php?act=delete&id=<?=$order_id ?> ' }"><i class="bx bxs-trash"></i></a> -->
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



<script>
function UpdateStatus(val,orderid){
$("#orderstatuslbl"+orderid).html(val);
  $.ajax({
       url: "ajax-updatestatus.php", 
       type: "POST",
     data: "Status="+val+"&OrderId="+orderid,
       success: function(result){

       $("#output").html(result);
  }}); 
}

</script>
<?php

}

include 'template.php';

?>