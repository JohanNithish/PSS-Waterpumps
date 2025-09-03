<?php include 'dilg/cnt/join.php';
$allData = $_POST['allData'];
$i = 1;
foreach ($allData as $key => $value) {
    $sql = "UPDATE subcategory SET sorting_order=".$i." WHERE id=".$value;
    $conn->query($sql);
    $i++;
echo $value;
}

?>