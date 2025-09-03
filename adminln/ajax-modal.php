<?
extract($_REQUEST);
include 'dilg/cnt/join.php';

$ID = $_POST['id'];

if($_POST['act']=='menu' || $_POST['act']=='category') 
{ 

if($_POST['act']=='menu') 
{ 

if($ID !='0') {
$select_product_id=mysqli_query($conn,"select * from  category where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_product_id);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

}

}

if($_POST['act']=='category') 
{ 

if($ID !='0') {
$select_cat_id=mysqli_query($conn,"select * from  subcategory where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_cat_id);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

}

}

?>


<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<? if($_POST['act']=='category') { ?><div class="col-md-6">
<label for="inputMenu" class="form-label">Main Menu</label>
<div class="mb-3">

<select class="form-select" name="rcategory_id" id="rcategory_id"  onChange="getcat_id(this.value);" required>
<option selected="">Select Menu</option>
<? 
$sql=mysqli_query($conn,"select * from  category where status = '1' ORDER BY sorting_order asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['category_name']?>" <? if($row['category_name'] == $rcategory_id) { ?>selected<? } ?> ><? echo stripslashes($row['category_name']);?></option>
<?
}
?>
</select>
</div>
</div> <? } ?>
<div class="col-md-6">
<label for="inputMenu" class="form-label"><? if($_POST['act']=='menu') {echo "Main Menu"; } else { echo "Category Name"; } ?></label>
<input type="text" class="form-control" id="category_name" name="category_name" value="<?=$category_name; ?>" placeholder="Menu" required>
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Menu" required>
</div>



<div class="col-md-6">
<label for="inputLastName" class="form-label">Image</label>

<input class="form-control" type="file" id="formFile" name="image">
<span style="font-size:14px; color:#FF0000">(Kindly choose image dimension 1400px * 450px)</span>
<? if($image_upath !='') { if(file_exists('uploads/category-images/400-'.$image_upath)) { $thumb_img_src1 = 'uploads/category-images/400-'.$image_upath; } else { $thumb_img_src1 = 'uploads/category-images/'.$image_upath; } ?>
<img src="<?=$thumb_img_src1?>" style="max-height:100px;max-width:100px;">
<? } ?>
</div>


<div class="col-6">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Active</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="0" <? if($status =='0') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Inactive</label>

</div>

</div>
<div class="col-12">

<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>
<? } ?>


<?
if($_POST['act']=='subcategory') 
{ 

if($ID !='0') {
$select_subcat_id=mysqli_query($conn,"select * from  subcategory where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_subcat_id);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;
$CategoryId=$rows_R['category_id'];

}

?>

<form action="#" method="post" class="row g-3" enctype="multipart/form-data">

<div class="col-md-6">
<label for="inputMenu" class="form-label">Main Menu</label>
<div class="mb-3">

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
</div>
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Menu" required>

<input type="hidden" class="form-control"  id="RCatesId" name="RCatesId" value="<?=$rcategory_id; ?>" placeholder="Menu" required>


<input type="hidden" class="form-control"  id="RSubCatesId" name="RSubCatesId" value="<?=$category_id; ?>" placeholder="Menu" required>

<div class="col-md-6">
<label for="inputFirstName" class="form-label">Select Category</label>
<span id="Category_ID" >
<select name="category_id" id="category_id" class="form-control" >
<option value="">Select Category</option>
</select>
</span>
</div>

<div class="col-md-6">
<label for="inputMenu" class="form-label">Sub Category</label>
<input type="text" class="form-control" id="category_name" name="category_name" value="<?=$category_name; ?>" placeholder="Menu" required>
</div>

<div class="col-6">
<label for="inputAddress" class="form-label">Description</label>
<textarea class="form-control" id="inputAddress" placeholder="Description..." rows="2" name="sub_description"><?=$sub_description; ?></textarea>
</div>

<div class="col-6">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Active</label>

</div>

<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="0" <? if($status =='0') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Inactive</label>

</div>

</div>
<div class="col-12">

<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } ?>

<?
if($_POST['act']=='brand' || $_POST['act']=='tag') 
{ 

if($_POST['act']=='brand') 
{ 
if($ID !='0') {
$select_brand=mysqli_query($conn,"select * from  brand where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_brand);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}
}

if($_POST['act']=='tag') 
{ 
if($ID !='0') {
$select_tag=mysqli_query($conn,"select * from tag where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_tag);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}
}

?>

<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<? if($_POST['act']=='brand') { ?>
<div class="col-md-6">
<label for="inputMenu" class="form-label">Brand Name</label>
<input type="text" class="form-control" id="brand_name" name="brand_name" value="<?=$brand_name; ?>" placeholder="Menu" required>

</div><? } ?>
<? if($_POST['act']=='tag') { ?>
<div class="col-md-6">
<label for="inputMenu" class="form-label">Tag Name</label>
<input type="text" class="form-control" id="tag_name" name="tag_name" value="<?=$tag_name; ?>" placeholder="Tag Name" required>

</div><? } ?>

<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Menu" required>
<div class="col-md-6">
<label for="inputLastName" class="form-label">Image</label>

<input class="form-control" type="file" id="formFile" name="image">
<span style="font-size:14px; color:#FF0000">(Kindly choose image dimension 600px * 600px)</span>
<? if($image_upath !='') { if(file_exists('uploads/brand-images/400-'.$image_upath)) { $thumb_img_src1 = 'uploads/brand-images/400-'.$image_upath; } else { $thumb_img_src1 = 'uploads/brand-images/'.$image_upath; } ?>
<img src="<?=$thumb_img_src1?>" style="max-height:100px;max-width:100px;">
<? } ?>
</div>


<div class="col-6">
<label for="inputAddress" class="form-label">Description</label>
<textarea class="form-control" id="inputAddress" placeholder="Description..." rows="2" name="description"><?=$description; ?></textarea>
</div>

<div class="col-6">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Active</label>

</div>

<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="0" <? if($status =='0') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Inactive</label>

</div>

</div>
<div class="col-12">

<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } ?>

<?
if($_POST['act']=='variant') 
{ 

if($ID !='0') {
$select_variant=mysqli_query($conn,"select * from variant where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_variant);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}

?>

<form action="#" method="post" class="row g-3" enctype="multipart/form-data">

<div class="col-md-6">
<label for="inputLastName" class="form-label">Type</label>
<select class="form-select" name="variant_type" id="variant_type" required>
<option value="">Select Type</option>
<option value="Nos" <? if($variant_type == "Nos") { echo "selected"; } ?>>Nos</option>
<option value="Pack" <? if($variant_type == "Pack") { echo "selected"; } ?>>Pack</option>
<option value="Set" <? if($variant_type == "Set") { echo "selected"; } ?>>Set</option>
<option value="Single" <? if($variant_type == "Single") { echo "selected"; } ?>>Single</option>
<option value="Size" <? if($variant_type == "Size") { echo "selected"; } ?>>Size</option>
<option value="Kg" <? if($variant_type == "Kg") { echo "selected"; } ?>>Kg</option>
<option value="Grams" <? if($variant_type == "Grams") { echo "selected"; } ?>>Grams</option>
<option value="Litre" <? if($variant_type == "Litre") { echo "selected"; } ?>>Litre</option>
<option value="Box" <? if($variant_type == "Box") { echo "selected"; } ?>>Box</option>
<option value="Ml" <? if($variant_type == "Ml") { echo "selected"; } ?>>Ml</option>
</select>
</div>
<div class="col-md-6">
<label for="inputMenu" class="form-label">Variant Value</label>
<input type="text" class="form-control" id="variant" name="variant" value="<?=$variant; ?>" placeholder="Value" required>
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Menu" required>
</div>


<div class="col-6">
<label for="inputAddress" class="form-label">Description</label>
<textarea class="form-control" id="inputAddress" placeholder="Description..." rows="2" name="description"><?=$description; ?></textarea>
</div>

<div class="col-6">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Active</label>

</div>

<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="0" <? if($status =='0') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Inactive</label>

</div>

</div>
<div class="col-12">

<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } ?>

<?
if($_POST['act']=='banner') 
{ 

if($ID !='0') {
$select_variant=mysqli_query($conn,"select * from banner where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_variant);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}

?>

<form action="#" method="post" class="row g-3" enctype="multipart/form-data">


<div class="col-md-6">
<label for="inputMenu" class="form-label">Url</label>
<input type="text" class="form-control" id="url" name="url" value="<?=$url; ?>" placeholder="Value" required>
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Menu" required>
</div>
<div class="col-md-6">
<label for="inputMenu" class="form-label">Priority</label>
<input type="text" class="form-control" id="sorting_order" name="sorting_order" value="<?=$sorting_order; ?>" placeholder="Value" required>

</div>

<div class="col-md-6">
<label for="inputLastName" class="form-label">Image</label>

<input class="form-control" type="file" id="formFile" name="image">
<span style="font-size:14px; color:#FF0000">(Kindly choose image dimension 1600px * 300px)</span>
<? if($image_upath !='') { if(file_exists('uploads/banner-images/400-'.$image_upath)) { $thumb_img_src1 = 'uploads/banner-images/400-'.$image_upath; } else { $thumb_img_src1 = 'uploads/banner-images/'.$image_upath; } ?>
<img src="<?=$thumb_img_src1?>" style="max-height:100px;max-width:100px;">
<? } ?>
</div>


<div class="col-6">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Active</label>

</div>

<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="0" <? if($status =='0') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Inactive</label>

</div>

</div>
<div class="col-12">

<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } ?>

<?
if($_POST['act']=='shipping') 
{ 


if($ID !='0') {
$select_shipping=mysqli_query($conn,"select * from shipping_cost where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_shipping);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}

?>

<form action="#" method="post" class="row g-3" enctype="multipart/form-data">


<div class="col-md-6">
<label for="inputMenu" class="form-label">Pincode</label>
<input type="text" class="form-control" id="pincode" name="pincode" value="<?=$pincode; ?>" placeholder="Pincode" required>
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Menu" required>
</div>

<div class="col-md-6">
<label for="inputMenu" class="form-label">Area</label>
<input type="text" class="form-control" id="area" name="area" value="<?=$area; ?>" placeholder="Area" required>

</div>
<div class="col-md-6">
<label for="inputMenu" class="form-label">Shipping Amount</label>
<input type="text" class="form-control" id="shipping_amount" name="shipping_amount" value="<?=$shipping_amount; ?>" placeholder="Price" required>

</div>
<div class="col-6">
<label for="inputAddress" class="form-label">Notes</label>
<textarea class="form-control" id="inputAddress" placeholder="Notes..." rows="2" name="notes"><?=$notes; ?></textarea>
</div>


<div class="col-6">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Active</label>

</div>

<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="0" <? if($status =='0') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Inactive</label>

</div>

</div>
<div class="col-12">

<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } if($_POST['act']=='pincode') 
{ 



if($ID !='0') {
$select_pincode=mysqli_query($conn,"select * from pincode where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_pincode);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}

?>

<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
	<div class="col-md-3">
<label for="inputMenu" class="form-label">Location Type</label>
<select class="form-select" name="location_type" id="location_type"  required>
<option value="">Select Location Type</option>
<option value="A" <? if($location_type == 'A'){ echo "selected"; } ?>>< 5Kms</option>
<option value="B" <? if($location_type == 'B'){ echo "selected"; } ?>>5 - 10Kms</option>
<option value="C" <? if($location_type == 'C'){ echo "selected"; } ?>>> 10 Kms - Inside Chennai</option>
<option value="D" <? if($location_type == 'D'){ echo "selected"; } ?>>Out Station</option>

</select>
</div>
<div class="col-md-3">
<label for="inputMenu" class="form-label">Pincode</label>
<input type="text" class="form-control" id="pincode" name="pincode" value="<?=$pincode; ?>" placeholder="Pincode" required>
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Menu" required>
</div>
<div class="col-md-3">
<label for="inputMenu" class="form-label">Area</label>
<input type="text" class="form-control" id="area" name="area" value="<?=$area; ?>" placeholder="Area" required>
</div>

<div class="col-12">

<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } if($_POST['act']=='limit') 
{ 

if($ID !='0') {
$select_shiplimit=mysqli_query($conn,"select * from shipping_limit where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_shiplimit);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}

?>

<form action="#" method="post" class="row g-3" enctype="multipart/form-data">

<div class="col-md-12">
<label for="inputMenu" class="form-label"><b><?=$type; ?></b></label>
<input type="hidden" class="form-control" id="type" name="type" value="<?=$type; ?>" placeholder="Type" required>
</div>
<div class="col-md-6">
<label for="inputMenu" class="form-label">Min Amount</label>
<input type="text" class="form-control" id="min_amount" name="min_amount" value="<?=$min_amount; ?>" placeholder="Min Amount" required>
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Menu" required>
</div>
<div class="col-md-6">
<label for="inputMenu" class="form-label">Max Amount</label>
<input type="text" class="form-control" id="max_amount" name="max_amount" value="<?=$max_amount; ?>" placeholder="Max Amount" required>
</div>

<div class="col-12">

<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } if($_POST['act']=='color') 
{ 
if($ID !='0') {
$select_color=mysqli_query($conn,"select * from color where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_color);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}else{
	$color_code = '#000000';
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="col-md-4">
<label for="inputMenu" class="form-label">Select Color</label>
<input type="color" class="form-control" id="colorChange" name="color_code" value="<?=$color_code; ?>" placeholder="Color Name" required style="height: 40px;" >
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Menu" required>
</div>
<div class="col-md-4">
<label for="inputMenu" class="form-label">Color Code</label>
<input type="readonly" class="form-control" id="color-code" value="<?=$color_code; ?>" required readonly>
</div>
<div class="col-md-4">
<label for="inputMenu" class="form-label">Color Name</label>
<input type="text" class="form-control" id="color" name="color" value="<?=$color; ?>" placeholder="Color Name" required >
</div>
<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>
<script>
 $('#colorChange').change(function(){
 	colors = $("#colorChange").val();
     $("#color-code").val(colors);
    });
</script>
<? } ?>


