<?php
include('../connection.php');
   
    $sql=mysqli_query($dbcnx, "select areaname,area_id from area_info") or die("select error".mysqli_error());
    $res=mysqli_fetch_array($sql, MYSQLI_ASSOC);
    $area_id=$res['area_id'];
    echo $area_id;
    
?>