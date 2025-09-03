<?
ob_start();
ob_clean();
session_start();
if($_SESSION['UID']=='') header('Location:index.php');

include 'dilg/cnt/join.php';
include 'global-functions.php';
extract($_REQUEST);

$variant_type=$_GET['variant_type'];
$Variants=$_GET['variant'];
$id=$_GET['id'];

$callsubcatfunction=$_GET['callsubcatfunction'];

?>

<select name="variant[]" id="variant<?=$id; ?>" class="form-select" >
  <option value="" <? if($variant == '') { ?>selected<? } ?>>Variant</option>
 

  <? $fetch_variant=mysqli_query($conn,"select * from variant where variant_type='$variant_type' and status = '1' order by id asc"); 
   
   	  if(mysqli_num_rows($fetch_variant)>>0){ 
						
						
						while($variant_details=mysqli_fetch_array($fetch_variant))
						{
						?>
  <option value="<?=$variant_details['variant']?>" <? if($variant_details['variant'] == $Variants) { ?>selected<? } ?> >
  <?=stripslashes($variant_details['variant']);?>
  </option>
  <? } 
	}
						else
						{
							?>
  <option value=""> No Category Found</option>
  <?
	}
?>
</select>
