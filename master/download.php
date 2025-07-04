<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
include('config.php');
include("header.php");
if(isset($_GET['action'])&&($_GET['action']=="submit"))
{
  $id =$_GET['id'];
  
  $sql=mysqli_query($dbcnx,"select * from import_data where id='$id'")or die("select error".mysqli_error());
  $result=mysqli_fetch_array($sql,MYSQLI_ASSOC);
  $cname = $result['clinicname'];
  $result1=$result['status'];
  $file = $result['file'];
 
  $qu = mysqli_query($dbcnx,"select * from admin_login where clinicname = '$cname'");  
  $fet = mysqli_fetch_array($qu,MYSQLI_ASSOC);
   $mobileno=$fet['mobileno'];
    
	
   if($result1=='Active')
  {
  $delsql="update import_data set status='Inactive' where id='$id'";
  $delquery=mysqli_query($dbcnx,$delsql) or die("Master Information Update Error".mysqli_error());
  }
  else 
  {
  $delsql="update import_data set status='Active'  where id='$id'";
  $delquery=mysqli_query($dbcnx,$delsql) or die("Master Information Update Error".mysqli_error());
  
   
   
     
  $message="Your uploaded file $file  will be updated with in 1 hour.";
     //user Email//
	  $ch = curl_init();
        $user="orangeonlineinformation@gmail.com:orange123";
		 
        $receipientno="<br>".$mobileno."<br>"; 
        $senderID="TEST SMS"; 
     $msgtxt="<br>".$message."<br>"; 
       curl_setopt($ch,CURLOPT_URL,  "http://api.mVaayoo.com/mvaayooapi/MessageCompose");
       curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
       curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "user=$user&senderID=$senderID&receipientno=$mobileno&msgtxt=$message");
       $buffer = curl_exec($ch);
       if(empty ($buffer))
    { echo " buffer is empty "; }
     else
     {  } 
       curl_close($ch);
		$emsg = '<small><b> Msg Has Been Sent!</b></small>';
			
  
  }
  }
 
?>



<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000000">Dashboard >> </a>Export Data</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
    
   <td align="left" valign="top" class="rightmidlarge">
   <div class="inner_title" ><div style="float:left; width:50%">Export Data</div></div>
   
<br/>
   
	<div  style="width:120px;  display:block"  ><table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td align="center"></td>
    <td align="center"></td>
  </tr>
  
</table>
</div>
	<form name="" action="#" method="post">
 <table width="100%"  cellpadding="0" cellspacing="0" border="0" align="center">
              <tr class="headtr">
			  <td width="20%" class='heading1'>&nbsp;<b>Clinic Name</b></td>
              <td width="10%" class='heading1'>&nbsp;<b>User Name</b></td>
			   <td width="30%" class='heading1'>&nbsp;<b>File Name</b></td>
               <td width="15%" class='heading1'>&nbsp;<b>Date</b></td>
				   <td width="15%" class='heading1'>&nbsp;<b>Download</b></td>
				     <td width="10%" class='heading1'>&nbsp;<b>Status</b></td>
                    
              </tr>
        	</table>
            
         <table width="100%" border="0"   align="center" cellpadding="0" cellspacing="0" style="border-left:1px solid #dddddd;border-right:1px solid #dddddd">
 <?php
 mysqli_query($dbcnx,"DROP TABLE uploadedfiles");
		 
    if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
	mysqli_query($dbcnx,"SET SQL_BIG_SELECTS=1"); 
 $query = "create table uploadedfiles(select admin_name,clinicname,file,date,status,id from import_data)";
  $result=mysqli_query($dbcnx,$query)or die("error creating uploadedfiles table".mysqli_error());
    $tbl_name="uploadedfiles";    
    $targetpage = "download";   
                  
      include('pagefunction.php');
	   $check=mysqli_num_rows($result);
						if($check==0)
						{
						$Msg="No Records Found!";
		                    }else{					
 while($fe = mysqli_fetch_array($result,MYSQLI_ASSOC))
 {
 $name = $fe['admin_name'];
 $clinicname = $fe['clinicname'];
 $photo = $fe['file'];
 $date = $fe['date'];
 $status = $fe['status'];
 $id2 = $fe['id'];
 						  echo "<tr class='headinnertr'>
								  <td class='headinnerpad' width='20%'>$clinicname</td>
										   <td class='headinnerpad' width='10%'>$name</td>
										    <td class='headinnerpad' width='30%'>$photo</td>
											 <td class='headinnerpad' width='15%'>$date</td>
											 											 <td  class='headinnerpad' width='15%'><a href=\"../images/uploaded/import/$photo\"><img  src='images/1362758165_download.png' height = '20' width = '20'  /></a></td>

											 <td class='headinnerpad' width='10%'><a href=\"download?action=submit&id=$id2\" style='text-decoration:none'>$status</a></td>
										 					 	
										
								</tr>";
 }
	}					
					
				?>
 
 
        	
     
		
       
         
        </table>
      <center> <?php  $emsg=''; if($emsg!='') echo $emsg; ?></center> </form> 
	   <?=$pagination ?> 
   </td>
   
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
<?php include('footer.php');?>