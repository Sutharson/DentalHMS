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

  if(isset($_POST['action'])=="Register")
    {
      $registerno=$_POST['registerno'];
      $doctorname=strtoupper($_POST['doctorname']);
      $clinicname=$_POST['clinicname'];
      $address=$_POST['address'];
      $mobileno=$_POST['mobileno'];
      $email=$_POST['email'];
      $createddate=$_POST['createddate'];
      $createdperson=$_POST['createdperson'];
      $status=$_POST['status'];

      $sql=mysqli_query($dbcnx, "select doctorname,clinicname from doctorinfo where doctorname='$doctorname' and clinicname='$clinicname'") or die("select error".mysqli_error());     
      $result=mysqli_num_rows($sql);

      if($result>0)
        {
          $emsg="<font color='#CC3300'>Doctor Information Already Exists</font>";
        }
        else if($doctorname!='' && $result==0)
        {

          $ins="insert into doctorinfo set 
				  doctorname='$doctorname',
				  registerno='$registerno',
				  clinicname='$clinicname',
				  address='$address',
				  mobileno='$mobileno',
				  email='$email',
				  createddate=date('Y-M-D'),
				  createdperson='$username',
				  status='Inactive' ";

            $exqquery=mysqli_query($dbcnx, $ins) or die("Doctor Information insert error".mysqli_error());
          }
          else{}

          if($exqquery)
          {
            $emsg="<font color='#009900'>Doctor Profile information Successfully Saved</font>";
            echo"<script>window.location.href='managedoctors'</script>";
          }
    }	
?>



<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>
<script type="text/javascript" src="jquery.valid ate.min.js"></script>

<style>
  .error {

      color: #FB3A3A;
      display: inline-block;
      padding: 0;
      text-align: left;
      }
</style>

<script type="text/javascript" src="js/validation.js"></script>

<?php include('menu.php');?>

<div id="centercontent">

    <div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="managedoctors"
            style="text-decoration:none;color:#000">Manage Doctors</a> >> New doctor Information</div>
    <div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">

            <img src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back" /></a></div>

    <table width="100%" border="0" cellpadding="0" cellspacing="0">

        <tr>

            <td width="73%" class="righttoplarge">&nbsp;</td>

        </tr>

        <tr>

            <td align="left" valign="top" class="rightmidlarge">

                <form name="cms" id="cms" action="#" method="post" onsubmit="return validate()">

                    <input type="hidden" name="action" value="Register" />



                    <div class="inner_title">
                        <div style="float:left; width:50%">New Doctor Details </div>
                    </div>



                    <table width="100%" border="0" cellpadding="0" cellspacing="5">





                        <tr>

                            <td width="26%"><strong>Doctor Name</strong></td>

                            <td width="74%"><label><input type="text" name="doctorname" value=""
                                        placeholder="Doctor Name" maxlength="20" />

                                </label>
                                <div id="msg1" style="color:#FF0000"></div>
                            </td>

                        </tr>

                        <tr>

                            <td width="26%"><strong>Clinic Name</strong></td>

                            <td width="74%"><label><input type="text" name="clinicname" value="<?php echo $clinicname;?>"
                                        placeholder="Clinic Name" readonly="" />

                                </label></td>

                        </tr>

                        <tr>

                            <td width="26%"><strong>Register No</strong></td>

                            <td width="74%"><label><input type="text" name="registerno" value=""
                                        placeholder="Register No" maxlength="20" />

                                </label></td>

                        </tr>



                        <tr>

                            <td width="26%"><strong>Address</strong></td>

                            <td width="74%"><label><textarea name="address" rows="5" cols="15" placeholder="Address"
                                        maxlength="150"></textarea>

                                </label></td>

                        </tr>

                        <tr>

                            <td width="26%"><strong>Mobile No</strong></td>

                            <td width="74%"><label><input type="text" name="mobileno" value="" placeholder="Mobile No"
                                        maxlength="10" />

                                </label>
                                <div id="msg2" style="color:#FF0000"></div>
                            </td>

                        </tr>

                        <tr>

                            <td width="26%"><strong>Email</strong></td>

                            <td width="74%"><label><input type="text" name="email" value="" placeholder="Email" />

                                </label>
                                <div id="msg3" style="color:#FF0000"></div>
                            </td>

                        </tr>





                        <tr>

                            <td>&nbsp;&nbsp;</td>

                            <td><input type="submit" name="Register" value="Register" />&nbsp;&nbsp;

                                <a href="managedoctors" style="text-decoration:none"><input type="button" name="Cancel"
                                        value="Cancel" /></a>

                            </td>

                        </tr>

                    </table>

                    </fieldset>
                </form>
                <center>
                    <? if($emsg!='') echo $emsg; ?>
                </center>

            </td>

        </tr>



        <tr>



            <td class="rightbotlarge">&nbsp;</td>

        </tr>



    </table>

</div>

<script language="javascript">
function validate()

{

    var str = true;

    document.getElementById("msg1").innerHTML = "";

    document.getElementById("msg2").innerHTML = "";

    document.getElementById("msg3").innerHTML = "";

    var name = /^\w+([\s\.-]?\w+)*$/;

    if (!(document.cms.doctorname.value.match(name)))

    {

        document.getElementById("msg1").innerHTML = "Pls Enter Valid Doctor Name";

        str = false;

    }

    if (document.cms.doctorname.value == '')

    {

        document.getElementById("msg1").innerHTML = "Pls Enter Your Doctor Name";

        str = false;

    }

    var number = /^[1-9]{1}[0-9]{9}$/;

    if (!(document.cms.mobileno.value.match(number)))

    {

        document.getElementById("msg2").innerHTML = "Pls Enter Valid Mobile No";

        str = false;

    }

    if (document.cms.mobileno.value == '')

    {

        document.getElementById("msg2").innerHTML = "Pls Enter Your Mobile No";

        str = false;

    }

    var validate_char = /^[\w\-\.\+]+\@[a-zA-Z0-9\.\-]+\.[a-zA-z0-9]{2,4}$/;

    if (!document.cms.email.value.match(validate_char))

    {

        document.getElementById("msg3").innerHTML = "Pls Enter Valid Email";

        str = false;

    }

    if (document.cms.email.value == '')

    {

        document.getElementById("msg3").innerHTML = "Pls Enter Your Email";

        str = false;

    }

    return str;

}
</script>

<script type="text/javascript">
$().ready(function() {

    $('#Settings').addClass('active');

});
</script>





<? include("footer.php");?>