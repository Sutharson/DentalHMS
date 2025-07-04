<?php
error_reporting(1);
include("config.php");
	
$per_page = 5;
$sqlc = "show columns from treatment_advised";
$rsdc = mysqli_query($dbcnx, $sqlc);
$cols = mysqli_num_rows($rsdc);
$page = $_REQUEST['page'];

$start = ($page-1)*5;
$sql = "select * from treatment_advised order by id limit $start,5";
$rsd = mysqli_query($dbcnx, $sql);
?>

<?php

while ($rows = mysqli_fetch_assoc($rsd, MYSQLI_ASSOC))
{
	$id = $rows['id'];
	?>
		
        <table height="39">
        <tr>
        <td width="150px"> <?php echo $rows['treatment'];?></td>
    
  <td><a href="update_treatment.php?treatment_id=<? echo $id; ?>"><img src="images/1349441595_document_edit.png" width="18" height="16"  /></a></td>
    <td><a href="delete_treatment.php?delete_id=<? echo $id; ?>"><img src="images/21466.png" width="18" height="16"  /></a></td>
    
   
  </tr></table>
       
	
	
<?php
}?>

<script type="text/javascript">
$(document).ready(function(){
	
	var Timer  = '';
	var selecter = 0;
	var Main =0;
	
	bring(selecter);
	
});

function bring ( selecter )
{	
	$('div.shopp:eq(' + selecter + ')').stop().animate({
		opacity  : '1.0',
		height: '60px'
		
	},300,function(){
		
		if(selecter < 6)
		{
			clearTimeout(Timer); 
		}
	});
	
	selecter++;
	var Func = function(){ bring(selecter); };
	Timer = setTimeout(Func, 20);
}

</script>