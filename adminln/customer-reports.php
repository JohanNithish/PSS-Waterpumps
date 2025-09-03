
<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');


 if($Submit=='Submit')
{

if($fromDate !='' && $endDate !='')
  {
  
    $subquery2 =" and (date(created_datetime) BETWEEN '".$fromDate."' and '".$endDate."')";
  }}

 $select_customer=mysqli_query($conn,"select * from  registration where 1=1 $subquery2 order by id desc "); 
 
?>  
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
               <div class="breadcrumb-title pe-3">Customer Reports</div>
               <div class="ps-3">
                  <nav aria-label="breadcrumb">
                     <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-0d6f00"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Customer Reports</li>
                     </ol>
                  </nav>
               </div>
               
            </div>



            <form action="#" method="post">
            <div class="row">
            <div class="col-md-4 mb-20">
                  <label class="form-label">From Date</label>
                  <input type='date' class='result form-control' value='<?php if(isset($_POST['fromDate'])) echo $_POST['fromDate']; ?>' name='fromDate'>
                
                </div>
                 <div class="col-md-4 mb-20">
                  <label class="form-label">To Date</label>
                  <input type='date' class='result form-control' value='<?php if(isset($_POST['endDate'])) echo $_POST['endDate']; ?>' name='endDate'>
                
                </div>
                 <div class="col-md-4 mb-20">
                  <label class="form-label"></label><br>
                  <input type="submit" class="btn btn-primary px-5 aling-cent" name="Submit" value="Submit">
                
                </div>
                
<div class="col-md-3 mb-20">

<label>From Date : <? if($fromDate !='') { echo date('d-M-Y ', strtotime($fromDate)); } else { echo "All"; } ?></label>
</div>
<div class="col-md-3 mb-20">
<label>To Date : <? if($endDate !='') { echo date('d-M-Y ', strtotime($endDate)); } else { echo "All"; }?></label>
</div>

<div class="col-md-3 mb-20">
<label>No of Customers : <?=mysqli_num_rows($select_customer); ?></label>
</div>
       
       
     
       
                  </div>
            
            </form>
  <hr/>
            <h6 class="mb-0 text-uppercase">Customer Reports</h6>
            <hr/>
             <?  $select_customer=mysqli_query($conn,"select * from  registration where 1=1 $subquery2 order by id desc "); 

                        if(mysqli_num_rows($select_customer)>>0){ 

                         ?>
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
            <div class="card">

               <div class="card-body">

                  <div class="table-responsive">
                     <table id="example2" class="table table-striped table-bordered" style="width:100%">
                        <thead>

                           <tr>
                              <!-- <th>Date</th> -->
                              <th>Date&time</th>
                              <th>Name</th>
                              <th>Mobile</th>
                               <th>Email</th>
                                <th>Address</th>
                             
                              
                           </tr>
                        </thead>
                        <tbody>
                           <?   
                                 $SNo = 0;
                                 while($row_customer=mysqli_fetch_array($select_customer))
                                   
                                 { 
                                 $SNo = $SNo + 1; 
                                 $cus_id=$row_customer['id'];
                                  $name=$row_customer['name'];
                                 $lname=$row_customer['lname'];
                                 $email=$row_customer['email'];
                                 $mobile=$row_customer['mobile'];
                                 $address=$row_customer['address'];
                                 $landmark=$row_customer['landmark'];
                                 $zipcode=$row_customer['zipcode'];
                                 $city=$row_customer['city'];
                                 $state=$row_customer['state'];
                                 $created_datetime=$row_customer['created_datetime'];
                                

                                 ?>
                           <tr>
                              <? /* <td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td> */ ?>
                               <td><?=date('d-m-Y', strtotime($created_datetime))?> <br><?=date('h:i A', strtotime($created_datetime))?></td>
                               <td><?=$name.' '.$lname; ?></td>
                              <td><?=$mobile; ?></td>
                              <td><?=$email; ?></td>
                               <td><?=$address; ?>, <br><?=$city; ?>, <br><?=$state; ?>-<?=$zipcode; ?></td>
                             
                           </tr>
                           <? } ?>
                           
                        </tbody>
                        
                     </table>
                  </div>
               </div>
            </div>
         <? } else { echo "No Records Found";  } ?>
 
<?php

}

include 'template.php';

?>