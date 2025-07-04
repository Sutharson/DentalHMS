<?php
error_reporting(1);
/**************************************start page nation function ************************************************/
function Pagenation($primaryid,$query,$condition,$max_record,$pagelinks)
{
/**************************************************************************************/
if (isset($_GET["page"])) {   $page  = $_GET["page"]; } else {  $page=1;  };
$DeviQuery=explode("from",$query);

$SubDeviQuery=explode("Order",$DeviQuery[1]);

if(empty($SubDeviQuery[1]))
  { 
     $SubDeviQuery=explode("limit",$SubDeviQuery[0]); 
  }
  
  $condition=getcondition();
  //echo $condition;

/**************************************************************************************/
     $sql ="SELECT COUNT($primaryid) From ".$SubDeviQuery[0];
	 
	// echo  $sql;

	 
	// $condition=$_SERVER['QUERY_STRING'];
	 
	// echo $query;
	 
	 //echo $newcondition;
	 $rs_result=mysqli_query($dbcnx, $sql);
	 $row =mysql_fetch_row($rs_result);
	 $total_records = $row[0]; 
	 $total_pages = ceil($total_records / $max_record); 
	 if($page < $pagelinks){ $plimit=$pagelinks; $start=1;}else{ $plimit=$page+1; $start=$page-2;}
	 
	 /**************************************************************************************/ 
		if($page >1 )
			{ 
		     $pre=$page-1;
			  echo "&nbsp;&nbsp;<a  class=page href=".$_SERVER['PHP_SELF']."?page=$pre&$condition><<</a>&nbsp;";
			}
	/**************************************************************************************/		
		 for ($i=1; $i<=$total_pages; $i++)
		  {
			if($page==$i) { echo "&nbsp;&nbsp;<b>$i</b>";}
			else{
				 if($i==$total_pages)
				   { 
					echo "&nbsp;&nbsp;<a class=page href=".$_SERVER['PHP_SELF']."?page=$i&$condition>$i</a>&nbsp;";
				   }
					else{ 
		                  if($i >= $start) 
							{  
							 if( $i <= $plimit  ){ echo "&nbsp;&nbsp;<a class=page href=".$_SERVER['PHP_SELF']."?page=$i&$condition>$i</a>&nbsp;"; }
							}
						} 
				 }
		  }		  
		  
	 /**************************************************************************************/
		 if($page < $total_pages )
			  {
			    $next=$page+1;
				echo "&nbsp;<a  class=page href=".$_SERVER['PHP_SELF']."?page=$next&$condition>>></a>&nbsp;";
				}
			  
}

/*************************************End Function Pagenation*************************************************/


/***************************************start function display data function***********************************************/

function Datadisplay($table_name,$Primaryid,$start_from,$max_record,$Pcondition,$sortorder,$pagelinks)
{
  //Note: Dont change as text From ,Order
 $query="select * From  $table_name ".$Pcondition." Order by $Primaryid $sortorder limit $start_from,$max_record";
 //$Exqutequery=mysqli_query($dbcnx, $query) or die("ExecuteError".mysql_error());
 return $query;
} 

function getcondition()
{
  $qstring=$_SERVER['QUERY_STRING'];
  $Execon=explode("&",$qstring);
  if(isset($_GET['page']))  { $sp=1; }else{ $sp=0;}
   for($p=$sp; $p < count($Execon); $p++)
     {
	   $condtion= $Execon[$p]."&";
	 
	 } 
	 return $condtion;
}


?>