<?php
    session_start();

    if(empty($_SESSION['username']))
    echo"<script>window.location.href='index'</script>";

    if(empty($_SESSION['clinicname']))
    echo"<script>window.location.href='index'</script>";	

    error_reporting(1); 				 

    $clinicname=$_SESSION['clinicname'];

    include('config.php');
    include("header.php");
      
    if(isset($_GET['action'])&&($_GET['action']=="submit"))
      {
      $did =$_GET['doctorid'];
      $sql=mysqli_query($dbcnx, "select status from doctorinfo where doctorid='$did'")or die("select error".mysqli_error());
      $result=mysqli_fetch_array($sql, MYSQLI_ASSOC);
      $result1=$result['status'];
        if($result1=='Active')
          {
            $delsql="update doctorinfo set status='Inactive' where doctorid='$did'";
            $delquery=mysqli_query($dbcnx, $delsql) or die("Doctor Profile Information Update Error".mysqli_error());
          }
          else 
          {
            $delsql="update doctorinfo set status='Active'  where doctorid='$did'";
            $delquery=mysqli_query($dbcnx, $delsql) or die("Doctor Profile Information Update Error".mysqli_error());
          }
      }
?>

<?php include('menu.php');?>

<div id="centercontent">
  <div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home  >></a><a href="clinicmanagement" style="text-decoration:none;color:#000"> Clinicmanagement</a> >> Manage Doctors</div>
    <div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
              <table width="100%" border="0" cellpadding="0" cellspacing="0">
                <tr>   
                  <td width="73%" class="righttoplarge">&nbsp;</td>
                </tr>
                <tr>
                  <td align="left" valign="top" class="rightmidlarge">
    <div class="inner_title" >
      <div style="float:left; width:50%">Manage Doctors Details</div>
          <div  style="float:left; width:50%">
	           <div style="float:right;border:0px solid #666666; width:100px;"><a href="totaldoctor" style="text-decoration:none"><img src="images/printButton.gif" /></a></div>
                <div  style="float:right; border:0px solid #666666; width:125px;"><div style="width:40px; float:left"><a href="addnewdoctor" style="text-decoration:none"><img src="images/doctor.png" width="34" height="22" /></a></div>
                    <a href="addnewdoctor" style="text-decoration:none"><div style="width:80px;border:0px solid #666666; float:left; line-height:normal; font-size:13px;">Add New</div></a></div>
               </div>
            </div>
   	  <form name="" action="#" method="post">
	        <table width="100%"  cellpadding="0" cellspacing="0" border="0" align="center">
              <tr class="headtr">
			            <td width="25%" class='heading1'>&nbsp;<b>Doctor Name</b></td>
			                <td width="25%" class='heading1'>&nbsp;<b>Created Date</b></td>
				                  <td width="25%" class='heading1'>&nbsp;<b>Modified Date</b></td>
				                      <td width="15%" class='heading1'>&nbsp;<b>Status</b></td>
					                        <td width="10%" class='heading1'>&nbsp;<b>Manage</b></td>
              
              </tr>            
          </table>
		      <table width="100%" border="0" cellpadding="0" cellspacing="0" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd'>
             <?php
                session_start();
                $clinicname=$_SESSION['clinicname'];    
                  if(isset($_POST['name']))
                      $names = explode(" ", $_POST['name']);

                    $query1="SELECT *
                      FROM doctorinfo  where clinicname='$clinicname'";
                      $result=mysqli_query($dbcnx,  $query1)or die("Select error".mysqli_error());
                      $tbl_name="doctorinfo";    
                      $targetpage = "managedoctors";     //your file name  (the name of this file)
                      //how many items to show per page

	                //include("docpagefunction.php");   //$//
			
                    //how many items to show per page
                        $check=mysqli_num_rows($result);
	 
                        if($check==0)
                        {
                          $Msg="No Records Found!";
                                  echo "<div>". $Msg ."</div>";
                        }
                        else
                        {	
                          while($row=mysqli_fetch_array($result, MYSQLI_ASSOC))
                            {  
                              $doctorid=($row['doctorid']);
                              $doctorname=($row['doctorname']);
                              $createddate=($row['createddate']);
                              $modifieddate=($row['modifieddate']);
                              $status=($row['status']);								
								 				  
                                echo " 
                                <tr class='headinnertr'>
                                  <td class='headinnerpad' width='25%'>$doctorname</td>
                                  <td class='headinnerpad' width='25%'>$createddate</td>
                                  <td class='headinnerpad' width='25%'>$modifieddate</td>
                                  <td class='headinnerpad' width='15%'><a href=\"managedoctors?action=submit&doctorid=$doctorid\" style='text-decoration:none'>$status</a></td>	
                                  <td class='headinnerpad' width='10%'><a href=\"editdoctordetails?doctorid=$doctorid\" style='text-decoration:none'><img src='images/1349441595_document_edit.png' height='18' width='18'></a></td>                            
                                </tr>"; 						
						                  }
					            }
				          ?>         
            </table>
                <center> <?php if($emsg!='') echo $emsg; ?></center> </form><?=$pagination ?> 
	
	          </td>
         </tr>
          <tr>
             <td class="rightbotlarge">&nbsp;</td>
         </tr>  
  </table>
</div>

 <script type="text/javascript">
    $().ready(function() {
        $('#Settings').addClass('active');
      });
</script>

<? include("footer.php");?>
