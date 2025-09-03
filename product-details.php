<?
ob_start();
ob_clean();
include 'adminln/dilg/cnt/join.php';
extract($_REQUEST);
include "global-values.php";
 include "global-functions.php";
$PID =$_GET['id'];
$Slug = $_GET['slug_url'];
$url = str_replace('-',' ',$Slug);
$select_product_id=mysqli_query($conn,"select * from  products where slug_url='$url'");
$rows_R=mysqli_fetch_array($select_product_id);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;

$R_cat=$rows_R['rcategory_id'];

$sel_menu = mysqli_query($conn,"select * from category where category_name='$rcategory_id'");
$row_menu = mysqli_fetch_array($sel_menu);

if($url !=''){
$Pro_Name = "$product_name";

} else {
$Pro_Name = "Product Details"; 
}
if($url !=''){
$Pro_Names = "$rcategory_id";

} else {
$Pro_Names = "Product Details"; 
}



?>
<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">
<meta name="description" content="<?=$meta_description;?>">
<meta name="keyword" content="<?=$meta_keywords;?>">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title><?=$meta_title;?></title>
<link rel="icon" type="image/x-icon" href="<?=get_absolute_directory_path()?>images/webimages/pss-fav-icon.png">
<link rel="stylesheet" href="<?=get_absolute_directory_path()?>css/bootstrap.min.css">
<link rel="stylesheet" href="<?=get_absolute_directory_path()?>css/animations.css">

<link rel="stylesheet" href="<?=get_absolute_directory_path()?>css/fontawesome.min.css">
<link rel="stylesheet" href="<?=get_absolute_directory_path()?>css/font-awesome.css">
<link rel="stylesheet" href="<?=get_absolute_directory_path()?>css/main.css" class="color-switcher-link">
<link rel="stylesheet" href="<?=get_absolute_directory_path()?>css/shop.css" class="color-switcher-link">

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-8ZW3KRSFRS"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-8ZW3KRSFRS');
</script>

</head>

<style type="text/css">
    .des-detail ul{
         color: #262c31;
    list-style: none;
    padding: 0;
    }
    .des-detail ul li:before{
        color: #0041c2;
    content: "\f101";
    font-family: "fontawesome";
    font-size: 16px;
    margin-right: 15px;
    position: relative;
    top: 0px;
    }
     p:empty { display: none; }
</style>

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
<a href="<?=get_absolute_directory_path()?>index.php">Home</a>
</li>

<li class="breadcrumb-item">
<a href="<?=get_absolute_directory_path()?>our-product.php?Menu_id=<?=$row_menu['id']; ?>"><?=$Pro_Names ?></a> 
</li>
<li class="breadcrumb-item active">
<?=$Pro_Name ?>
</li>
</ul>
</div>
</div>
</section>
</div>

<section class="ls padd-both-40">
<div class="container">

<div class="row">


<main class="col-lg-12 col-xl-12">
<div class="product type-product ">
    <h1 class="text-center fnt-20 dis-b" style="display: none;"><?=$Pro_Names ?> </h1>
<h3 class="text-center fnt-20 fnt-we-600 dis-b" style="display: none;"><?=$Pro_Name;?></h3>
<div class="images images-1 text-center" data-columns="4"> 
<figure>
    <? if($image1 !=''){ ?>
<div data-thumb="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image1; ?>">
<a href="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image1; ?>">
<img src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image1; ?>" alt="" data-caption="" data-large_image_width="1000" data-large_image_height="1000">
</a>
</div><? } ?>
</figure>
</div>
<? if($image5 !='') { ?><div class="btn_track rotate_text" style="-webkit-transform: rotate(-90deg);transform: rotate(-90deg);position: fixed;bottom: 45%;right:-81px;z-index: 999" ;="">
<a target="_blank" download href="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image5; ?>" data-fancybox="" class=" btn btn-broucher"  style="color:#fff;text-decoration:none;font-size: 15px;"><i class="fa fa-download" style="margin-right: 10px;"></i>Download Brochure </a>
</div><? } ?>
<div class="summary entry-summary">
<span class="des-detail">
    <h1 class=" fnt-15 dis-n fnt-we-500 marg-btm-10" style="display: block;color: #0c52c5;"><?=$Pro_Names ?> </h1>
<h3 class="fnt-20 fnt-we-600 dis-n marg-tp-10" style="display: block;"><?=$Pro_Name;?></h3>
<p><?=$short_description;?></p>
</span>
<div class="product-details">
<div class="m-center">
<a href="https://api.whatsapp.com/send?phone=91 9047028809&text= Hi Point Sales and Service, I have an Enquiry regarding on:" target="_blank" class="btn-padd btn btn-outline-secondary">BUY Now</a></div>
<div class="beautypress-social-tigger-wraper m-40-margin">
<ul class="beautypress-social-tigger">
<li><a href="https://api.whatsapp.com/send?phone=91 9047028809&text= Hi Point Sales and Service, I have an Enquiry regarding on:" target="_blank" class="beautypress-whatsapp"><i class="fa fa-whatsapp"></i></a></li>
<li><a target="_blank" href="https://www.facebook.com/pointsalestamilnadu" class="beautypress-facebook"><i class="fa fa-facebook"></i></a></li>
<li><a href="tel:+91 9047028809" class="beautypress-phone"><i class="fa fa-phone"></i></a></li>
<li><a target="_blank" href="https://www.instagram.com/pointsalesandservice/" class="beautypress-instagram"><i class="fa fa-instagram"></i></a></li>
<li><a target="_blank" href="https://www.youtube.com/@pointpumpss" class="beautypress-youtube"><i class="fa fa-youtube"></i></a></li>
<li><a target="_blank" href="mailto:pointsalesandservice@gmail.com" class="beautypress-envelope"><i class="fa fa-envelope"></i></a></li>
<li><a class="tigger-icon" href="#"><i class="fa fa-share-alt"></i></a></li>
</ul>
</div></div>
<div class="marg-tp-20">
<p class="clr-000"><b>Price Range Start From</b> : Rs : <?=$price?>/-</p>
<p class="clr-000"><b>Availability</b> : In stock</p>
<p class="clr-000"><b>Tax Info </b>: Tax included</p>
<p class="clr-000"><b>Delivery</b> : Available </p>
</div>
<div>

</div>
<form>



</div>
</div>
</form>


</div>
<div class="woocommerce-tabs wc-tabs-wrapper">

<ul class="tabs wc-tabs" role="tablist">
<? if($features !='') { ?><li class="description_tab" id="tab-title-description" role="tab" aria-controls="tab-description">
<a href="#tab-description">Features</a>
</li><? } ?>
<? if($product_description !='') { ?><li class="additional_information_tab active" id="tab-title-additional_information" role="tab" aria-controls="tab-additional_information">
<a href="#tab-additional_information">Product information</a>
</li><? } ?>
<? if($additional_info !='') { ?><li class="reviews_tab" id="tab-title-reviews" role="tab" aria-controls="tab-reviews">
<a href="#tab-reviews">Additional information</a>
</li><? } ?>
</ul>

<div class="panel wc-tab" id="tab-description" role="tabpanel" aria-labelledby="tab-title-description">



<p><?=$features;?></p>
</div>
<div class="panel wc-tab" id="tab-additional_information" role="tabpanel" aria-labelledby="tab-title-additional_information">



<p><?=$product_description;?></p>
</div>
<div class="panel wc-tab" id="tab-reviews" role="tabpanel" aria-labelledby="tab-title-reviews">
<p><?=$additional_info;?></p>
</div>

</div>

<section class="related related-1 related-pro products-pro products">

<h2 class="text-center" style="margin-top:25px !important">Related products</h2>

<ul class="products">

<?  $sel_related=mysqli_query($conn,"select * from  related_product where  product_id = '$id' "); 

if(mysqli_num_rows($sel_related)>>0){ 


$SNo = 0;
if($offset ==0)
{
$SNo = 0;
}
else
{
$SNo = $offset;
}

while($row_related=mysqli_fetch_array($sel_related))

{ 
$SNo = $SNo + 1; 
$relatedIds=$row_related['id'];
$MenusNames=$row_related['rcategory_id'];
$CatiriesNames=$row_related['category_id'];
$ProductsNames=mysqli_real_escape_string($conn,$row_related['product_name']);
$q1=mysqli_query($conn,"SELECT * FROM products WHERE rcategory_id = '$MenusNames' and category_id = '$CatiriesNames' and product_name = '$ProductsNames' ");

$row_fast=mysqli_fetch_array($q1);
$product_id=$row_fast['id'];
$rcategory_id=$row_fast['rcategory_id'];
$category_id=$row_fast['category_id'];
$sub_category_id=$row_fast['subcategory_id'];
$product_name=$row_fast['product_name'];
$image1=$row_fast['image1'];
$image2=$row_fast['image2'];
$image3=$row_fast['image3'];
$image3=$row_fast['image3'];
$image5=$row_fast['image5'];

$product_priority=$row_fast['sorting_order'];
$status=$row_fast['status'];

$slug_url=$row_fast['slug_url'];
$ProductSlog = str_replace(' ','-',$slug_url);
?>
<li class="product">
<div class="product-inner">
<a href="<?=get_absolute_url('product', $ProductSlog, '')?>">
<img src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image1; ?>" alt="">
<h2 class="text-center"><?=$product_name;?></h2>
</a>

</div>
</li><? } } ?>

</ul>

</section>


</div>
</main>



</div>

</div>
</section>


<? include "footer.php" ?>
</div>
</div>
<script>
$('strong').each(function() {
    var $this = $(this);
    if($this.html().replace(/\s|&nbsp;/g, '').length == 0)
        $this.remove();
});


    $('p').each(function() {
    var $this = $(this);
    if($this.html().replace(/\s|&nbsp;/g, '').length == 0)
        $this.remove();
});
 $('p:empty').hide()
p:empty { display: none; } 

</script>
<script src="<?=get_absolute_directory_path()?>js/compressed.js"></script>
<script src="<?=get_absolute_directory_path()?>js/main.js"></script>


</body>
</html>