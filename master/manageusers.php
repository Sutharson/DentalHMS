<?php 
session_start();
include 'header.php'; 
include 'config.php';
?>




<div id="centercontent">
<div class="smallmenu"><a href="main.php">Home >> </a>Manage Users</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;	</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> 
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
        <tr>
    
    <td width="78"><a href="newuser.php"><img src="images/icon/user-group-new.png" /></a>
    <a href="newuser.php"><label><h4><strong>New User</strong></h4></label></a></td>
	
	<td width="78"><a href="activeusers.php"><img src="images/icon/active users.png" /></a>
    <a href="activeusers.php"><label><h4><strong>Active Users</strong></h4></label></a></td>
  </tr>
  <tr>
  
    <td width="77"><a href="finduser.php"><img src="images/icon/user search.png" /></a>
<a href="finduser.php"><label><h4><strong>Old Users</strong></h4></label></a></td>
    
    <td width="78"><a href="activationqueue.php"><img src="images/icon/activation queue.png" /></a>
    <a href="activationqueue.php"><label><h4><strong>Activation Queue</strong></h4></label></a></td>
     </tr>
	  <tr>
  
    <td align="left" valign="top" class="rightmidlarge"><a href="finduser.php" style="text-decoration:none"><img src="images/icon/total users.png"/> <h4><strong>Total Users:<?php $sql=mysqli_query($dbcnx, "select * from admin_login") or die("select error".mysqli_error());
	echo $res=mysql_num_rows($sql);?></strong></h4></a>
    
    <td width="78"><a href="activationqueue.php"><img src="images/icon/activation queue.png" /></a>
    <a href="activationqueue.php"><label><h4><strong>Activation Queue</strong></h4></label></a></td>
     </tr>
	
			 
		        
        </table>
      </form>
      
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>


      
      
      
      
<?php include('footer.php');?>