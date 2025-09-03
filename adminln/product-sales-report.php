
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

 $select_product_sales=mysqli_query($conn,"select * from  ordered_products where 1=1 $subquery2 order by id desc");

 $total=mysqli_num_rows($select_product_sales);


   $sel_tot_payment = mysqli_query($conn,"select COALESCE(sum(total_amount),0) as total_amount from ordered_products where 1=1 $subquery2 order by id desc");

   $rpqy1 = mysqli_fetch_array($sel_tot_payment);

   $Total_Payment = $rpqy1['total_amount']; 
   // echo "select COALESCE(sum(total),0) as total from ordered_products where 1=1 $subquery2 order by id desc";
 
?>  
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
               <div class="breadcrumb-title pe-3">Product Sales Reports</div>
               <div class="ps-3">
                  <nav aria-label="breadcrumb">
                     <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-0d6f00"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Product Sales Reports</li>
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

<div class="col-md-3 mb-20">
<label>Total Rows : <?=$total; ?></label>
</div>

<div class="col-md-3 mb-20">
<label>Total Amount : <?=$Total_Payment; ?></label>
</div>
       
       
     
       
                  </div>
            
            </form>
  <hr/>
            <h6 class="mb-0 text-uppercase">Product Sales Reports</h6>
            <hr/>
             <?  $select_product_sales=mysqli_query($conn,"select * from  ordered_products where 1=1 $subquery2 order by id desc "); 

                        if(mysqli_num_rows($select_product_sales)>>0){ 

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
                             <th>Order<br>ID</th>
                              <th>Customer<br>Name</th>
                              <th>Sku<br>Number</th>
                               <th>Product<br>Name</th>
                               <th>Variant</th>
                                <th>Product<br>Quantity</th>
                                <th>Product <br>Amount</th>
                                <th>Total<br>Amount</th>
                             
                              
                           </tr>
                        </thead>
                        <tbody>
                           <?   
                                 $SNo = 0;
            while($row_product_sale=mysqli_fetch_array($select_product_sales))
                                   
                                 { 
                        $SNo = $SNo + 1; 
                        $product_sale_id=$row_product_sale['id'];
                        $order_id=$row_product_sale['order_id']; 
                        $product_name=$row_product_sale['product_name'];
                        $sku_number=$row_product_sale['sku_number'];
                        $variant=$row_product_sale['variant'];
                        $product_amount=$row_product_sale['product_amount'];
                        $total_amount=$row_product_sale['total_amount'];
                        $product_quantity=$row_product_sale['product_quantity'];
                        $created_datetime=$row_product_sale['created_datetime'];
                                
                           $select_cust=mysqli_query($conn,"select * from  order_confirmation where id='$order_id' ");
                                 $row_cust=mysqli_fetch_array($select_cust);
                               
                                 $name =stripslashes($row_cust['name']);
                                      
                                 ?>
                           <tr>
                              <? /* <td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td> */ ?>
                               <td><?=date('d-m-Y', strtotime($created_datetime))?> <br><?=date('h:i A', strtotime($created_datetime))?></td>
                                <td>LD<?=$order_id; ?></td>
                               <td><?=$name; ?></td>
                              <td><?=$sku_number; ?></td>
                              <td><?=$product_name; ?></td>
                              <td><?=$variant; ?></td>
                               <td><?=$product_quantity; ?></td>
                               <td><?=$product_amount; ?></td>
                               <td><?=$total_amount; ?></td>
                             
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