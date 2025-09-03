<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$sel_orders=mysqli_query($conn,"select * from order_confirmation where id = '$ID'"); 
if(mysqli_num_rows($sel_orders)>>0){ 
$rows_R=mysqli_fetch_array($sel_orders);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
$Order_ID=$rows_R['id'];
}
?>
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">Orders</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-0d6f00"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">View Orders</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
						<div class="col">
										<!-- Button trigger modal -->
										<a href="list-orders.php" class="btn btn-primary">List Orders</a>
										
									</div>
					</div>
				</div>
				
				<h6 class="mb-0 text-uppercase">View Orders</h6>
				<hr/>

        <div class="row row-cols-1 row-cols-lg-2">
            <!-- Free Tier -->
            <div class="col mt-4">
              <div class="card mb-5 mb-lg-0">
                <div class="card-header bg-0d6f00 ">
                  <h5 class="card-title text-white text-center mb-0">Order Details</h5>
                 
                </div>
                <div class="card-body">
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Order Id </label></div><div class="col-md-6"><label> LD<?=$Order_ID; ?></label></div></div></li>
                             <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Order Date & time </label></div><div class="col-md-6"><label>  <?=date('d-m-Y h:i A', strtotime($created_datetime))?></label></div></div></li>
                            <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Payment Type & Status </label></div><div class="col-md-6"><label> <?=$payment_type?>
            -
            <? if($payment_status == '1') { echo 'Paid'; if($payment_datetime != '0000-00-00 00:00:00') { echo ' - '.date('d-m-Y h:i A', strtotime($payment_datetime)); } } else { echo 'Not Paid'; }?></label></div></div></li>
                           <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Order Amount & Products </label></div><div class="col-md-6"><label>₹<?=$total_order_amount?>

            -
            <b>( <?=$product_count?> items)</b></label></div></div></li>
  <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Shipping Amount </label></div><div class="col-md-6"><label>₹<?=$shipping_amount?></label></div></div></li>
                            <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">GST Amount </label></div><div class="col-md-6"><label>₹<?=$gst_amount?></label></div></div></li>
             <? if($coupon_code !=''){ ?> <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Discount Amount </label></div><div class="col-md-6"><label>₹<?=$discount_amount?></label></div></div></li>
                           <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Coupon Code </label></div><div class="col-md-6"><label><?=$coupon_code?></label></div></div></li> <? } ?>
                           <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Order Status </label></div><div class="col-md-6"><label> <?=$order_status; ?> </label></div></div></li>
                           <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Print invoice </label></div><div class="col-md-6"><label> <a href="export-invoice.php?id=<?=$ID ?> " target="_blank"class="btn btn-add btn-sm" ><i class="lni lni-printer"></i></a> </label></div></div></li>
                            <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title"></label></div><div class="col-md-6"><label></label></div></div></li>
                          
                  </ul>
                
                </div>
              </div>
            </div>
            <!-- Plus Tier -->
            <div class="col mt-4">
              <div class="card mb-5 mb-lg-0">
                <div class="card-header bg-0d6f00 ">
                  <h5 class="card-title text-white text-center mb-0">Customer Details</h5>
                  
                </div>
                <div class="card-body">
                  <ul class="list-group list-group-flush">

                     <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-12 text-center"><label class="list-title">Billing Address </label></div></div></li>

                    <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Name </label></div><div class="col-md-6"><label><?=$name.' '.$lname; ?></label></div></div></li>
                             <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Email </label></div><div class="col-md-6"><label><?=$email; ?></label></div></div></li>
                            <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Mobile No </label></div><div class="col-md-6"><label><?=$mobile_no; ?></label></div></div></li>
                           <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Address </label></div><div class="col-md-6"><label><?=$address.','.$city.','.$state; ?> - <?=$pincode?></label></div></div></li>
                           <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Landmark </label></div><div class="col-md-6"><label><?=$landmark;?></label></div></div></li>
                  </ul>
                </div>
              </div>
            </div>            
          </div>
          <div class="row row-cols-1 row-cols-lg-1">
           <div class="col mt-4">
              <div class="card mb-5 mb-lg-0">
                <div class="card-header bg-0d6f00 ">
                  <h5 class="card-title text-white text-center mb-0">Products Details</h5>
               </div>
                <div class="card-body">
                 <div class="">
              <div class="card-body">
                <table class="table mb-0">
                  <thead>
                    <tr>
                      <th scope="col">Product</th>
                      <th scope="col">Sku No</th>
                      <th scope="col">Product Name</th>
                      <th scope="col">Price</th>
                      <th scope="col">Quantity</th>
                     <!--   <th scope="col">GST %</th> -->
                        <th scope="col">Gst Amount</th>
                      <th scope="col">Total</th>
                    </tr>
                  </thead>
                  <tbody>
                    <? $cartinfo=mysqli_query($conn,"select * from ordered_products where order_id = '$ID'"); 
       $totalcart = mysqli_num_rows($cartinfo); 
       $cnt = 0;
                   while($vw_carts=mysqli_fetch_array($cartinfo))
                                   
                                 { 
                                 $cnt = $cnt + 1;
                                  $prid = $vw_carts['product_id'];
                                  $length = $vw_carts['length'];
                                  $height = $vw_carts['height'];
                                  $breadth = $vw_carts['breadth'];
                                  $color = $vw_carts['color'];

                    $q1=mysqli_query($conn,"SELECT * FROM products WHERE id = '$prid' and status = '1' ");
                    $r1=mysqli_fetch_array($q1);

                    $colorcode=mysqli_query($conn,"SELECT color FROM color WHERE color_code = '$color'");
$row_code=mysqli_fetch_array($colorcode);
 $ColorName=$row_code['color'];

                     ?>
                    <tr>
                      <td><img class="img-responsive" src="uploads/<?=$r1['image1'];?>" alt="" width="50px"  /></td>
                      <td><?=$vw_carts['sku_number'];?></td>
                      <td><?=$vw_carts['product_name'];?> - <b><?=$vw_carts['variant'];?></b>
                      <br><label class="color-000 mt-1"><? if($length !=''){ ?>
            Length: <?=$length; } ?>
            <? if($height !=''){ ?>
            | Height: <?=$height; } ?>
            <? if($breadth !=''){ ?>
            |<br> Breadth: <?=$breadth; } ?></label>
           <? if($color !=''){ ?> <br>Color: <label class="btn clr-code-btn pad10" style="background-color:<?=$color; ?>" ></label> <span class="color-000">(<?=$ColorName; ?>)</span>
          <? } ?>  
          </td>
                      <td><?=$vw_carts['product_amount'];?></td>
                      <td><?=$vw_carts['product_quantity'];?></td>
                      <td><?=$vw_carts['product_gst'];?></td>
                      
                      <td>₹<?=$vw_carts['total_amount'];?></td>
                    </tr> <? } ?>
                    <tr>
                    <tr>
    <td colspan="5" style="text-align: right;"><b>Net Total:</b></td>
     <td ><b>₹<?=$total_order_amount?></b></td>
  </tr>
                    </tr>
                    
                  </tbody>
                </table>
              </div>
            </div>
                </div>
              </div>
            </div></div>
<?php
}
include 'template.php';
?>