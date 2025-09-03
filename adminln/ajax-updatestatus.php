<?
ob_start();
ob_clean();
session_start();
include 'dilg/cnt/join.php';

include "global-functions.php";
extract($_REQUEST);
$Status = $_POST['Status'];
$OrderId=$_POST['OrderId'];


$updatestatus=mysqli_query($conn,"update order_confirmation set order_status = '$Status' where id = '$OrderId' ");
$msg="Order Status has been changed";
if($updatestatus){
?>

<div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
                  <div class="d-flex align-items-center">
                    <div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
                    </div>
                    <div class="ms-3">
                      <h6 class="mb-0 text-white">Success Alerts</h6>
                      <div class="text-white"><?=$msg; ?></div>
                    </div>
                  </div>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <? } ?>