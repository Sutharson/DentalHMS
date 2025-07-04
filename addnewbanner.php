
  <?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
$username=$_SESSION['username'];
$clinicname=$_SESSION['clinicname'];
include('config.php');
include('header.php');
$address=$_POST['address'];
$clinicname=$_POST['clinicname'];
$createddate=$_POST['createddate'];
$createdperson=$_POST['createdperson'];
$status=$_POST['status'];
$file = $_FILES ['bannerimage'];
$file1=$_FILES['theme'];
$name1 = $file ['name'];
$type = $file ['type'];
$size = $file ['size'];

$tmppath = $file ['tmp_name']; 
$name2 = $file1['name'];
$type1 = $file1['type'];
$size1= $file1['size'];
$tmppath1 = $file1 ['tmp_name']; 
//echo $name1,$name2;


$sql=mysqli_query($dbcnx, "select * from bannerinfo where clinicname='$clinicname'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql);

$clinicname=$_SESSION['clinicname'];
if(isset($_POST['action'])=="Register")
{
$clinicname=$_SESSION['clinicname'];
if(isset($name1) && empty($name2) && $res==0)
{
if((move_uploaded_file($tmppath, 'images/uploaded/bannerimages/'.$name1)))//image is a folder in which you will save image
{
$ins="insert into  bannerinfo set
                  
				  address='$address',
				   bannerimage='$name1',
				  createdperson='$username',
				  status='Inactive',
				   clinicname='$clinicname'
				  ";
				   }
}
elseif(isset($name1) && empty($name2) && $res==1)
{
if((move_uploaded_file($tmppath, 'images/uploaded/bannerimages/'.$name1)))//image is a folder in which you will save image
{
$ins="update bannerinfo set
                  
				  address='$address',
				   bannerimage='$name1',
				  createdperson='$username',
				  status='Inactive'
				   where clinicname='$clinicname'
				  
				  
				   ";
				   }
}
elseif(isset($name2) && empty($name1) && $res==0)
{
	if((move_uploaded_file($tmppath1, 'images/uploaded/themes/'.$name2)))//image is a folder in which you will save image
{
$ins="insert into  bannerinfo set
                  
				  address='$address',
				 
				   theme='$name2',
				  createdperson='$username',
				  status='Inactive',
			clinicname='$clinicname'
				  
				  
				   ";
				   }
}
elseif(isset($name2) && empty($name1) && $res==1)
{
	if((move_uploaded_file($tmppath1, 'images/uploaded/themes/'.$name2)))//image is a folder in which you will save image
{
$ins="update bannerinfo set
                  
				  address='$address',
				 
				   theme='$name2',
				  createdperson='$username',
				  status='Inactive'
				   where clinicname='$clinicname'
				  
				  
				   ";
				   }
}
elseif(isset($name2) && isset($name1) && $res==1)
{
	if((move_uploaded_file($tmppath1, 'images/uploaded/themes/'.$name2)))//image is a folder in which you will save image
{
$ins="update bannerinfo set
                  
				  address='$address',bannerimage='$name1',
				   theme='$name2',
				  createdperson='$username',
				  status='Inactive'
				   where clinicname='$clinicname'
				  
				  
				   ";
				   }
}
elseif(isset($name2) && isset($name1) && $res==0)
{
	if((move_uploaded_file($tmppath1, 'images/uploaded/themes/'.$name2)) && (move_uploaded_file($tmppath, 'images/uploaded/bannerimages/'.$name1)) )//image is a folder in which you will save image
{
$ins="insert into bannerinfo set
                  
				  address='$address',bannerimage='$name1',
				   theme='$name2',
				  createdperson='$username',
				  status='Inactive',
				  clinicname='$clinicname'
				  				   ";
			   
				   }
}
$exqquery=mysqli_query($dbcnx, $ins) or die("Banner Information insert error".mysqli_error());
}	
if($exqquery)
{
$emsg="<font color='#009900'>Banner information Successfully Saved</font>";
echo"<script>window.location.href='managebanners'</script>";
}

		  
?>

<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>
<script type="text/javascript" src="jquery.vali date.min.js"></script>
<style>
.error {
    color: #FB3A3A;
    display: inline-block;
    
	padding: 0;
    text-align: left;
   
}
</style>
<script type="text/javascript" src="js/vali dation.js"></script>
<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="managebanners" style="text-decoration:none;color:#000">Manage Banners</a> >> New banner Information</div><div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <form name="cms"  id="cms" action="#" method="post" onsubmit="return validate()" enctype="multipart/form-data">
<input type="hidden" name="action" value="Register"/><div class="inner_title" >New Banner Details</div>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
        
			
				
			 <tr>
            <td width="26%"><strong>Clinicname</strong></td>
            <td width="74%"><label><input type="text" name="clinicname" value="<?php $clinicname=$_SESSION['clinicname'];
echo $clinicname; ?>" readonly=""/>
			</label></td>
			</tr>
			 <tr>
            <td width="26%"><strong>Address</strong></td>
            <td width="74%"><label><textarea name="address"  rows="5" cols="5" placeholder="address"/><?php echo $resadd['address'];?></textarea>
			</label></td>
			</tr>
			 <tr>
            <td width="26%"><strong>Banner Image</strong></td>
            <td width="74%"><label><input type="file" name="bannerimage"/>
			</label></td>
			</tr>
			 <tr>
            <td width="26%"><strong>Background Theme</strong></td>
            <td width="74%"><label><input type="file" name="theme"/>
			</label></td>
			</tr>
			
		
            <tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="Register" value="Register"  onclick="window.reload()"/>&nbsp;&nbsp;
             <a href="managedoctors" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
            </td>
          </tr>
        </table>
    </form><center><? if($emsg!='') echo $emsg; ?></center>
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




















