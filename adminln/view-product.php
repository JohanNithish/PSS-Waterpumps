<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];

$sel_product=mysqli_query($conn,"select * from products where id = '$ID'"); 
if(mysqli_num_rows($sel_product)>>0){ 
$rows_R=mysqli_fetch_array($sel_product);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

$Product_ID=$rows_R['id'];

if($is_out_of_stock == 1){ $IsOut =  "Yes"; }else{ $IsOut =  "No"; }
if($is_new == 1){ $IsNew =  "Yes"; }else{ $IsNew =  "No"; }
if($is_feature == 1){ $IsFeature =  "Yes"; }else{ $IsFeature =  "No"; }
if($is_fast_selling == 1){ $IsFast =  "Yes"; }else{ $IsFast =  "No"; }
}

?>
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">Product</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-0d6f00"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">View Product</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
						<div class="col">
										<!-- Button trigger modal -->
										<a href="add-product.php" class="btn btn-primary">Add Product</a>
										
									</div>
					</div>
				</div>
				
				<h6 class="mb-0 text-uppercase">View Product</h6>
				<hr/>

        <div class="row row-cols-1 row-cols-lg-2">
            <!-- Free Tier -->
            <div class="col mt-4">
              <div class="card mb-5 mb-lg-0">
                <div class="card-header bg-0d6f00 py-3 striptitle">
                  <h5 class="card-title text-white mb-0 text-uppercase text-center" style="text-transform: none !important;">Menu Details</h5>
                 
                </div>
                <div class="card-body">
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Menu Name </label></div><div class="col-md-6"><label> <?=$rcategory_id; ?></label></div></div></li>
                             <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Category Name </label></div><div class="col-md-6"><label> <?=$category_id; ?></label></div></div></li>
                            <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Is New </label></div><div class="col-md-6"><label> <?=$IsOut; ?></label></div></div></li>
                           <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Deal of the Day </label></div><div class="col-md-6"><label> <?=$IsFeature; ?></label></div></div></li>
                           <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Is Fast Selling </label></div><div class="col-md-6"><label> <?=$IsFast; ?></label></div></div></li>
                           <? if($image4 !=''){ ?>  <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title"></label></div><div class="col-md-6"><label> </label></div></div></li>  <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title"></label></div><div class="col-md-6"><label> </label></div></div></li><? } ?>
                           
                    
                  </ul>
                
                </div>
              </div>
            </div>
            <!-- Plus Tier -->
            <div class="col mt-4">
              <div class="card mb-5 mb-lg-0">
               <div class="card-header bg-0d6f00 py-3 striptitle">
                  <h5 class="card-title mb-0 text-white text-uppercase text-center" style="text-transform: none !important;">Images</h5>
                 
                </div>
                <div class="card-body">
                  <ul class="list-group list-group-flush">
                   <? if($image1 !=''){ ?> <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Image 1 </label></div><div class="col-md-6"><img src="uploads/<?=$image1?>" class="maxheight50"></div></div></li><? } ?>
                           <? if($image2 !=''){ ?> <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Image 2 </label></div><div class="col-md-6"><img src="uploads/<?=$image2?>" class="maxheight50"></div></div></li><? } ?>
                           <? if($image3 !=''){ ?> <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Image 3 </label></div><div class="col-md-6"><img src="uploads/<?=$image3?>" class="maxheight50"></div></div></li><? } ?>
                           <? if($image4 !=''){ ?> <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Image 4 </label></div><div class="col-md-6"><img src="uploads/<?=$image4?>" class="maxheight50"></div></div></li><? } ?>

                  </ul>
                 
                </div>
              </div>
            </div>

            <div class="col mt-4">
              <div class="card mb-5 mb-lg-0">
                <div class="card-header bg-0d6f00 py-3 striptitle">
                  <h5 class="card-title mb-0 text-white text-uppercase text-center" style="text-transform: none !important;">Product Details</h5>
                 
                </div>
                <div class="card-body">
                  <ul class="list-group list-group-flush">
                    <? if($product_name !=''){ ?> <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Product Title </label></div><div class="col-md-6"><label> <?=$product_name; ?></label></div></div></li> <? } ?>
                           <? if($product_code !=''){ ?> <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Product Code </label></div><div class="col-md-6"><label> <?=$product_code; ?></label></div></div></li> <? } ?>
                            <? if($brand_id !=''){ ?> <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Brand Name </label></div><div class="col-md-6"><label> <?=$brand_id; ?></label></div></div></li> <? } ?>
                           <? if($slug_url !=''){ ?> <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Product URL </label></div><div class="col-md-6"><label> <?=$slug_url; ?></label></div></div></li> <? } ?>
                            <? if($attribute !=''){ ?> <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Attribute </label></div><div class="col-md-6"><label> <?=$attribute; ?></label></div></div></li> <? } ?>
                           <? if($weight !=''){ ?> <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Weight </label></div><div class="col-md-6"><label> <?=$weight; ?></label></div></div></li> <? } ?>
                           <? if($tax !=''){ ?> <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Tax </label></div><div class="col-md-6"><label> <?=$tax; ?></label></div></div></li> <? } ?>
                            <? if($damage_charge !=''){ ?> <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Damage Proff Charge </label></div><div class="col-md-6"><label> <?=$damage_charge; ?></label></div></div></li> <? } ?>
                            <? if($tags !=''){ ?> <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Tags </label></div><div class="col-md-6"><label> <?=$tags; ?></label></div></div></li> <? } ?>
                                                
                  </ul>
                
                </div>
              </div>
            </div></div>
<div class="row row-cols-1 row-cols-lg-1">
            <div class="col mt-4">
              <div class="card mb-5 mb-lg-0">
                <div class="card-header bg-0d6f00 py-3 striptitle">
                  <h5 class="card-title mb-0 text-white text-uppercase text-center" style="text-transform: none !important;">Product Variant & Price</h5>
                 
                </div>
                <div class="card-body">
                <table class="table mb-0">
                  <thead>
                    <tr>
                      <th scope="col">SKU Number</th>
                      <th scope="col">Type</th>
                      <th scope="col">Variant</th>
                      <th scope="col">Product Price</th>
                      <th scope="col">Offer Price</th>
                       <th scope="col">Damage</th>
                        <th scope="col">Weight(kg)</th>
                    </tr>
                  </thead>
                  <tbody>
                    <? /*
    if($weight_price!='')
        {
          $weight_price_arr = explode("|", $weight_price);
          if(count($weight_price_arr) > 0)
          {
            for($i = 0; $i < count($weight_price_arr); $i++)
            {
              $weight_price_deatils_arr = explode("~", $weight_price_arr[$i]);
              $addmore_value = count($weight_price_arr)-1; */
              ?>
              <? $selectproductvariant = mysqli_query($conn, "select * from product_variant where product_id='$ID'"); 
$j=0;
while($row_productvariant=mysqli_fetch_array($selectproductvariant)) {
$j=$j+1;

 ?>
              <tr><td><?=$row_productvariant['sku_number']; ?></td><td><?=$row_productvariant['variant_type']; ?></td>
              <td><?=$row_productvariant['variant_name']; ?></td>
            <td>Rs.<?=$row_productvariant['product_price']; ?></td>
          <td>Rs.<?=$row_productvariant['offer_price']; ?></td><td><?=$row_productvariant['damage_charge']; ?></td><td><?=$row_productvariant['weight']; ?></td></tr><?  } ?>
               
                   
                   
                  </tbody>
                </table>
              </div>
              </div>
            </div></div>

 <div class="row row-cols-1 row-cols-lg-2">
            <!-- Pro Tier -->
            <div class="col mt-4">
              <div class="card mb-5 mb-lg-0">
                <div class="card-header bg-0d6f00 py-3 striptitle">
                  <h5 class="card-title mb-0 text-white text-uppercase text-center" style="text-transform: none !important;">Product Description</h5>
                 
                </div>
                <div class="card-body">
                  <ul class="list-group list-group-flush">
                    <? if($additional_info !=''){ ?> <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Additional Information </label></div><div class="col-md-6"><label> <?=$additional_info; ?></label></div></div></li> <? } ?>
                             <? if($short_description !=''){ ?> <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Short Description </label></div><div class="col-md-6"><label> <?=$short_description; ?></label></div></div></li> <? } ?>
                             <? if($product_description !=''){ ?> <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Long Description </label></div><div class="col-md-6"><label> <?=$product_description; ?></label></div></div></li> <? } ?>
                           
                  </ul>
                
                </div>
              </div>
            </div>
             <div class="col mt-4">
              <div class="card mb-5 mb-lg-0">
                 <div class="card-header bg-0d6f00 py-3 striptitle">
                  <h5 class="card-title mb-0 text-white text-uppercase text-center" style="text-transform: none !important;">SEO Details</h5>
                 
                </div>
                <div class="card-body">
                  <ul class="list-group list-group-flush">
                    <? if($meta_title !=''){ ?> <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Meta Title </label></div><div class="col-md-6"><label> <?=$meta_title; ?></label></div></div></li> <? } ?>
                             <? if($meta_description !=''){ ?> <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Meta Description </label></div><div class="col-md-6"><label> <?=$meta_description; ?></label></div></div></li> <? } ?>
                             <? if($meta_keywords !=''){ ?> <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Meta Keywords </label></div><div class="col-md-6"><label> <?=$meta_keywords; ?></label></div></div></li> <? } ?>
                           
                  </ul>
                
                </div>
              </div>
            </div>
          </div>
	

<?php

}

include 'template.php';

?>