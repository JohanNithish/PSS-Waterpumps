<?php
function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];

include "image-upload-script.php";

$product_name = addslashes($product_name);
$product_code = addslashes($product_code);
$product_description = addslashes($product_description);
$product_care = addslashes($product_care);
$meta_title = addslashes($meta_title);
$product_size = addslashes($product_size);
$meta_keywords = addslashes($meta_keywords);
$meta_description = addslashes($meta_description);
$short_description = addslashes($short_description);
$product_care = addslashes($product_care);
$tags = addslashes($tags);
$additional_info = addslashes($additional_info);

$price = addslashes($price);
$gst = addslashes($gst);
// $weight = addslashes($weight);

if(isset($_POST['Submit']))
{

if($Submit=='Add')
{ 
$insert_product=mysqli_query($conn,"insert into products set rcategory_id = '$rcategory_id', category_id = '$category_id', subcategory_id = '$subcategory_id', product_name = '$product_name', brand_id = '$brand_id', product_code = '$product_code', product_description = '$product_description', short_description = '$short_description',features = '$features', price = '$price', gst = '$gst', weight_price= '$variant_type_value', tags = '$tags', price_inr = '$price_inr', is_offer_available = '$is_offer_available', offer_price = '$offer_price[0]', is_out_of_stock = '$is_out_of_stock',  additional_info='$additional_info', is_new = '$is_new', is_customized = '$is_customized', is_feature = '$is_feature', attribute = '$Attribute', color_code = '$Color_code', b_selling_price = '$b_selling_price', is_fast_selling = '$is_fast_selling', sorting_order = '$sorting_order', slug_url='$slug_url',  status = '$status', meta_title = '$meta_title', meta_description = '$meta_description', meta_keywords = '$meta_keywords', created_datetime = NOW() $img_subqry ");

$products_id = $conn->insert_id;

$tot_count = 0;



for($i=0; $i<=count($relatedrcategory_id); $i++)
{
if($relatedrcategory_id[$i] !='')
{ 

$tot_count = $tot_count +1;

$RelMenu_name=addslashes($relatedrcategory_id[$i]); 
$RelCategory_name=addslashes($related_category_id[$i]); 
$RelProduct_name=addslashes($related_product_id[$i]); 


$related_InsValues=mysqli_query($conn,"insert into related_product set product_id='$products_id', rcategory_id='$RelMenu_name', category_id = '$RelCategory_name', product_name = '$RelProduct_name'");

}
}

if($insert_product)
{

$msg = 'Product Added Successfully';
 header('Location:list-product.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';

}

}

if($Submit=='Update')
{


$select_product_image=mysqli_query($conn,"select * from  products where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_product_image);

if($path1 !='')
{ 
if($img_rows['image1'] !='')
{

unlink('uploads/'.$img_rows['image1']);
unlink('uploads/'.$img_rows['thumb_image1']);

}
}



if($path5 !='')
{ 
if($img_rows['image5'] !='')
{

unlink('uploads/'.$img_rows['image5']);


}
} 

 

$del_related_product_rows = mysqli_query($conn,"delete from related_product where product_id='$ID'");

$update_product=mysqli_query($conn,"update products set rcategory_id = '$rcategory_id', category_id = '$category_id', subcategory_id = '$subcategory_id', product_name = '$product_name', brand_id = '$brand_id', product_code = '$product_code', product_description = '$product_description', short_description = '$short_description',features = '$features', price = '$price', gst = '$gst', weight_price= '$variant_type_value', tags = '$tags', price_inr = '$price_inr', is_offer_available = '$is_offer_available', offer_price = '$offer_price[0]', is_out_of_stock = '$is_out_of_stock',  additional_info='$additional_info', is_new = '$is_new', is_customized = '$is_customized', is_feature = '$is_feature', attribute = '$Attribute', color_code = '$Color_code', b_selling_price = '$b_selling_price', is_fast_selling = '$is_fast_selling', sorting_order = '$sorting_order', slug_url='$slug_url',  status = '$status', meta_title = '$meta_title', meta_description = '$meta_description', meta_keywords = '$meta_keywords', modified_datetime=NOW() $img_subqry where id='$ID' ");

$LastProductId = $ID;


$tot_count = 0;


for($i=0; $i<=count($relatedrcategory_id); $i++)
{
if($relatedrcategory_id[$i] !='')
{ 

$tot_count = $tot_count +1;

$RelMenu_name=addslashes($relatedrcategory_id[$i]); 
$RelCategory_name=addslashes($related_category_id[$i]); 
$RelProduct_name=addslashes($related_product_id[$i]); 


$related_InsValues=mysqli_query($conn,"insert into related_product set product_id='$LastProductId', rcategory_id='$RelMenu_name', category_id = '$RelCategory_name', product_name = '$RelProduct_name'");

}
}


if($update_product)
{
$msg = 'Product Updated Successfully';
header('Location:list-product.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}

}

}


if($ID !='') {
$select_product_id=mysqli_query($conn,"select * from  products where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_product_id);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

$CategoryId=$rows_R['category_id'];


}

?>
<body onLoad="getcategory('<?=$rcategory_id; ?>');<?  $select_relatedproduct=mysqli_query($conn,"select * from  related_product where product_id='$ID'"); $sno =0; while($row_realsproduct=mysqli_fetch_array($select_relatedproduct)) { $SNo = $SNo + 1;  ?>getrelatedcategory('<?=$row_realsproduct["rcategory_id"]; ?>', <?=$SNo; ?>,'<?=$row_realsproduct["category_id"]; ?>');getrelatedsubcategory('<?=$row_realsproduct["rcategory_id"]; ?>','<?=$row_realsproduct["category_id"]; ?>', <?=$SNo; ?>,'<?=$row_realsproduct["product_name"]; ?>');<? } ?>">

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Products</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">Add Product</li>
</ol>
</nav>
</div>

</div>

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
<div class="col-xl-12 ">

<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">

<h5 class="mb-0 text-uppercase">Menu Info </h5>
<hr/>
</div>
<hr>
<div class="row g-3">
<div class="col-md-4">
<label for="inputFirstName" class="form-label">Select Menu</label>
<select class="form-select" name="rcategory_id" id="rcategory_id"  onChange="getcategory(this.value);" required>
<option selected="">Select Menu</option>
<? 
$sql=mysqli_query($conn,"select * from  category where status = '1' ORDER BY sorting_order asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['category_name']?>" <? if($row['category_name'] == $rcategory_id) { ?>selected<? } ?> ><? echo stripslashes($row['category_name']);?></option>
<?
}
?>  </select>
</div>
<div class="col-md-4">
<label for="inputFirstName" class="form-label">Select Category</label>
<span id="Category_ID" >
<select name="category_id" id="category_id" class="form-control" >
<option value="">Select Category</option>
</select>
</span>
</div>



<div class="col-md-4">
<label for="inputtext" class="form-label">Product Title</label>
<input type="text" class="form-control" id="product_name" name="product_name" placeholder="Product Name" value="<?=$product_name; ?>">
</div>

<div class="col-md-4">
<label for="inputtext" class="form-label">Product URL</label>
<input type="text" class="form-control" id="slug_url" name="slug_url" placeholder="Product URL" value="<?=$slug_url; ?>">
</div>

<div class="col-md-4">
<label for="inputtext" class="form-label">Price</label>
<input type="text" class="form-control" id="price" name="price" placeholder="Price" value="<?=$price; ?>">
</div>
<div class="col-4">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="1" <? if($status =='1' || $status=='' ) { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Active</label>

</div>

<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="0" <? if($status =='0' ) { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Inactive</label>

</div>

</div>

<hr/>
<div class="card-title d-flex align-items-center">

<h5 class="mb-0 text-uppercase">Images </h5>

</div>
<hr>

<div class="col-md-6">
<label for="inputLastName" class="form-label"><span class="color-red">Image size : 600px * 600px. Use only compressed image</span><br>Image 1</label>
<input class="form-control" type="file" id="file1" name="file1" <? if($image1 ==''){ ?>required="" <? } ?>>

<br />
<div id="output1">
<? if($image1 !='') { if(file_exists('uploads/'.$image1)) { $image1 = 'uploads/'.$image1; } else { $image1 = 'uploads/'.$image1; } ?>
<!-- <a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,1)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a> --><br> <img src="<?=$image1?>" style=" max-height:100px;">
<? } ?></div>
</div>

<div class="col-md-6">
<label for="inputLastName" class="form-label"><span class="color-red"> (PDF only)</span> <br>Upload File</label>
<input class="form-control" type="file" id="file5" name="file5">

<br />

<div id="output5">
<? if($image5 !='') { if(file_exists('uploads/'.$thumb_image5)) { $thumb_img_src5 = 'uploads/'.$thumb_image5; } else { $thumb_img_src5 = 'uploads/'.$image4; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,5)"> </a><br> <img src="assets/images/Our/pdf.png" style=" max-height:100px;">
<? } ?>
</div>
</div>
<div class="card-title d-flex align-items-center">

<h5 class="mb-0 text-uppercase">SEO Info </h5>

</div>
<hr>

<div class="col-12">
<label for="inputAddress" class="form-label">Meta Title</label>
<textarea class="form-control" id="inputAddress" placeholder="Meta Title..." rows="3" name="meta_title" ><?=stripslashes($meta_title)?></textarea>
</div>
<div class="col-12">
<label for="inputAddress2" class="form-label">Meta Description</label>
<textarea class="form-control" id="inputAddress2" placeholder="Meta Description..." rows="3" name="meta_description" ><?=stripslashes($meta_description)?></textarea>
</div>
<div class="col-12">
<label for="inputAddress2" class="form-label">Meta Keywords</label>
<textarea class="form-control" id="inputAddress2" placeholder="Meta Keywords 2..." rows="3" name="meta_keywords" ><?=stripslashes($meta_keywords)?></textarea>
</div>

</div>
</div>
</div>

</div>  
<div class="col-xl-12 ">

<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">

<h5 class="mb-0 text-uppercase">Product Description</h5>
<hr/>
</div>
<hr>

<div class="row g-3">


<div class="col-12">
<label for="inputAddress" class="form-label">Description</label>
<textarea id="editor1" name="short_description" ><?=stripslashes($short_description)?></textarea>
</div>

<div class="col-12">
<label for="inputAddress" class="form-label">Features</label>
<textarea id="editor2" name="features" ><?=stripslashes($features)?></textarea>
</div>
<div class="col-12">
<label for="inputAddress" class="form-label">Product Description</label>
<textarea id="editor4" name="product_description" ><?=stripslashes($product_description)?></textarea>
</div>
<div class="col-12">
<label for="inputAddress" class="form-label">Additional Description</label>
<textarea id="editor3" name="additional_info" ><?=stripslashes($additional_info)?></textarea>
</div>

<? if($ID =='') { ?>
<div class="col-xl-12 ">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">
<h5 class="mb-0 text-uppercase">Related Products</h5>
<hr/>
</div>
<hr>
<div id="frm_scentsreal">
<div class="row g-2 mt-10" id="p_scentsreal">
<div class="col-md-3">
<label for="inputtext" class="form-label">Select Menu</label>
<select class="form-select" name="relatedrcategory_id[]" id="related_rcategory1" onChange="getrelatedcategory(this.value,1);" required="">
<option value="" selected="">Select Menu</option>
<? 
$sql=mysqli_query($conn,"select * from  category where status = '1' ORDER BY sorting_order asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['category_name']?>" <? if($row['category_name'] == $rcategory_id) { ?>selected<? } ?> ><? echo stripslashes($row['category_name']);?></option>
<?
}
?>  </select>
</div>
<div class="col-md-3">
<label for="inputFirstName" class="form-label">Select Category</label>
<span id="Related_Category_ID1" >
<select name="related_category_id[]" id="related_category_id1" class="form-control" >
<option value="">Select Category</option>
</select>
</span>
</div>
<div class="col-md-4">
<label for="inputFirstName" class="form-label">Select Product</label>
<span id="Related_Subcategory_ID1" >
<select name="related_product_id[]" id="related_product_id1" class="form-control" >
<option value="">Select Product</option>
</select>
</span>
</div>
<div class="col-md-2">
<label for="inputtext" class="form-label">Action</label>
<button type="button" id="addScntreal" class="btn btn-primary" style="width: 100%">Add </button>
</div>
</div>
</div>
</div>
</div>
</div> <? } else { ?>
  <div class="col-xl-12 ">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">
<h5 class="mb-0 text-uppercase">Related Products</h5>
<hr/>
</div>
<hr>
<div id="frm_scentsreal">
<div class="row g-3 mt-10" >
<div class="col-md-3">
<label for="inputFirstName" class="form-label">Select Menu</label></div>
<div class="col-md-3">
<label for="inputFirstName" class="form-label">Select Category</label></div>
<div class="col-md-4">
<label for="inputFirstName" class="form-label">Select Product</label></div>
<div class="col-md-2">
<label for="inputFirstName" class="form-label">Action</label></div>
</div>
<? $selectRelated_P = mysqli_query($conn, "select * from related_product where product_id='$ID'"); 
$R=0;
while($row_related_p=mysqli_fetch_array($selectRelated_P)) {
$R=$R+1;
$MenuName = $row_related_p['rcategory_id'];
 ?>
<div class="row g-2 mt-10" id="p_scentsreal">
<div class="col-md-3">
<select class="form-select" name="relatedrcategory_id[]" id="related_rcategory<?=$R; ?>"  onChange="getrelatedcategory(this.value,<?=$R; ?>);" required>
<option selected="">Select Menu</option>
<? 
$sql=mysqli_query($conn,"select * from  category where status = '1' ORDER BY sorting_order asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['category_name']?>" <? if($row['category_name'] == $MenuName) { ?>selected<? } ?> ><? echo stripslashes($row['category_name']);?></option>
<?
}
?>  </select>
</div>
<div class="col-md-3">
<span id="Related_Category_ID<?=$R; ?>" >
<select name="related_category_id[]" id="related_category_id<?=$R; ?>" class="form-control" >
<option value="">Select Category</option>
</select>
</span>
</div>
<div class="col-md-4">
<span id="Related_Subcategory_ID<?=$R; ?>" >
<select name="related_product_id[]" id="related_product_id<?=$R; ?>" class="form-control" >
<option value="">Select Product</option>
</select>
</span>
</div>
<? if($R == 1){ ?>
<div class="col-md-2">

<button type="button" id="addScntreal" class="btn btn-primary" style="width: 100%">Add </button>
</div><? } else { ?>
  <div class="col-md-2" id="remScntreal" onclick="removeContreal(this);"><button type="button" class="btn btn-danger " style="width: 100%">Remove</button></div><? } ?>
</div><? } ?>
</div>
</div>
</div>
</div> <? } ?>
<div class="col-12 ">

<input type="submit" name="Submit" class="btn btn-primary px-5 aling-cent" value="<? if($ID !='') {   echo  "Update"; } else echo "Add";?>" >
</div>
</div>
</div>
</div>
</div>
</div>
</form>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js" type="text/javascript"></script>
<script>
var scntDiv = $("#frm_scents");
var i = $("[id=p_scents]").length + 1;

$(function() {
$("#addScnt").click(function() {
if(i >= 2){
var vals = $("[id=p_scents]").length;
}else{
var vals = i;
}
var SKUNo = $("#sku_number"+vals).val();
var VariantType = $("#variant_type"+vals).val();
var Variant = $("#variant"+vals).val();
var PPrice = $("#price_inr"+vals).val();
var OPrice = $("#offer_price"+vals).val();
var DamageCharge = $("#damage_charge"+vals).val();
var Weight = $("#weight"+vals).val();

if(SKUNo !='' && VariantType !='' && Variant !='' && PPrice !='' && OPrice !='' && DamageCharge !='' && Weight){
$(
'<div class="row g-3 mt-10" id="p_scents"><div class="col-md-2"><input type="text" class="form-control tx-md" id="sku_number' +
i +
'" placeholder="" name="sku_number[]" onchange="getsku('+i+',this.value);" /><div id="skucheck'+i+'"></div></div><div class="col-md-1"><select class="form-select" name="variant_type[]" id="variant_type' +
i +
'" onChange="getvariant(this.value,'+i+');" required><option value="">Type</option><option value="Nos" <? if($variant_type == "Nos") { echo "selected"; } ?>>Nos</option><option value="Pack" <? if($variant_type == "Pack") { echo "selected"; } ?>>Pack</option><option value="Set" <? if($variant_type == "Set") { echo "selected"; } ?>>Set</option><option value="Single" <? if($variant_type == "Single") { echo "selected"; } ?>>Single</option><option value="Size" <? if($variant_type == "Size") { echo "selected"; } ?>>Size</option><option value="Kg" <? if($variant_type == "Kg") { echo "selected"; } ?>>Kg</option><option value="Grams" <? if($variant_type == "Grams") { echo "selected"; } ?>>Grams</option><option value="Litre" <? if($variant_type == "Litre") { echo "selected"; } ?>>Litre</option><option value="Box" <? if($variant_type == "Box") { echo "selected"; } ?>>Box</option><option value="ML" <? if($variant_type == "ML") { echo "selected"; } ?>>ML</option></select></div><div class="col-md-1"><span id="VariantType' +
i +
'" ><select name="variant[]" id="variant' +
i +
'" class="form-control" ><option value="">Variant</option></select></span></div><div class="col-md-2"><input type="text" class="form-control tx-sm" id="price_inr' +
i +
'" placeholder="" name="price_inr[]" /></div><div class="col-md-2"><input type="text" class="form-control tx-md" id="offer_price' +
i +
'" placeholder="" name="offer_price[]" /></div><div class="col-md-1"><input type="text" class="form-control tx-md" id="damage_charge' +
i +
'" placeholder="" name="damage_charge[]" /></div><div class="col-md-1"><input type="text" class="form-control tx-md" id="weight' +
i +
'" placeholder="" name="weight[]" /></div><div class="col-md-1"><div class="form-check "><input type="hidden" name="isouts[]" id="outs' +
i +
'" value="0"><input class="form-check-input m-0" type="checkbox" name="Vis_out_of_stock[]" id="checkss' +
i +
'" value="1" onclick="getcheck('+i+');"></div></div><div class="col-md-1" id="remScnt" onclick="removeCont(this);"><button type="button" class="btn btn-danger " style="width: 100%">-</button></div></div>'
).appendTo(scntDiv);
i++;
return false;
}
});
});


var scntDivreal = $("#frm_scentsreal");
var j = $("[id=p_scentsreal]").length + 1;
$(function() {
$("#addScntreal").click(function() {
if(j <= 6){
$(
'<div class="row g-3 mt-10" id="p_scentsreal"><div class="col-md-3"><select class="form-select" name="relatedrcategory_id[]" id="related_rcategory'+j+'" onChange="getrelatedcategory(this.value,'+j+');" required><option  selected="">Select Menu</option><? $sql=mysqli_query($conn,"select * from  category where status = '1' ORDER BY sorting_order asc"); while($row=mysqli_fetch_array($sql)){ ?><option value="<?=$row['category_name']?>"  ><? echo stripslashes($row['category_name']);?></option><? } ?></select></div><div class="col-md-3"><span id="Related_Category_ID'+j+'" ><select name="related_category_id[]" id="related_category_id'+j+'" class="form-control" ><option value="">Select Category</option></select></span></div><div class="col-md-4"><span id="Related_Subcategory_ID'+j+'" ><select name="related_product_id[]" id="related_product_id'+j+'" class="form-control" ><option value="">Select Product</option></select></span></div><div class="col-md-2" id="remScntreal" onclick="removeContreal(this);"><button type="button" class="btn btn-danger " style="width: 100%">Remove</button></div></div>'
).appendTo(scntDivreal);

j++;
}
return false;
});
});

function removeContreal(_this) {
if (j > 1) {
$(_this).parent().remove();
j--;
}
}

function removeCont(_this) {
if (i > 1) {
$(_this).parent().remove();
i--;
}
}

function fun(val) {

var amount =   $("#amount").val();


}
</script>           


<script type="text/javascript" src="assets/js/editor.js"></script>
       
<script src="https:////cdn.ckeditor.com/4.8.0/full-all/ckeditor.js"></script>
  
    <script>

CKEDITOR.replace( 'editor');
  minHeight: '800px'
    </script>

     <script>

CKEDITOR.replace( 'editor1');

    </script>
     <script>

CKEDITOR.replace( 'editor2');

    </script>
 <script>

CKEDITOR.replace( 'editor3');

    </script>
     <script>

CKEDITOR.replace( 'editor4');

    </script>
<script type="text/javascript">
function getXMLHTTP() {
var xmlhttp=false;
try{
xmlhttp=new XMLHttpRequest();
}
catch(e) {     
try{        
xmlhttp= new ActiveXObject("Microsoft.XMLHTTP");
}
catch(e){
try{
xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");
}
catch(e1){
xmlhttp=false;
}
}
}

return xmlhttp;
}

function getrelatedcategory(rcategory_id,cnt,catid) {   

var strURL="fetch-related-category.php?cnt="+cnt+"&rcategory_id="+rcategory_id+"&callsubcatfunction=1&category_id="+catid;

var req = getXMLHTTP();

if (req) {

req.onreadystatechange = function() {
if (req.readyState == 4) {
// only if "OK"
if (req.status == 200) {            
document.getElementById('Related_Category_ID'+cnt).innerHTML=req.responseText;    

} else {
alert("There was a problem while using XMLHTTP:\n" + req.statusText);
}
}       
}     
req.open("GET", strURL, true);
req.send(null);
}   
}

function getrelatedsubcategory(rcategory_id, category_id,cnt,subcateid) {    

var strURL="fetch-related-subcategory.php?cnt="+cnt+"&rcategory_id="+rcategory_id+"&category_id="+category_id+"&subcategory_id="+subcateid;

var req = getXMLHTTP();

if (req) {

req.onreadystatechange = function() {
if (req.readyState == 4) {
// only if "OK"
if (req.status == 200) {            
document.getElementById('Related_Subcategory_ID'+cnt).innerHTML=req.responseText;   

} else {
alert("There was a problem while using XMLHTTP:\n" + req.statusText);
}
}       
}     
req.open("GET", strURL, true);
req.send(null);
}   
}
function getcategory(rcategory_id) {   
// alert(rcategory_id);
var strURL="fetch-category.php?rcategory_id="+rcategory_id+"&callsubcatfunction=1&category_id=<?=$CategoryId?>";

var req = getXMLHTTP();

if (req) {

req.onreadystatechange = function() {
if (req.readyState == 4) {
// only if "OK"
if (req.status == 200) {            
document.getElementById('Category_ID').innerHTML=req.responseText;    

} else {
alert("There was a problem while using XMLHTTP:\n" + req.statusText);
}
}       
}     
req.open("GET", strURL, true);
req.send(null);
}   
}

function getsubcategory(rcategory_id, category_id) {    
//alert(rcategory_id);
var strURL="fetch-subcategory.php?rcategory_id="+rcategory_id+"&category_id="+category_id+"&subcategory_id=<?=$subcategory_id?>";

var req = getXMLHTTP();

if (req) {

req.onreadystatechange = function() {
if (req.readyState == 4) {
// only if "OK"
if (req.status == 200) {            
document.getElementById('Subcategory_ID').innerHTML=req.responseText;   

} else {
alert("There was a problem while using XMLHTTP:\n" + req.statusText);
}
}       
}     
req.open("GET", strURL, true);
req.send(null);
}   
}

function getvariant(variant_type,id,variant) {   


var strURL="fetch-variant.php?variant_type="+variant_type+"&id="+id+"&callsubcatfunction=1&variant="+variant+"";

var req = getXMLHTTP();

if (req) {

req.onreadystatechange = function() {
if (req.readyState == 4) {
// only if "OK"
if (req.status == 200) {            
document.getElementById('VariantType'+id).innerHTML=req.responseText;    

} else {
alert("There was a problem while using XMLHTTP:\n" + req.statusText);
}
}       
}     
req.open("GET", strURL, true);
req.send(null);
}   
}
function imagedelete(id,value) {

if(confirm('Are you sure want to delete this image?')) {
$.ajax({
url: "ajax-image-delete.php", 
type: "POST",
data: "product_id="+id+"&imagetype="+value,
success: function(result){

$("#output"+value).html(result);
}}); 
}
}

function getsku(id,value) {

$.ajax({
url: "fetch-sku.php", 
type: "POST",
data: "cnt="+id+"&value="+value,
success: function(result){
	if(result >=1){
$("#skucheck"+id).html('<label for="inputtext" class="form-label"  style="margin-top: 10px;font-size: 12px;color:red; ">sku no already available</label>');
var sku_number =   $("#sku_number"+id).val('');
	}else{
	$("#skucheck"+id).html('');	
	}
}}); 
}

function getcheck(id)
{
if($("#checkss"+id).is(':checked'))
{
$("#outs"+id).val(1);
}else{
$("#outs"+id).val(0);	
}
}

</script>


<?php

}

include 'template.php';

?>