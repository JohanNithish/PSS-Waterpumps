<?
ob_start();
ob_clean();
session_start();
if($_SESSION['UID']=='') header('Location:index.php');
include 'dilg/cnt/join.php';
include 'global-functions.php';
extract($_REQUEST);
$sku_no=$_POST['value'];
$fetch_sku=mysqli_query($conn,"select * from product_variant where sku_number='$sku_no'order by id asc"); 
echo mysqli_num_rows($fetch_sku);
?>