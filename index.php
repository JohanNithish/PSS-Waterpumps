<?
ob_start();
ob_clean();
include 'adminln/dilg/cnt/join.php';
extract($_REQUEST);
include "global-values.php";
include "global-functions.php";
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="description" content="Best Water Pump stores in Coimbatore | Tamil Nadu - Point sales and service is the best retailer of Kiloaskar pumps and sharp pumps. We sale pumps and motors at cheapest price in Coimbatore, Chennai, Erode, Salem, Trichy, Tamil Nadu, Kerala, Bangalore, Pondicherry, India">
<meta name="keyword" content="Best Water Pump stores in Coimbatore, Cheapest pumps in Coimbatore, Water pumps in Coimbatore, Water pumps store near me, Point sales and service, Kirloskar pumps, Point pumps, Sharp pumps, pump and motors in Coimbatore, Chennai, Erode, Trichy, Salem, Bangalore, Pondicherry, Kerala">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="revisit after" content="8 days">
<meta name="robots" content="INDEX,FOLLOW">
<meta name="Googlebot" content="all, index, follow">
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
<link rel="canonical" href="https://psswaterpumps.com">
<meta http-equiv="Cache-control" content="Public">
<meta name="author" content="Point Sales and Service">
<title>Best Water Pump Stores in Coimbatore | Chennai | Tamil Nadu | India</title>

<link rel="icon" type="image/x-icon" href="images/webimages/pss-fav-icon.png">
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/animations.css">
<!-- <link rel="stylesheet" href="css/regular.min.css"> -->
<!-- <link rel="stylesheet" href="css/brands.min.css">
<link rel="stylesheet" href="css/solid.min.css"> -->
<link rel="stylesheet" href="css/fontawesome.min.css">
<link rel="stylesheet" href="css/font-awesome.css">
<link rel="stylesheet" href="css/main.css">
<link rel="stylesheet" href="css/shop.css">
<!-- <script src="js/vendor/modernizr-custom.js"></script> -->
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
	
<? include "header.php" ?>


<? include "banner.php" ?>
<section class="padd-tp-20 padd-btm-10">
	<div class="container">

		<div class="row align-items-center">
			<div class="col-lg-6">
				<div class="dis-n" style="display: block;">
					<img class="animate" data-animation="fadeInLeft" src="images/webimages/borewell-pumps.jpg" alt="bore well pumps at cheapest price">
				</div>
			</div>
			<div class="col-lg-6">
				
<h2 class="special-heading">
<span class="above">Welcome To </span>
</h2>
<h3 class="special-heading fw-300 marg-btm-20">
<span class="text-transform-uppercase"><strong class="fnt-30">Point Sales & Service</strong></span>
</h3>
<div class="dis-b marg-btm-20" style="display: none;">
					<img class="animate" data-animation="fadeInLeft" src="images/webimages/borewell-pumps.jpg" alt="bore well pumps at cheapest price">
				</div>
<p class="clr-000 txt-jus">Point Sales and Service is a reputable retailer offering a wide range of pumps and motors. With a commitment to quality and a diverse product range, we serve customers across residential, commercial, industrial, and agricultural sectors.</p>
 <p class="clr-000 txt-jus">Our team of experts is dedicated to providing exceptional service and finding the perfect solutions for your needs.</p>
<div class="mobile-center">
<a href="point-sales-and-service.php" class="btn-padd btn btn-outline-secondary">About Us</a>
</div>
			</div>
		</div>
	</div>
</section>
<h1 class="seo-h1">Best Water Pump Stores in Coimbatore | Chennai | Tamil Nadu | India</h1>

<section class="related products related-2">
	<div class="container">
<h2 class="special-heading text-center">
<span class="above">Since 1999</span>
</h2>
<h3 class="special-heading fw-300 marg-btm-20 text-center">
<span class="text-transform-uppercase text-center"> <strong class="fnt-30">Our Products</strong></span>
</h3>

<ul class="products">
	<?  $select_product=mysqli_query($conn,"select * from  products where status=1 $subqry order by id asc limit 10"); 

if(mysqli_num_rows($select_product)>>0){ 

?>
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

?>

<li class="product">
<div class="product-inner">
<a href="<?=get_absolute_url('product', $ProductSlog, '')?>">
<img src="adminln/uploads/<?=$image1; ?>" alt="">
<h2 class="clr-000 text-center fnt-we-600"><?=$product_name;?></h2>
</a>
</div>
</li><? } }  ?>




</ul>

<div class="text-center">
<a href="our-product.php" class="btn-padd btn btn-outline-secondary">View All</a>
</div>
</div>
</section>
<h2 class="seo-h1">Best Pump Retailers in Coimbatore | Tamil Nadu</h2>
<section class="padd-tp-20">
<div class="container">
	
<h3 class="special-heading fw-300 marg-btm-20 text-center">
<span class="text-transform-uppercase text-center"><strong class="fnt-30">Our Achievements</strong></span>
</h3>
</div>
<div class="counter-background-clr bg-clr">
	<div class="container">
<div class="row divider-15">

<div class="col-sm-6 col-lg-3">
<div class="icon-box text-center">
<div class="icon-styled color-main fs-28">
<i class="fa fa-thumbs-o-up"></i>
</div>
<h3 class="counter-wrap color-main">
<span class="counter" data-from="0" data-to="24" data-speed="1500">0</span>
<span class="counter-add">+</span>
</h3>
<p class="clr-000 text-center fnt-we-600">Years of experience</p>
</div>
</div>

<div class="col-sm-6 col-lg-3">
<div class="icon-box text-center">
<div class="icon-styled color-main fs-28">
<i class="fa fa-sign-in"></i>
</div>

<h3 class="counter-wrap color-main">
<span class="counter" data-from="0" data-to="100" data-speed="2500">0</span>
<span class="counter-add">k</span>
</h3>

<p class="clr-000 text-center fnt-we-600">Happy Customers</p>
</div>
</div>

<div class="col-sm-6 col-lg-3">
<div class="icon-box text-center">
<div class="icon-styled color-main fs-28">
<i class="fa fa-star-o"></i>
</div>
<h3 class="counter-wrap color-main">
<span class="counter" data-from="0" data-to="200" data-speed="3000">0</span>
<span class="counter-add">+</span>
</h3>
<p class="clr-000 text-center fnt-we-600">No of Products</p>
</div>
</div>

<div class="col-sm-6 col-lg-3">
<div class="icon-box text-center">
<div class="icon-styled color-main fs-28">
<i class="fa fa-heart-o"></i>
</div>
<h3 class="counter-wrap color-main">
<span class="counter" data-from="0" data-to="100" data-speed="2800">0</span>
<span class="counter-add">%</span>
</h3>
<p class="clr-000 text-center fnt-we-600">Customer Service</p>
</div>
</div>
</div>
</div>
</div>

</div>

</div>

</section>


<section class="padd-both-10">
	<div class="container">
<h3 class="special-heading fw-300 marg-btm-20 dis-b text-center" style="display:none;">
<span class=""><strong class="fnt-30 txt-trans-unset">Why we are best ?</strong></span>
</h3>
		<div class="row align-items-center">
			<div class="col-lg-6">
				
<h2 class="special-heading dis-n">
<span class="above">Water pumps in Coimbatore</span>
</h2>
<h3 class="special-heading fw-300 marg-btm-20 dis-n" style="display:block;">
<span class=""><strong class="fnt-30 txt-trans-unset">Why we are best ?</strong></span>
</h3>

<ul class="list-styled-1">
	<li class="clr-000 dis-f animate" data-animation="fadeInLeft"><b class="dis-c">Wide Range : </b> Extensive selection of pumps and motors from top brands.</li>
	<li class="clr-000 dis-f animate" data-animation="fadeInLeft"><b class="dis-c">Superior Quality : </b> Products known for reliability and performance.</li>
	<li class="clr-000 dis-f animate" data-animation="fadeInLeft"><b class="dis-c">Expertise : </b> Knowledgeable team providing expert guidance.</li>
	<li class="clr-000 dis-f animate" data-animation="fadeInLeft"><b class="dis-c">Customer-Centric : </b> Focus on customer needs and personalized solutions.</li>
	<li class="clr-000 dis-f animate" data-animation="fadeInLeft"><b class="dis-c">Industry Experience : </b> Years of understanding customer requirements.</li>
	<li class="clr-000 dis-f animate" data-animation="fadeInLeft"><b class="dis-c">Competitive Pricing : </b> Affordable prices without compromising quality.</li>
	<li class="clr-000 dis-f animate" data-animation="fadeInLeft"><b class="dis-c">Reliable Support : </b> Dedicated after-sales assistance and technical help.</li>
	<li class="clr-000 dis-f animate" data-animation="fadeInLeft"><b class="dis-c">Strong Reputation : </b> Trusted source with a proven track record.</li>
</ul>
</div>
			<div class="col-lg-6">
				
					<img src="images/webimages/submersible-pumps.jpg" alt="Best pump companies">
				
			</div>
			
			
		</div>
	</div>
</section>


<h3 class="seo-h1">Kirloskar Dealers in Coimbatore | Tamil Nadu</h3>
<h4 class="seo-h1">Point Pumps in Coimbatore</h4>

<section id="section_testimonials" class="ls padd-tp-10 padd-btm-20">
<div class="container">
<div class="row">
<div class="col-md-12">
<h2 class="special-heading text-center">
<span class="above">Happy Customers</span>
</h2>
<h3 class="special-heading text-center fw-300">
<span class="text-transform-uppercase"><strong class="fnt-30">Testimonials</strong></span>
</h3>
<div class="divider-20"></div>

</div>
</div>
<div class="row c-gutter-50 mobile-padding-normal">
<div class="col-12">
<div class="testimonials-slider style2 owl-carousel" data-autoplay="true" data-loop="true" data-responsive-lg="2" data-responsive-md="2" data-responsive-sm="1" data-responsive-xs="1" data-nav="true" data-dots="false" data-margin="0" data-nav-Prev='<i class="fa fa-chevron-left" aria-hidden="true"></i>' data-nav-Next='<i class="fa fa-chevron-right" aria-hidden="true"></i>'>

<div class="quote-item">

<p>
The Self-Priming Pump has been a reliable and convenient solution for my water transfer needs. It operates efficiently, saving time and effort.
</p>
<footer>

<p class="author_job">Geetha Balasubramanian
</p>
</footer>
</div>
<div class="quote-item">

<p>
 The Borewell Waterfilled Submersible Pump has exceeded my expectations. It provides efficient water flow and has significantly improved the water supply at my home.

</p>
<footer>

<p class="author_job">Manoj Prabhu</p>
</footer>
</div>

<div class="quote-item">

<p>
The Mini Pump has been a perfect choice for my garden irrigation needs. Its compact size and impressive water flow have made watering my plants hassle-free.
</p>
<footer>

<p class="author_job">Suresh Kumar</p>
</footer>
</div>

<div class="quote-item">

<p>
The Horizontal Multistage Pump has significantly improved my water pressure. It delivers consistent and strong water flow, ensuring a reliable water supply.
</p>
<footer>

<p class="author_job">Nithya Rajan</p>
</footer>
</div>

<div class="quote-item">

<p>
The Monobloc Pump has been a durable and efficient solution for my household water needs. It operates smoothly, providing a steady and uninterrupted water flow.
</p>
<footer>

<p class="author_job">Ramesh Gupta</p>
</footer>
</div>

<div class="quote-item">

<p>
The Pressure Boosting Pump has resolved my water pressure issues effectively. It provides a strong and consistent water flow, making daily tasks much easier.
</p>
<footer>

<p class="author_job">Karthik Raghavan</p>
</footer>
</div>
<div class="quote-item">

<p>
The Openwell Submersible Pump has been a game-changer for my agricultural activities. It ensures a reliable and efficient water supply, contributing to higher yields.</p>
<footer>

<p class="author_job">Revathi Srinivasan
</p>
</footer>
</div>

</div><!-- .testimonials-slider -->

</div>

</div>


</div>
<div class="divider-30"></div>
<div class="text-center">
<a  href="pss-coimbatore.php" class="btn-padd btn btn-outline-secondary">View All</a>
</div>
</section>

<section class="padd-both-30">
<div class="container">
	<h2 class="special-heading text-center">
<span class="above">Point Sales and Service</span>
</h2>
<h3 class="special-heading text-center fw-300">
<span class=""><strong class="fnt-30"> Industries We Offer
</strong></span>
</h3>
<div class="divider-30"></div>
<div class="row c-gutter-50 mobile-padding-normal">
<div class="col-md-12">
<div class="brand-slider owl-carousel" data-autoplay="true" data-loop="true" data-responsive-lg="4" data-responsive-md="3" data-responsive-sm="2" data-responsive-xs="1" data-nav="false" data-dots="false" data-margin="30">

<div class="text-center">
<img src="images/webimages/industrious/top-10-pumps-and-motors-company-in-india.png" alt="Top 10 pumps and motors company in india">
<h5 class="clr-000 marg-both-10 fnt-we-600 seo-fnt-16">WRM & Irrigation</h5>
</div>
<div class="text-center">
<img src="images/webimages/industrious/high-quality-pumps-and-motors.png" alt="High quality pumps and motors">
<h5 class="clr-000 marg-both-10 fnt-we-600 seo-fnt-16">Marine & Defence
</h5>
</div>
<div class="text-center">
<img src="images/webimages/industrious/buy-online-for-pumps-and-motors.png" alt="Buy online for pumps and motors">
<h5 class="clr-000 marg-both-10 fnt-we-600 seo-fnt-16">Building & Construction
</h5>
</div>

<div class="text-center">
<img src="images/webimages/industrious/top-10-pumps-and-motors-company-in-tamil-nadu.png" alt="top-10-pumps-and-motors-company-in-tamil-nadu">
<h5 class="clr-000 marg-both-10 fnt-we-600 seo-fnt-16">Small Pumps Business</h5>
</div>
<div class="text-center">
<img src="images/webimages/industrious/top-10-pumps-and-motors-company-in-coimbatore.png" alt="Top 10 pumps and motors company in Coimbatore">
<p class="clr-000 marg-both-10 fnt-we-600 seo-fnt-16">Power</p>
</div>
<div class="text-center">
<img src="images/webimages/industrious/top-10-pumps-and-motors-company-in-south-india.png" alt="Top 10 pumps and motors company in south India">
<p class="clr-000 marg-both-10 fnt-we-600 seo-fnt-16">Process Industry </h5>
</div>
<div class="text-center">
<img src="images/webimages/industrious/pumps-and-motors-suppliers-in-coimbatore.png" alt="Pumps and motors suppliers in coimbatore">
<h5 class="clr-000 marg-both-10 fnt-we-600 seo-fnt-16">Oil & GAS</h5>
</div>
<div class="text-center">
<img src="images/webimages/industrious/pumps-and-motors-suppliers-in-tamil-nadu.png" alt="Pumps and motors suppliers in Tamil Nadu">
<h5 class="clr-000 marg-both-10 fnt-we-600 seo-fnt-16">CSS & ESD</h5></div>
</div><!-- .testimonials-slider -->

</div>

</div>
</div>
</section>
<section class="padd-both-20">
	<div class="container">
		<div class="row">
			<div class="col-lg-7">
				<h2 class="special-heading">
					<span class="above">Your Satisfaction, Our Propulsion</span>

</h2>
<h3 class="special-heading fw-300 marg-btm-20">
<span class=""><strong class="fnt-30 txt-trans-unset">Your One-Stop Solution For Your Pumping Needs in coimbatore <span class="seo-h1">Tamilnadu</span></strong></span>
</h3>

<p class="clr-000 txt-jus">Understanding your needs and preferences, we offer a wide range of products with personalized recommendations, ensuring a perfect fit for you. Our competitive pricing guarantees a product that suits your budget</p>
<p class="progress-bar-title">Reliable </p>
									<div class="progress">
										
										<div class="progress-bar bg-info" role="progressbar" data-transitiongoal="100" aria-valuemin="0" aria-valuemax="100"  title="Point sales and service">
										</div>
										<span>100%</span>
									</div>
									<p class="progress-bar-title">Quality-Focused</p>
									<div class="progress">
										<div class="progress-bar bg-darkblue" role="progressbar" data-transitiongoal="100" aria-valuemin="0" aria-valuemax="100" title="Point sales and service">
										</div>
										<span>100%</span>
									</div>
									<p class="progress-bar-title">Customer Satisfaction</p>
									<div class="progress">
										<div class="progress-bar bg-success" role="progressbar" data-transitiongoal="100" aria-valuemin="0" aria-valuemax="100" title="Point sales and service">
										</div>
										<span>100%</span>
									</div>

			</div>
			<div class="col-lg-5">
				<div >
				<div class="cover-image dis-n" style="display: block;">

				<a href="#" class="photoswipe-link"  data-iframe="//www.youtube.com/embed/UL9aFxRhpGw">
				<img src="images/webimages/shop-online-for-pumps-and-motors.jpg" alt="shop online for pumps and motors"></a></div></div>
			</div>
		</div>
	</div>
</section>




<section class="padd-both-30">
<div class="container">
	<h2 class="special-heading text-center">
<span class="above">POINT SALES AND SERVICE
</span>
</h2>
<h3 class="special-heading text-center fw-300">
<span class=""><strong class="fnt-30"> Our Clients</strong></span>
</h3>
<div class="divider-30"></div>
<div class="row c-gutter-50 mobile-padding-normal">
<div class="col-md-12">
<div class="brand-slider owl-carousel" data-autoplay="true" data-loop="true" data-responsive-lg="6" data-responsive-md="5" data-responsive-sm="3" data-responsive-xs="1" data-nav="false" data-dots="false" data-margin="30">

<div class="text-center">
<img src="images/webimages/client/best-water-pump.jpg" alt="why Best Water Pump?"></a>
</div>
<div class="text-center">
<img src="images/webimages/client/best-water-pump-stores.jpg" alt="which Best Water Pump Stores?"></a>
</div>
<div class="text-center">
<img src="images/webimages/client/best-water-pump-in-coimbatore.jpg" alt="how Best Water Pump in Coimbatore"></a>
</div>
<div class="text-center">
<img src="images/webimages/client/best-water-pump-stores-in-coimbatore.jpg" alt=""></a>
</div>
<div class="text-center">
<img src="images/webimages/client/best-water-pump-in-chennai.jpg" alt="Best Water Pump Stores  in Coimbatore"></a>
</div>

<div class="text-center">
<img src="images/webimages/client/best-water-pump-stores-in-chennai.jpg" alt="Best Water Pump Stores  in Coimbatore"></a>
</div>
<div class="text-center">
<img src="images/webimages/client/best-water-pump-in-tamil-nadu.jpg" alt="Best Water Pump  in Chennai "></a>
</div>
<div class="text-center">
<img src="images/webimages/client/best-water-pump-stores-in-tamil-nadu.jpg" alt="Best Water Pump Stores  in Chennai "></a>
</div>
<div class="text-center">
<img src="images/webimages/client/best-water-pump-in-india.jpg" alt="Best Water Pump  in Tamil Nadu"></a>
</div>
<div class="text-center">
<img src="images/webimages/client/best-water-pump-stores-in-india.jpg" alt="Best Water Pump Stores  in Tamil Nadu"></a>
</div>
<div class="text-center">
<img src="images/webimages/client/point-sales-and-service.jpg" alt="Best Water Pump  in India"></a>
</div>
<div class="text-center">
<img src="images/webimages/client/point-sales-and-service-in-coimbatore.jpg" alt="Best Water Pump Stores  in India"></a>
</div>
<div class="text-center">
<img src="images/webimages/client/point-sales-and-service-in-tamil-nadu.jpg" alt="Point Sales and Service"></a>
</div>


<div class="text-center">
<img src="images/webimages/client/point-sales-and-service-in-india.jpg" alt="Point Sales and Service in coimbatore"></a>
</div>

<div class="text-center">
<img src="images/webimages/client/pumps-and-motors.jpg" alt="Point Sales and Service in tamil nadu"></a>
</div>

<div class="text-center">
<img src="images/webimages/client/pumps-and-motors-in-coimbatore.jpg" alt="Point Sales and Service in india"></a>
</div>


<div class="text-center">
<img src="images/webimages/client/pumps-and-motors-in-tamil-nadu.jpg" alt="Pumps and Motors"></a>
</div>

<div class="text-center">
<img src="images/webimages/client/pumps-and-motors-in-india.jpg" alt="Pumps and Motors in coimbatore"></a>
</div>

<div class="text-center">
<img src="images/webimages/client/pumps-and-motors-in-south-india.jpg" alt="Pumps and Motors in tamil nadu"></a>
</div>

<div class="text-center">
<img src="images/webimages/client/best-pumps-and-motors-in-coimbatore.jpg" alt="Best Pumps and motors in coimbatore"></a>
</div>

<div class="text-center">
<img src="images/webimages/client/best-pumps-and-motors-in-tamil-nadu.jpg" alt="Best Pumps and motors in Tamil Nadu"></a>
</div>


</div><!-- .testimonials-slider -->

</div>

</div>
</div>
</section>


<? include "footer.php" ?>

</div>
</div>
<script src="js/compressed.js"></script>
<script src="js/main.js"></script>



</body>
</html>