<?php 
  session_start();
  $clinicname=$_SESSION['clinicname'];
  $username=$_SESSION['username'];
  error_reporting(1);

  include('config.php');
  include('header.php');

  if(isset($_POST['action'])=="submit")
  {
    $treatmentname1=$_POST['treatmentname1'];
    $cash1=$_POST['cash1'];
    $treatmentname2=$_POST['treatmentname2'];
    $cash2=$_POST['cash2'];
    $treatmentname3=$_POST['treatmentname3'];
    $cash3=$_POST['cash3'];
    $treatmentname4=$_POST['treatmentname4'];
    $cash4=$_POST['cash4'];
    $treatmentname5=$_POST['treatmentname5'];
    $cash5=$_POST['cash5'];
    $treatmentname6=$_POST['treatmentname6'];
    $cash6=$_POST['cash6'];
    $treatmentname7=$_POST['treatmentname7'];
    $cash7=$_POST['cash7'];
    $treatmentname8=$_POST['treatmentname8'];
    $cash8=$_POST['cash8'];
    $treatmentname9=$_POST['treatmentname9'];
    $cash9=$_POST['cash9'];
    $treatmentname10=$_POST['treatmentname10'];
    $cash10=$_POST['cash10'];
    $treatmentname11=$_POST['treatmentname11'];
    $cash11=$_POST['cash11'];
    $treatmentname12=$_POST['treatmentname12'];
    $cash12=$_POST['cash12'];
    $treatmentname13=$_POST['treatmentname13'];
    $cash13=$_POST['cash13'];
    $treatmentname14=$_POST['treatmentname14'];
    $cash14=$_POST['cash14'];

    echo $selected_query ="select * from treatmentcharges where username='$username' and clinicname='$clinicname' and treatmentname1='$treatmentname1' and treatmentname2='$treatmentname2' and treatmentname3='$treatmentname3' and treatmentname4='$treatmentname4' and treatmentname5='$treatmentname5'and treatmentname6='$treatmentname6' and treatmentname7='$treatmentname7' and treatmentname8='$treatmentname8' and treatmentname9='$treatmentname9' and treatmentname10='$treatmentname10' and treatmentname11='$treatmentname11' and treatmentname12='$treatmentname12' and treatmentname13='$treatmentname13' and treatmentname14='$treatmentname14'";

    $sql=mysqli_query($dbcnx, $selected_query) or die("select error".mysqli_error());

    $check=mysqli_num_rows($sql);
    if($check>0)
    {
      $emsg="<font color='#FF0000'>Record Already Exists</font>";
    }
    else
    {
      $clinicname=$_SESSION['clinicname'];
      $username=$_SESSION['username'];
      $ins="insert into treatmentcharges set
      username='$username',
      clinicname='$clinicname',
      treatmentname1='$treatmentname1',
      cash1='$cash1',
      treatmentname2='$treatmentname2',
      cash2='$cash2',
      treatmentname3='$treatmentname3',
      cash3='$cash3',
      treatmentname4='$treatmentname4',
      cash4='$cash4',
      treatmentname5='$treatmentname5',
      cash5='$cash5',
      treatmentname6='$treatmentname6',
      cash6='$cash6',
      treatmentname7='$treatmentname7',
      cash7='$cash7',
      treatmentname8='$treatmentname8',
      cash8='$cash8',
      treatmentname9='$treatmentname9',
      cash9='$cash9',
      treatmentname10='$treatmentname10',
      cash10='$cash10',
      treatmentname11='$treatmentname11',
      cash11='$cash11',
      treatmentname12='$treatmentname12',
      cash12='$cash12',
      treatmentname13='$treatmentname13',
      cash13='$cash13',
      treatmentname14='$treatmentname14',
      cash14='$cash14'
      ";
      $exqquery=mysqli_query($dbcnx, $ins) or die("insert error".mysqli_error());
      }

      if($exqquery){
        $emsg="<font color='#009933'>Record Successfully Saved</font>";
        echo"<script>window.location.href='managetreatmentcharges'</script>";
      }
    }
  
?>

<script type="text/javascript" src="jquery.validate.min.js"></script>
<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>

<?php 

include('menu.php');?>
<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none; font-size:11px;color: #000">Home >> </a><a href="managetreatments" style=" font-size:11px;text-decoration:none;color:#000">Manage Treatments</a><span style=" font-size:11px;"> >> New Treatment Charges</span></div><div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
    <div class="inner_title" ><div style="float:left; width:50%">New Treatment Charges</div></div>
  <center><? if($emsg!='') echo $emsg; ?></center>
	<form name="cms" id="cms" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> 
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
         	<tr><td><strong>Treatment Name & Charges</strong></td></tr>								
          <tr>
            <td><input type="text" name="treatmentname1" value="scaling" style="font-weight:bold;width:200px;">
            <input type="text" name="cash1"  value=""   style="font-weight:bold;width:60px;"/></td>
          </tr>
		  	
          <tr>
            <td><input type="text" name="treatmentname2" value="filling" style="font-weight:bold;width:200px;">
           <input type="text" name="cash2"  value="" style="font-weight:bold;width:60px;"/></td>
          </tr>
		  <tr>
            <td><input type="text" name="treatmentname3" value="ortho" style="font-weight:bold;width:200px;">
              <input type="text" name="cash3"  value="" style="font-weight:bold;width:60px;"/></td>
		  </tr>
		  
		  <tr>
            <td><input type="text" name="treatmentname4" value="flap surgery" style="font-weight:bold;width:200px;">
            <input type="text" name="cash4"  value="" style="font-weight:bold;width:60px;"/></td>
		  </tr>
		  
		   <tr>
            <td><input type="text" name="treatmentname5" value="extraction" style="font-weight:bold;width:200px;">
            <input type="text" name="cash5" value=""  style="font-weight:bold;width:60px;"/></td>
		   </tr>
		   <tr>
            <td><input type="text" name="treatmentname6" value="teeth whitening" style="font-weight:bold;width:200px;">
           <input type="text" name="cash6"  value="" style="font-weight:bold;width:60px;"/></td>
		   </tr>
		  <tr>
            <td><input type="text" name="treatmentname7" value="rct" style="font-weight:bold;width:200px;">
           <input type="text" name="cash7"  value="" style="font-weight:bold;width:60px;"/></td>
		  </tr>
		  
		   <tr>
            <td><input type="text" name="treatmentname8" value="prosthesis" style="font-weight:bold;width:200px;">
            <input type="text" name="cash8"  value="" style="font-weight:bold;width:60px;"/></td>
		   </tr>
		   <tr>
            <td><input type="text" name="treatmentname9" value="esthetic" style="font-weight:bold;width:200px;">
         <input type="text" name="cash9"  value="" style="font-weight:bold;width:60px;"/></td>
		   </tr>
		  <tr>
            <td><input type="text" name="treatmentname10" value="splinting" style="font-weight:bold;width:200px;">
            <input type="text" name="cash10"  value="" style="font-weight:bold;width:60px;"/></td>
		  </tr>
		  
		   <tr>
            <td><input type="text" name="treatmentname11" value="consultation" style="font-weight:bold;width:200px;">
            <input type="text" name="cash11"  value="" style="font-weight:bold;width:60px;"/></td>
		   </tr>
		   <tr>
            <td><input type="text" name="treatmentname12" value="OPG" style="font-weight:bold;width:200px;"></strong>
            <input type="text" name="cash12"  value="" style="font-weight:bold;width:60px;"/></td>
		   </tr>
		  <tr>
            <td><input type="text" name="treatmentname13" value="IOPA" style="font-weight:bold;width:200px;">
             <input type="text" name="cash13"  value="" style="font-weight:bold;width:60px;"/></td>
		  </tr>
		  <tr>
            <td><input type="text" name="treatmentname14" value="impression" style="font-weight:bold;width:200px;">
             <input type="text" name="cash14"  value="" style="font-weight:bold;width:60px;"/></td>
		  </tr>
		 <tr><td><input type="submit" name="submit"  value="Save"   style="font-weight:bold;width:70px;"/></td>
		    </tr>
		    
		   
		  
        </table>
      </form> </td>
  </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>