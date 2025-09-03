
<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');


 if($Submit=='Submit')
{

if($fromDate !='' && $endDate !='')
  {
  
    $subquery2 =" and (date(created_datetime) BETWEEN '".$fromDate."' and '".$endDate."')";
  }}

 $select_product_sales=mysqli_query($conn,"select * from  order_confirmation where 1=1 $subquery2 order by id desc");

 $total=mysqli_num_rows($select_product_sales);


   $sel_tot_payment = mysqli_query($conn,"select COALESCE(sum(total_order_amount),0) as total_amount, COALESCE(sum(product_amount),0) as total_Pro_amount, COALESCE(sum(shipping_amount),0) as total_ship_amount from order_confirmation where 1=1 $subquery2 order by id desc");

   $rpqy1 = mysqli_fetch_array($sel_tot_payment);

   $Total_Payment = $rpqy1['total_amount']; 
    $total_Pro_amount = $rpqy1['total_Pro_amount']; 
     $total_ship_amount = $rpqy1['total_ship_amount']; 
   // echo "select COALESCE(sum(total),0) as total from ordered_products where 1=1 $subquery2 order by id desc";
 
?>  
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
               <div class="breadcrumb-title pe-3">Sales Reports</div>
               <div class="ps-3">
                  <nav aria-label="breadcrumb">
                     <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-0d6f00"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Sales Reports</li>
                     </ol>
                  </nav>
               </div>
               
            </div>



            <form action="#" method="post">
            <div class="row">
            <div class="col-md-4 mb-20">
                  <label class="form-label">From Date</label>
                  <input type='date' class='result form-control' value='<?php if(isset($_POST['fromDate'])) echo $_POST['fromDate']; ?>' name='fromDate'>
                
                </div>
                 <div class="col-md-4 mb-20">
                  <label class="form-label">To Date</label>
                  <input type='date' class='result form-control' value='<?php if(isset($_POST['endDate'])) echo $_POST['endDate']; ?>' name='endDate'>
                
                </div>
                 <div class="col-md-4 mb-20">
                  <label class="form-label"></label><br>
                  <input type="submit" class="btn btn-primary px-5 aling-cent" name="Submit" value="Submit">
                
                </div>
                
<div class="col-md-3 mb-20">

<label>From Date : <? if($fromDate !='') { echo date('d-M-Y ', strtotime($fromDate)); } else { echo "All"; } ?></label>
</div>
<div class="col-md-3 mb-20">
<label>To Date : <? if($endDate !='') { echo date('d-M-Y ', strtotime($endDate)); } else { echo "All"; }?></label>
</div>
</div> <div class="row">
<div class="col-md-3 mb-20">
<label>No of Bills : <?=$total; ?></label>
</div>

<div class="col-md-3 mb-20">
<label>Total Amount : Rs.<?=$total_Pro_amount; ?></label>
</div>
<div class="col-md-3 mb-20">
<label>Shipping Amount : Rs.<?=$total_ship_amount; ?></label>
</div>
<div class="col-md-3 mb-20">
<label>Net Amount : Rs.<?=$Total_Payment; ?></label>
</div>
       
       
     
       
                  </div>
            
            </form>
  <hr/>
            <h6 class="mb-0 text-uppercase">Sales Reports</h6>
            <hr/>
             <?  $select_sales=mysqli_query($conn,"select * from  order_confirmation where 1=1 $subquery2 order by id desc "); 

                        if(mysqli_num_rows($select_sales)>>0){ 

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
                     <table id="example2" class="table table-striped table-bordered" style="width:100%">
                        <thead>

                           <tr>
                              <!-- <th>Date</th> -->
                              <th>Date&time</th>
                             
                              <th>Order Id</th>
                              <th>Product<br>Amount</th>
                              <th>IGST<br>Amount</th>
                              <th>CGST<br>Amount</th>
                              <th>SGCT<br>Amount</th>
                              <th>Discount<br>Amount</th>
                               <th>Shipping<br>Amount</th>
                               <th>Net<br>Amount</th>
                                
                           </tr>
                        </thead>
                        <tbody>
                           <?   
                                 $SNo = 0;
            while($row_sale=mysqli_fetch_array($select_sales))
                                   
                                 { 
                        $SNo = $SNo + 1; 
                        $order_id=$row_sale['id'];
                       
                    $shipping_amount=$row_sale['shipping_amount'];
                    $total_order_amount=$row_sale['total_order_amount'];
                    $product_amount=$row_sale['product_amount'];
                    $product_count=$row_sale['product_count'];
                    $gst_amount=$row_sale['gst_amount'];
                    $discount_amount=$row_sale['discount_amount'];
                    $created_datetime=$row_sale['created_datetime'];
                    $stategst = $gst_amount/2;
                    $Product = $product_amount - $gst_amount;
                           
                                      
                                 ?>
                           <tr>
                              <? /* <td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td> */ ?>
                               <td><?=date('d-m-Y', strtotime($created_datetime))?> <br><?=date('h:i A', strtotime($created_datetime))?></td>
                               <td>LD<?=$order_id; ?></td>
                              <td>Rs.<?=$Product; ?></td>
                              <td>Rs.0</td>
                              <td>RS.<?=round($stategst,2); ?></td>
                              <td>Rs.<?=round($stategst,2); ?></td>
                              <td>Rs.<?=$discount_amount; ?></td>
                              <td>Rs.<?=$shipping_amount; ?></td>
                              <td>Rs.<?=round($total_order_amount,2); ?></td>
                               
                             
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