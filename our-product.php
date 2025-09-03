<?
extract($_REQUEST);
include 'adminln/dilg/cnt/join.php';
include "global-values.php";
include "global-functions.php";
$CatID =$_GET['Menu_id'];
$SubCatId =$_GET['Catid'];

 if($CatID !=''){
$sel_cat=mysqli_query($conn,"select * from category where id = '$CatID'");
$rows_fetch=mysqli_fetch_array($sel_cat);
$CategoryName=$rows_fetch['category_name'];
$subqry .= "and rcategory_id='$CategoryName'";
}
 if($SubCatId !=''){
$sel_sub_cat=mysqli_query($conn,"select * from subcategory where id = '$SubCatId'");
$rows_sub_fetch=mysqli_fetch_array($sel_sub_cat);
$SubCategoryName=$rows_sub_fetch['category_name'];
$subqry .= "and category_id='$SubCategoryName'";
}

if($CatID !=''){
$tble_name = "$CategoryName";
}else {
 $tble_name = "Our Wide Range of Products"; 
}
if($SubCatId !=''){
$Sub_tble_name = "$SubCategoryName";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="utf-8">
<meta name="description" content="Pumps and Motors | Wholesale Price | Coimbatore | Chennai | Tamil Nadu - We provide the best branded pumps and motors in Coimbatore, Tamil Nadu">
<meta name="keyword" content="Pumps and motors in Coimbatore, Pump store in coimbatore, motors store in Coimbatore, Pump store near me, motor store near me, pump store in kalappati, Pump store in saravanampatti, Pump store in townhall, Pump store in ukkadam, Pump store in gandhipuram, Pump store in ganapathy">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="revisit after" content="8 days">
<meta name="robots" content="INDEX,FOLLOW">
<meta name="Googlebot" content="all, index, follow">
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
<link rel="canonical" href="https://psswaterpumps.com/our-product.php">
<meta http-equiv="Cache-control" content="Public">
<meta name="author" content="Point Sales and Service">
<title>Pumps and Motors | Wholesale Price | Coimbatore | Chennai | Tamil Nadu</title>
<link rel="icon" type="image/x-icon" href="images/webimages/pss-fav-icon.png">
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/animations.css">

<link rel="stylesheet" href="css/fontawesome.min.css">
<link rel="stylesheet" href="css/font-awesome.css">
<link rel="stylesheet" href="css/main.css" class="color-switcher-link">
<link rel="stylesheet" href="css/shop.css" class="color-switcher-link">

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-8ZW3KRSFRS"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-8ZW3KRSFRS');
</script>

</head>

<body>


<div id="canvas">
<div id="box_wrapper">
<div class="header_absolute ds cover-background">
	
<? include "header-1.php" ?>

<section class="page_title padding-mobile cs s-py-30 s-py-md-50 s-pt-xl-30 s-pb-xl-110">
<div class="container">
<div class="row">


<div class="col-md-12">
<ul class="breadcrumb">
<li class="breadcrumb-item">
<a href="index.php">Home</a>
</li>

<li class="breadcrumb-item active">
<?=$tble_name ?> 
</li>
</ul>

</div>


</div>
</div>
</section>

</div>
<?  $select_product=mysqli_query($conn,"select * from  products where status=1 $subqry order by sorting_order asc"); 

if(mysqli_num_rows($select_product)>>0){ 

?>
<h1 class="seo-h1">Pumps and Motors | Wholesale Price | Coimbatore | Chennai | Tamil Nadu</h1>
<section class="padd-both-20">
<div class="container">
    <h1 class="text-center fnt-30 padd-both-10"><?=$tble_name;?></h1>
<div class="row">
<?   
$SNo = 0;
while($row_product=mysqli_fetch_array($select_product))

{ 
$SNo = $SNo + 1; 
$product_id=$row_product['id'];
$rcategory_id=$row_product['rcategory_id'];

$product_name=$row_product['product_name'];

$image1=$row_product['image1'];
$status=$row_product['status'];
 $url=$row_product['slug_url'];

$created_datetime=$row_product['created_datetime'];
$created_by=$row_product['created_by'];
 $ProductSlog = str_replace(' ','-',$url);

$sel_menu = mysqli_query($conn,"select * from category where category_name='$rcategory_id'");
$row_menu = mysqli_fetch_array($sel_menu);
?>


<div class="col-lg-3 col-md-6">
<div class="">
	<a href="<?=get_absolute_url('product', $ProductSlog, '')?>">
<img src="adminln/uploads/<?=$image1; ?>"></a>
<div class="marg-both-20">
   <a href="our-product.php?Menu_id=<?=$row_menu['id']; ?>"> <h2 class="text-center fnt-15-a fnt-we-500 clr-000"><?=$rcategory_id;?></h2></a>
<h2 class="text-center fnt-18 fnt-we-600"style="margin-top: 10px;"><a class="clr-000" href="<?=get_absolute_url('product', $ProductSlog, '')?>"><?=$product_name;?></a></h2>
</div>
<div class="text-center marg-btm-20">
<a href="<?=get_absolute_url('product', $ProductSlog, '')?>" class="btn-padd btn btn-outline-secondary">View Product</a>
</div>
</div>
</div><? }  ?>
</div>
</div>
</section><? } else { echo "<h4 class='text-center mb-4 clr-000'>No Products Found!!!</h4>"; } ?>

<h2 class="seo-h1">Pumps store in Coimbatore</h2>
<h3 class="seo-h1">Motors store in Coimbatore</h3>
<h4 class="seo-h1">Coimbatore, Chennai, Salem, Erode, Bangalore, Madurai, Tiruppur, Trichy, Hosur, Kerala, Trichy, Tamil Nadu, Karnataka, Andhra Pradesh, Telangana, India</h4>
<? include "footer.php" ?>
</div>
</div>

<script data-cfasync="false" src="../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="js/compressed.js"></script>
<script src="js/main.js"></script>


</body>
</html>