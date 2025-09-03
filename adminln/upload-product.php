<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';

include 'global-functions.php';
$ID=$_GET['id'];

date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');


if(isset($_POST["Upload"])){
      
 
    echo $filename=$_FILES["file"]["tmp_name"];
    

     if($_FILES["file"]["size"] > 0)
     {
        $file = fopen($filename, "r");
           while (($emapData = fgetcsv($file, 10000, ",")) !== FALSE)
           {
            $result=mysqli_query($conn,"update product_variant set product_price = '$emapData[1]', offer_price = '$emapData[2]' where sku_number='$emapData[0]' ");
        if(! $result )
        {
          echo "<script type=\"text/javascript\">
              alert(\"Invalid File:Please Upload CSV File.\"); window.location = \"list-product.php\"
              </script>";      
        }
        }
           fclose($file);
           echo "<script type=\"text/javascript\">
            alert(\"CSV File has been successfully Imported.\"); window.location = \"list-product.php\"
            </script>";
            mysqli_close($conn); 
            }
            }  
            ?>
         

       <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
               <div class="breadcrumb-title pe-3">Upload Price</div>
               <div class="ps-3">
                  <nav aria-label="breadcrumb">
                     <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Upload Price</li>
                     </ol>
                  </nav>
               </div>
              
            </div>

           <form action="#" method="post" enctype="multipart/form-data" name="form1">
            <div class="row form-label">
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
              
                           <div class="col-xl-12 ">
                 
                  <div class="card border-top border-0 border-4 border-primary">
                     <div class="card-body p-5">
                        <div class="card-title d-flex align-items-center">
                           
                          <h5 class="mb-0 text-uppercase"> Upload Price</h5>
                  <hr/>
                        </div>
                        <hr>
                        <div class="row g-3">
                          
    <div class="col-md-6">
                              <label for="inputMenu" class="form-label">Upload Excel(<span class="color-red">Use CSV files only</span>) </label>
                                    <input type="file" class="form-control"  name="file" required="">
                           </div>

               <div class="col-12 ">
                     <input type="submit" name="Upload" class="btn btn-primary px-5 " value="Upload" >
                  </div> 
             
            </div>
            </form>
        
  
<?php

}

include 'template.php';

?>