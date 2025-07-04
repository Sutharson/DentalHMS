<?php 
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
include('config.php');
error_reporting(1);
include("header.php");
?>
<link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" src="js/tcal.js"></script>


<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main.php">Home >></a><a href="reports.php">Reports</a> >> Patient Account</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
	<form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> <fieldset><legend><b>Patient Account</b></legend>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
	 <tr>
    <td align="center">Branch:
	<label><select id="branchname" name="branchname"><option value=""></option>
	<?php  $sql=mysqli_query($dbcnx,"select branchname from branchinfo") or die("select error".mysqli_error());
	while($row=mysqli_fetch_array($sql,MYSQLI_ASSOC))
	{
	echo"<option value='{$row['branchname']}'>{$row['branchname']}</option>";
	}
	?> </label> &nbsp;&nbsp;
 
   Date:
	<label><input type="text" name="" class="tcal"/></label></td>
  </tr>
             <tr>            
            <td align="center"><label>
              <input type="submit"  name="submit" value="Search" />
              <input type="submit"  name="submit" value="Showall" />
            </label></td>
          </tr>           
        </table>
      </fieldset> </form>     
      <?php  if($emsg!='') echo $emsg; ?>
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
</table>
</div>
   
<?php  include("footer.php");?>