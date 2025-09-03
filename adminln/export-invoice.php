<?
ob_start();
ob_clean();
session_start();
if($_SESSION['UID']=='' ) header('Location:index.php');
include 'dilg/cnt/join.php';
date_default_timezone_set("Asia/Kolkata");
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('d-m-Y');
extract($_REQUEST);

 $ID = $_GET['id'];
 $order_id = $ID;

$sel_rows=mysqli_query($conn,"select * from order_confirmation where id='$ID' ");
$rows_R = mysqli_fetch_object($sel_rows);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
$OrderDate = date('d-m-Y',strtotime($created_datetime));
$STateGST = $gst_amount/2;
$stategst = number_format((float)$STateGST,2,'.','');
$Dates = date('18-01-2022');
if($country !=''){
$country = ','.$country;
}
if($state !=''){
$state = ','.$state;
}
if($pincode !=''){
$pincode = '-'.$pincode;
}
 function fetch_data()  
 { 
   include 'dilg/cnt/join.php';
      $ID = $_GET['id'];
      $sel = "select * from ordered_products where order_id = '$ID'";
$sel_rows=mysqli_query($conn,"select * from order_confirmation where id='$ID' ");
$rows_R = mysqli_fetch_object($sel_rows);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
  
    $result = mysqli_query($conn, $sel);  
    $output = '';
    $sno = 0;
      while($row_product=mysqli_fetch_array($result))
       {

        $sno = $sno+1;
        $product_name=$row_product['product_name'];
         $sku_number=$row_product['sku_number'];
        
          $product_id=$row_product['product_id'];
        $product_amount=$row_product['product_amount'];
        $product_quantity=$row_product['product_quantity'];
         $product_gst=$row_product['product_gst'];
         $pgst=$row_product['gst'];
          $variant=$row_product['variant'];
         
        $total_productAmount = $product_amount * $product_quantity;
        $NetPTotal = $total_productAmount + $product_gst;

    $sel_producs=mysqli_query($conn,"select * from products where id='$product_id' ");
  $rows_products = mysqli_fetch_array($sel_producs);
   $hsn=$rows_products['hsn']; 

   $GST=$rows_products['gst']; 
   $stategst =  $GST/2;     
   $output .= '<tr >  
                          <td class="tb-row" style="width:6%; font-weight: normal;font-size:11px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$sno.'</td>  
                         
                           <td class="tb-row" style="width:20%; font-weight: normal;font-size:11px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;padding:15px;">'.$product_name.'<br>'.$variant.'</td>
                           <td class="tb-row" style="width:8%; font-weight: normal;font-size:11px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;padding:15px;">'.$hsn.'</td>
                            <td class="tb-row" style="width:7%; font-weight: normal;font-size:11px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;padding:15px;">'.$product_quantity.'</td> 
                         <td class="tb-row" style="width:12%; font-weight: normal;font-size:11px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;padding:15px;">Rs.'.$product_amount.'</td> 
                          <td class="tb-row" style="width:13%; font-weight: normal;font-size:11px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;padding:15px;">Rs.'.$total_productAmount.'</td>
                           <td class="tb-row" style="width:8%; font-weight: normal;font-size:11px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;padding:15px;">'.$pgst.'%</td> 
                           
                           <td class="tb-row" style="width:13%; font-weight: normal;font-size:11px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;padding:15px;">Rs.'.number_format((float)$product_gst,2,'.','').'</td>  
                          <td class="tb-row" style="width:13%; font-weight: normal;font-size:11px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;padding:15px;">Rs.'.number_format((float)$NetPTotal,2,'.','').'</td>  
                                                 
                     </tr>  
                          ';  
             
      }  

      return $output;  

   }

      require_once('tcpdf/tcpdf.php'); 

      class MYPDF extends TCPDF { 
public function Header() {
   
    }


    public function Footer() {
        // Position at 25 mm from bottom
        $this->SetY(-15);
        // Set font
        $this->SetFont('helvetica', 'I', 8);
        
        $this->Cell(0, 0, '28/13,Sreedharan St, Puzhuthivakkam,Madipakkam,Chennai,
TamilNadu-600091.', 0, 0, 'C');
        $this->Ln();
        $this->Cell(0,0,'Website: www.vattamagro.com Email:  info@vattamagro.com Mobile: +91  9500059631', 0, false, 'C', 0, '', 0, false, 'T', 'M');
        
        // Page number
        $this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }
    
}
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->SetCreator(PDF_CREATOR);

$pdf->SetTitle('Living Decor');

$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

$pdf->SetFont('helvetica', '', 15); 


$pdf->AddPage();

      
                $htmlData   .=  '<style>
.tr-head {
  background-color:#fff;
  color:#000;

}
.head{
  background-color:#008f4d;
  color:#fff;
}
.tb-row{
padding:30px;
  margin-bottom:20px;
}
.adds-titl{
line-height: 10px !important;
font-size: 12px;
color:#000;

}
</style>';

if($OrderDate >= $Dates){
  $product_amount = $product_amount + $discount_amount;
}
else{
  $product_amount = $product_amount;
}
  $htmlData   .=  '<table style="padding-bottom:20px;"><tr><td style="text-align:left;width:33%;"><a href="#" target="_blank"><img src="assets/images/Our/vattamlogo.png" width="120px;"></a></td><td style="text-align:left;font-family:helvetica ; font-size:16px; font-weight: normal;width:32%;"><h5 style="font-size:20px;line-height:10px;color:#333;font-weight:600;">INVOICE</h5><h5 style="line-height:10px;color:#000;font-size: 12px;font-weight: normal;"><span style="color:#000;font-weight: normal;font-size: 12px;"><b>No. </b></span>#LD'.$order_id.'</h5><h5 style="line-height:15px;color:#000;font-size: 12px;font-weight: normal;"><span style="color:#000;font-size: 12px;"><b>GST : </b></span>33AAGCV5335G1ZE</h5><h5 style="line-height:15px;color:#000;font-size: 12px;font-weight: normal;"><span style="color:#000;font-size: 12px;"><b>FSSAI No : </b></span>10019042005738</h5></td><td style="text-align:left;width:35%;"><p class="adds-titl" style="line-height:20px;text-align:right;"><br>Date : '.$OrderDate.',<br>28/13,Sreedharan St,<br> Puzhuthivakkam,Madipakkam,<br>Chennai,
TamilNadu-600091.</p></td><td style="text-align:left;width:25%;"></td></tr></table>';
 
 $htmlData   .=  '<table style="padding-top:25px;padding-bottom:20px;border-top:1px solid #dff8f1;"><tr><td style="text-align:left;width:40%;"><br><h5 class="adds-titl">Billing Address</h5><p class="adds-titl" style="line-height:20px;"><b>'.$name.' '.$lname.'</b><br>'.$address.'<br>'.$city.$pincode.$state.$country.'.<br><b>Phone : </b> '.$user_id.'<br><b>Email : </b> '.$email.'</p></td><td style="text-align:left;width:25%;"><h5 class="adds-titl">Client Information:</h5></td><td style="text-align:left;font-family:helvetica ; font-size:18px; width:35%;"><br><h5 class="adds-titl">Shipping Address:</h5><p class="adds-titl" style="line-height:20px;"><b>'.$bill_name.' '.$bill_lname.'</b><br>'.$bill_address.'<br>'.$bill_city.$bill_zipcode.$bill_state.$bill_country.'.<br><b>Phone : </b> '.$bill_mobile.'<br><b>Email : </b> '.$bill_email.'</p></td></tr></table>';
 
$htmlData   .=  '<table style="padding:4px;"><tr class="tr-head" class="head"> 

 <th style="border: 0px solid #ddd;" width="100%"><h1 style="font-size:18px;text-align:center;">Order Details</h1> </th>
 </tr></table><br><br><table style="border-collapse: collapse;
  width: 100%;border: 0px solid #ddd;padding:10px 10px;text-align:center;">
  
            <tr class="tr-head" style="background-color:#D3D3D3;color:#000">
                <th style="width:6%; font-weight: 600;font-size:12px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">No</th>  
                
                <th style="width:20%; font-weight: 600;font-size:12px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">Product Name </th>  
                 <th style="width:8%; text-align:center;font-weight: 600;font-size:12px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">HSN</th> 
                 <th style="width:7%; font-weight: 600;font-size:12px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">Qty</th> 
                <th style="width:12%; font-weight: 600;font-size:12px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">Rate</th>
                 <th style="width:13%;text-align:center; font-weight: 600;font-size:12px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">Amount </th>   
             <th style="width:8%; font-weight: 600;font-size:12px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">GST%</th> 
            
              <th style="width:13%;text-align:center; font-weight: 600;font-size:12px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">GST </th> 
                <th style="width:13%;text-align:center; font-weight: 600;font-size:12px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">Total </th> 
                  
           </tr> 
  
'; 
$htmlData .= fetch_data(); 

$htmlData .= '</table><table style="padding:10px;"><tr><td class="tb-row" style="width:61%; font-weight: normal;font-size:12px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:12px;text-align:center;"><table style="padding:7px;"><tr class="tr-head" style="background-color:#ffff92;color:#000"><th style="text-align:center; font-weight: 600;font-size:12px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>GST Details</b></th></tr><tr class="tr-head" style="background-color:#fff;color:#000">
                <th style="text-align:center;width:11%; font-weight: 600;font-size:9px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>CGST<br>%</b></th> 
                <th style="text-align:center;width:11%; font-weight: 600;font-size:9px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>CGST</b></th>
                <th style="text-align:center;width:11%; font-weight: 600;font-size:9px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>SGST<br>%</b></th>
                <th style="text-align:center;width:11%; font-weight: 600;font-size:9px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>SGST</b></th>
                <th style="text-align:center;width:11%; font-weight: 600;font-size:9px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>IGST<br>%</b></th>
                <th style="text-align:center;width:11%; font-weight: 600;font-size:9px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>IGST</b></th>
                <th style="text-align:center;width:21%; font-weight: 600;font-size:9px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Gross<br>Bill Value</b></th>
                <th style="text-align:center;width:13%; font-weight: 600;font-size:9px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Total <br>GST</b></th>

                </tr>';
$sel_gstTax=mysqli_query($conn,"SELECT *,SUM(product_gst) as totalgst, SUM(total_amount) as tproductamt FROM ordered_products where order_id='$ID' GROUP BY gst ");


while($rows_tax=mysqli_fetch_array($sel_gstTax))
{
$cgst = round($rows_tax['totalgst']/2,2);
$cross_amt = $product_amount - $gst_amount;
$TGT = round($rows_tax['totalgst'],2);
$htmlData .= '<tr class="tr-head" style="color:#000">
  <td style="text-align:center;width:11%;font-size:10px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$rows_tax['gst'].'%</td> 
  <td style="text-align:center;width:11%;font-size:10px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$cgst.'</td> 
  <td style="text-align:center;width:11%;font-size:10px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$rows_tax['gst'].'%</td> 
  <td style="text-align:center;width:11%;font-size:10px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$cgst.'</td> 
  <td style="text-align:center;width:11%;font-size:10px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">-</td> 
  <td style="text-align:center;width:11%;font-size:10px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">-</td> 
  <td style="text-align:center;width:21%;font-size:10px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$rows_tax['tproductamt'].'</td> 
  <td style="text-align:center;width:13%;font-size:10px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$TGT.'</td></tr>';
}


$htmlData .= '</table></td><td class="tb-row" style="width:39%; font-weight: normal;background-color:#fff;font-size:11px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:11px;text-align:right;"><table style="padding:8px;"><tr><td class="tb-row" style="width:60%; font-weight: normal;font-size:11px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;padding:15px;background-color:#ffff92;"><b>Gross Amount</b></td>  

<td class="tb-row" style="width:40%; font-weight: normal;font-size:11px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;padding:15px;background-color:#ffff92;">Rs. '.$product_amount.'</td></tr>';

$htmlData .= '<tr >  <td class="tb-row" style="width:60%; font-weight: normal;font-size:11px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:11px;text-align:right;"><b>Shipping Amount</b></td>  

<td class="tb-row" style="width:40%; font-weight: normal;font-size:11px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;padding:15px;">Rs. '.$shipping_amount.'</td></tr>';
if($discount_amount != '0'){
$htmlData .= '<tr > <td class="tb-row" style="width:60%; font-weight: normal;font-size:11px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:12px;text-align:right;"><b>Discount Amount</b></td>  

<td class="tb-row" style="width:40%; font-weight: normal;font-size:11px;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;padding:15px;">Rs. '.$discount_amount.'</td></tr>';
}

$htmlData .= '<tr ><td class="tb-row" style="width:60%; font-weight: normal;font-size:11px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:11px;text-align:right;"><b>IGST Amount</b></td>  

<td class="tb-row" style="width:40%; font-weight: normal;font-size:11px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;padding:15px;">Rs. 0/-</td></tr>';

$htmlData .= '<tr ><td class="tb-row" style="width:60%; font-weight: normal;font-size:11px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:11px;text-align:right;"><b>CGST Amount</b></td>  

<td class="tb-row" style="width:40%; font-weight: normal;font-size:11px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;padding:10px;">Rs. '.$stategst.'/-</td></tr>';

$htmlData .= '<tr ><td class="tb-row" style="width:60%; font-weight: normal;font-size:11px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:11px;text-align:right;"><b>SGST Amount</b></td>  

<td class="tb-row" style="width:40%; font-weight: normal;font-size:11px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;padding:15px;">Rs. '.$stategst.'/-</td></tr>';
$htmlData .= '<tr ><td class="tb-row" style="width:60%; font-weight: normal;font-size:11px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:11px;background-color:#ffff92;text-align:right;"><b>Net Amount</b></td>  

<td class="tb-row" style="width:40%; font-weight: normal;font-size:11px ;border: 1px solid #ddd;border-bottom: 1px solid #ddd;background-color:#ffff92;padding:15px;">Rs. '.$total_order_amount.'/-</td></tr></table>';

      $htmlData .= '</td></tr></table>';
 $htmlData .= '<table style="padding:10px;"><tr><td class="tb-row" style="width:100%; font-weight: normal;font-size:12px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:11px;text-align:left;line-height:16px;"><b><u>Terms & Conditions</u></b><li>1. Goods once sold cannot be taken back.</li><li>2. Pricing are defined in Indian Rupee (INR).</li><li>3. Subject to Chennai Jurisdiction only.</li><li>4. Interest @24% will be charged if the payment is not made within 5 days for B2B Customers. </li><li>5. Kindly inform damage stocks within 2 hours of Delivery.</li></td></tr></table>';

                $htmlData   .=  '</body></html>';

 $pdf->writeHTML($htmlData, true, false, true, false, '');

$pdf->lastPage();

$pdf_file_name = "<?=$name;?><?=$user_id;?>_VA<?=$order_id;?>.pdf";
$pdf->Output($pdf_file_name, 'I');
