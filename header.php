<?
$Pagename=basename($_SERVER['PHP_SELF']); 
if($Pagename == 'product-details.php')
{
$page_url = get_absolute_directory_path();
}
else{
$page_url="";
}
// ob_start();
// ob_clean();
// include 'adminln/dilg/cnt/join.php';
// extract($_REQUEST);
// include "global-values.php";
// include "global-functions.php";  
?>

<div class="header_absolute header_under_slider ds">
<header class="page_header ds bs c-my-10">
<div class="container-fluid">
<div class="row align-items-center">
<div class="col-xl-2 col-6 text-left">
<a href="<?= $page_url; ?>index.php" class="logo" aria-label="point sales and service">
<img src="<?= $page_url; ?>images/webimages/pss-logo.png" alt="logo">
</a>
</div>
<div class="col-xl-10 col-6 text-center">
<!-- main nav start -->
<nav class="top-nav">
<ul class="nav sf-menu">


<li class="<? if($Pagename=='index.php') { ?>active<? } ?>">
<a href="<?= $page_url; ?>index.php">Home</a>
</li>
<li class="<? if($Pagename=='point-sales-and-service.php' || $Pagename=='kirloskar-pumps-in-coimbatore.php') { ?>active<? } ?>">
<a href="<?= $page_url; ?>point-sales-and-service.php">About us</a>
<ul>
	<li><a href="<?= $page_url; ?>kirloskar-pumps-in-coimbatore.php">Trust Member</a></li></ul>
</li>
<li class="<? if($Pagename=='our-product.php' || $Pagename=='product-details.php') { ?>active<? } ?>"><a href="our-product.php">Product</a>
<ul>
<?
$sel_menu_category=mysqli_query($conn,"select * from  category where status='1' order by sorting_order asc");
$total_menu_category = mysqli_num_rows($sel_menu_category);

if($total_menu_category >> 0)

{
$sno = 0;

while($menu_row_details=mysqli_fetch_array($sel_menu_category))

{ 
$sno = $sno + 1; 
$menu_id=$menu_row_details['id'];
$menu_category_name=$menu_row_details['category_name'];

?>
<li><a href="<?= $page_url; ?>our-product.php?Menu_id=<?=$menu_id;?>"><?=$menu_category_name;?></a>
<ul>
<? $sel_sub_menu=mysqli_query($conn,"select * from  subcategory where rcategory_id='$menu_category_name' and category_id ='' and status='1' order by sorting_order asc");
if(mysqli_num_rows($sel_sub_menu) >> 0){
$snos = 0;
while($category_row_details=mysqli_fetch_array($sel_sub_menu))
{ 
$snos = $snos + 1; 
$category_ids=$category_row_details['id'];
$Category_name=$category_row_details['category_id'];
$category_names=$category_row_details['category_name'];
?>
<li>
<a href="<?= $page_url; ?>our-product.php?Menu_id=<?=$menu_id;?>&Catid=<?=$category_ids;?>"><?=$category_names;?></a>

<ul>
<? $sel_products1=mysqli_query($conn,"select * from products where rcategory_id='$menu_category_name' and category_id='$category_names' and status='1' order by sorting_order asc");
if(mysqli_num_rows($sel_products1) >> 0){
$snos = 0;
while($product_row_details1=mysqli_fetch_array($sel_products1))
{ 
$snos = $snos + 1; 
$product_ids1=$product_row_details1['id'];

$product_name1=$product_row_details1['product_name'];
$url=$product_row_details1['slug_url'];
 $ProductSlog = str_replace(' ','-',$url);
?>
<li>
<a href="<?=get_absolute_url('product', $ProductSlog, '')?>"><?=$product_name1;?></a>
</li><? } } ?>
</ul>

</li>
<? } } ?>
<? $sel_products=mysqli_query($conn,"select * from products where rcategory_id='$menu_category_name' and category_id='' and status='1' order by sorting_order asc");
if(mysqli_num_rows($sel_products) >> 0){
$snos = 0;
while($product_row_details=mysqli_fetch_array($sel_products))
{ 
$snos = $snos + 1; 
$product_ids=$product_row_details['id'];
$url=$product_row_details['slug_url'];
 $ProductSlog = str_replace(' ','-',$url);
$product_name=$product_row_details['product_name'];
?>
<li>
<a href="<?=get_absolute_url('product', $ProductSlog, '')?>"><?=$product_name;?></a>
</li><? } } ?>
</ul>
</li>
<? } } ?>
</ul>
</li>
<li class="<? if($Pagename=='pss-coimbatore.php') { ?>active<? } ?>">
<a href="<?= $page_url; ?>pss-coimbatore.php">Testimonials</a>
</li>
<li class="<? if($Pagename=='sharp-pumps.php') { ?>active<? } ?>">
<a href="<?= $page_url; ?>sharp-pumps.php">Enquiry</a>
</li>
<li class="<? if($Pagename=='sharp-pumps-in-coimbatore.php') { ?>active<? } ?>">
<a href="<?= $page_url; ?>sharp-pumps-in-coimbatore.php">Contact Us</a>
</li>
</ul>


</nav>
<!-- eof main nav -->

</div>

</div>
</div>
<!-- header toggler -->
<span class="toggle_menu"><span></span></span>
</header>



</div>
