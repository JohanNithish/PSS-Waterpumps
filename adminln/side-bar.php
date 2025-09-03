<?
$Pagename=basename($_SERVER['PHP_SELF']); 
?>

<div class="sidebar-wrapper" data-simplebar="true">
<div class="sidebar-header">
<div style="width: 100%;">
<a href="home.php">	<img src="assets/images/Our/logo.png" class="logo-icon width-100 pad-10" alt="logo icon" style="width: 100px !important;margin: 0px auto;display: block;" ></a>
</div>

<div class="toggle-icon ms-auto"><i class='bx bx-arrow-to-left'></i>
</div>
</div>
<!--navigation-->
<ul class="metismenu" id="menu">
<li class="<? if($Pagename=='home.php') { ?>mm-active<? } ?>">
<a href="home.php">
<div class="parent-icon"><i class='bx bx-home-circle'></i>
</div>
<div class="menu-title">Dashboard</div>
</a>
</li>


<!-- 	<li class="menu-label">Master & Products</li> -->
<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="bx bx-repeat"></i>
</div>
<div class="menu-title">Manage Master</div>
</a>
<ul>
<li class="<? if($Pagename=='manage-menu.php') { ?>mm-active<? } ?>"> <a href="manage-menu.php"><i class="bx bx-right-arrow-alt"></i>Menu Master</a>
</li>
<li class="<? if($Pagename=='manage-category.php') { ?>mm-active<? } ?>"> <a href="manage-category.php"><i class="bx bx-right-arrow-alt"></i>Category Master</a></li>
<li class="<? if($Pagename=='arrange-category.php') { ?>mm-active<? } ?>"> <a href="arrange-category.php"><i class="bx bx-right-arrow-alt"></i>Arrange Category</a>
</li> 
</ul>
</li>

<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-circle-plus"></i>
</div>
<div class="menu-title">Manage Products</div>
</a>
<ul>
<li class="<? if($Pagename=='add-product.php') { ?>mm-active<? } ?>"> <a href="add-product.php"><i class="bx bx-right-arrow-alt"></i>Add Products</a>
</li>
<li class="<? if($Pagename=='list-product.php') { ?>mm-active<? } ?>"> <a href="list-product.php"><i class="bx bx-right-arrow-alt"></i>List Product</a>
<li class="<? if($Pagename=='arrange-product.php') { ?>mm-active<? } ?>"> <a href="arrange-product.php"><i class="bx bx-right-arrow-alt"></i>Arrange Product</a>
</ul>
</li>

<!-- <li class="menu-label">Setting</li> -->
<li>
<a href="change-password.php">
<div class="parent-icon"><i class="lni lni-keyword-research"></i>
</div>
<div class="menu-title">Change Password</div>
</a>
</li>

<li>
<a href="logout.php">
<div class="parent-icon"><i class="fadeIn animated bx bx-log-out"></i>
</div>
<div class="menu-title">Logout</div>
</a>
</li>
</ul>
<!--end navigation-->
</div>