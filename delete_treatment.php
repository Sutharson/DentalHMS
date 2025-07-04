<script>
alert("Deleted Successfull");
location = "treatment_advised.php";
</script>
<?php
      /* Database connection */
      include('config.php');
	  error_reporting(1);
      $del = $_REQUEST['delete_id'];
      if(isset($del)){
          
          $sql = 'DELETE FROM treatment_advised where id="'.$del.'"';
          mysqli_query($dbcnx, $sql);
		  
      } 
      else { echo 'Error'; }
     ?>