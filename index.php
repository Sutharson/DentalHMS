<?php
    session_start();
    ini_set('session.bug_compat_warn',0);
    ini_set('session.bug_compat_42',0);
    error_reporting(1);
    include('config.php');
    date_default_timezone_set("Asia/Calcutta"); 
    $t = date("H");
    //include("remainder_sms.php"); 
    $curdate = date("Y-m-d");
    $ydate=date('Y-m-d',strtotime("-1 days"));   
 

    //$date=mysqli_query("SELECT admin_id, createddate  from admin_login where createddate = '$curdate' ");  
    $sel_query = "SELECT admin_id, createddate  from admin_login where createddate = '$curdate' ";
    $date = mysqli_query($dbcnx, $sel_query);
    $datefun = mysqli_fetch_array($date, MYSQLI_ASSOC);
    $cur = $datefun['createddate'];
    if($curdate != $cur ){
      function rand_string( $length ) {

          $chars = "0123456789";
          return substr(str_shuffle($chars),0,$length);

      }
    $pass = rand_string(6);
    $mdate=date('Y-m-d H:i:s');

    // $update_query = "UPDATE admin_login SET password = '$pass' , createddate = '$curdate',modifieddate='$mdate' WHERE clinicname= 'cdc-brd' ";
    // $date = mysqli_query($dbcnx, $update_query);

    // $mobileno= 9543170890;
    // $message= "your password $pass by CDC-ADMIN";
    // $ch = curl_init();
    // $user="orangeonlineinformation@gmail.com:orange123";
    // $receipientno="<br>".$mobileno."<br>"; 
    // $senderID="CDCBRD"; 
    // $msgtxt="<br>".$message."<br>"; 
    // curl_setopt($ch,CURLOPT_URL,  "http://api.mVaayoo.com/mvaayooapi/MessageCompose");
    // curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    // curl_setopt($ch, CURLOPT_POST, 1);
    // curl_setopt($ch, CURLOPT_POSTFIELDS, "user=$user&senderID=$senderID&receipientno=$mobileno&msgtxt=$message");
    // $buffer = curl_exec($ch);  



          /************email***********/

        //send email
          /*$email = 'admin@chennaidental.com' ;
          $subject = "BROADWAY - PASSWORD " ;
          
          $message = "CDC- BROADWAY - $pass ,\n";

        
          mail("admin@chennaidental.com", $subject,$message, "From: $email" );
        */
        /************email***********/



          //   if(empty ($buffer))
          // { echo " buffer is empty "; }
          // else
          // {  } 
          //   curl_close($ch);
          //$emsg = '<small><b> Msg Has Been Sent!</b></small>';
          //echo $emsg;
}



        global $que;
        if(isset($_POST['action'])=="login")
        {
          $username=$_REQUEST['username'];
          $password=$_REQUEST['password'];
          $ip1=$_REQUEST['ip1'];

	         $sql_selquery="SELECT admin_id,username,password,role,clinicname,status  from admin_login where username='$username' and password='$password'  and status='Active'";              


          $ret=mysqli_query($dbcnx, $sql_selquery);
          $cnt=1;
          $row=mysqli_num_rows($ret);
          echo $row;
          if($row>0){
           
          while ($row=mysqli_fetch_array($ret, MYSQLI_ASSOC)) {

                $mobileno=$row['mobileno'];            
                $_SESSION['admin_id']=$row['admin_id'];
               echo $_SESSION['username']=$row['username'];
                $_SESSION['role']=$row['role'];
                echo $_SESSION['clinicname']=$row['clinicname'];
                $ip=$_SERVER['REMOTE_ADDR'];   

                $username = $row['username'];
                $clinicname = $row['clinicname'];

                
                //@header("location:main");
          }
        }      

            $ldate=date('Y-m-d H:i:s');


            $insq="insert into logreport set 
              username='$username',
              clinicname='$clinicname',
              status='Active',
              ip='192.168.1.1',
              logindate='$ldate'";
              //echo $insq;
              $que=mysqli_query($dbcnx, $insq) or die("Ins error".mysqli_error());

              $login=mysqli_query($dbcnx, "select loginsms from pagesettings where clinicname='$clinicname'") or die("select error".mysqli_error());             
              
              $datefun = mysqli_fetch_array($login, MYSQLI_ASSOC);
        
              $resl=$reslogin['loginsms'];
              if($que)
              {
                  $sql=mysqli_query($dbcnx, "select max(logid) as logid from logreport where username='$username' and clinicname='$clinicname'") or die("select error".mysqli_error());
                  $res=mysqli_fetch_array($sql, MYSQLI_ASSOC);

                  $res1=$res['logid']; 
                  $logid=$res1;
                  
                  $starttime="1";
                  $endtime="24";
                    if($starttime<=$t || $endtime<=$t )
                    {
                        @header("location:main");
                    }
                    else 
                    {
                      $emsg='<small><font color="#FF0000">YOUR ACCESS TIME IS 9 AM TO 10PM !</font></small>';
                    }
              
              }            
              else if($que && $username=="" && $password=="")
              {
                  $emsg='<small><font color="#FF0000">Please Enter Username And Password</font></small>';
              }
              else 
              {
                  $emsg='<small><font color="#FF0000">Please Enter Valid Username And Password</font></small>';
              }
      }
?>


<!DOCTYPE html>
<html>
<head>
<title>Dms Software</title>

<link href="css/style2.css" rel="stylesheet" type="text/css" />

<link rel="stylesheet" href="style.css" type="text/css" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/dark/style.css" title="styles1" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/red/style.css" title="styles2" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/orange/style.css" title="styles3" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/lightblue/style.css" title="styles4" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/green/style.css" title="styles5" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/brown/style.css" title="styles6" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/demo7/style.css" title="styles7" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/demo8/style.css" title="styles8" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/demo9/style.css" title="styles9" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/demo10/style.css" title="styles10" media="screen" />
<script type='text/javascript' src='script/jquery-1.6.2.min.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/jquery-ui-1.8.12.custom.min.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/jquery.fancybox-1.3.4.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/pirobox_extended.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/common.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/styleswitch.js?ver=3.2.1'></script>
<script src="Scripts/AC_RunActiveContent.js" type="text/javascript"></script>
</head>

<body>

<div class="hider"></div>
<div class="demo_wrap">
<p class="demo_text">SKINS</p>
	<ul class="demo_ul">
		<li class="demo_orange"><a href="" rel="styles1" class="styleswitch"></a></li>
		<li class="demo_green"><a href="" rel="styles2" class="styleswitch"></a></li>
		<li class="demo_per"><a href="" rel="styles3" class="styleswitch"></a></li>
		<li class="demo_blue"><a href="" rel="styles4" class="styleswitch"></a></li>
		<li class="demo_dark"><a href="" rel="styles5" class="styleswitch"></a></li>
		<li class="demo_lightgreen"><a href="" rel="styles6" class="styleswitch"></a></li>
		<li class="demo_7"><a href="" rel="styles7" class="styleswitch"></a></li>
		<li class="demo_8"><a href="" rel="styles8" class="styleswitch"></a></li>
		<li class="demo_9"><a href="" rel="styles9" class="styleswitch"></a></li>
		<li class="demo_10"><a href="" rel="styles10" class="styleswitch"></a></li>
	</ul>
</div>


<div class="home-posts">  
<div id="header">
<div class="shader">

<div class="headerinner"> 
<div>
<div class="logo">

<div style="padding-left:20px; float:right; height:95px;">
 
  <?php @session_start();
   $clinicname=$_SESSION['clinicname'];
  include("config.php");
  $sql=mysqli_query($dbcnx,"select bannerimage from bannerinfo where clinicname='$clinicname' and status='Active'") or die("select error".mysqli_error());
  $res=mysqli_fetch_array($sql, MYSQLI_ASSOC);
  $res1=$res['bannerimage'];
  //echo $res1;
  ?>
  <img style="border:double #FFFFFF; border-radius:10px;" src="images/<?php if($res1!=''){ echo $res1;}  else { echo "dmslogo.gif";}?>" width="100" height="70"/>
</div>

  <div style="font-size:10px; color:#FFFFFF"></div></div>
<div style="float:right; padding-right:13px;"><table width="100%" border="0" cellpadding="0" cellspacing="0">
            <tr>
              <td width="6%"  align="right" valign="top"></td>
              <td width="60%"  align="center" valign="top"  >&nbsp;</td>
              <td width="3%"  align="right" valign="top">&nbsp;</td>
              <td width="28%"  align="left" valign="top">&nbsp;</td>
          </tr>
        </table></div>
		<div style="padding-top:0px;
    float:left;height:50px; width:58%;">
    
    <h2 style="padding-top:26px;
    font-weight:bold;
    text-shadow:2px 2px #000;
    color:#FFFFFF; 
    font-size:40px;
    float:left;">&nbsp;</h2>
    
    </div>
    </div>
</div></div>
</div>

</div>

<div id="centercontent">
<br/><br/><br/>
<table width="74%" border="0" align="center" cellpadding="0" cellspacing="0">

  <tr>
    <td width="73%" class="righttop">&nbsp;</td>
  </tr>
  
  <tr>
    <td height="140"  align="center" valign="top" class="rightmid">
    
    <table width="100%" border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td>
		
<form name="cms" id="cms" method="post"  action="#" >
<input type="hidden" name="action" value="Login"/>
<div  align="center"  style="background:url(images/drr.png) 542px 2px no-repeat"> 
<div style="border:#0066FF 0px solid; width:500px; border-radius:10px; ">
<link href="css/popup.css" rel="stylesheet"/>

<table width=75% border="0" align="center" cellpadding="0" cellspacing="5" >
<tr>
<td height="5" colspan="3" align="left" valign="middle"> </td></tr>
<tr>
<tr>
<td height="36" colspan="3" align="left" valign="middle"><center><b><font size="+1">LOGIN</font></b></center></td></tr>
<tr>
<td width="76" align="left" valign="middle"><font style="Stencil"><strong>Username</strong></font></td>
<td colspan="2" align="left"><input type="text" name="username" autocomplete="off" width="" value="cdc-med" onCopy="return false" onPaste="return false" onDrag="return false" OnDrop="return false" ></td></tr>
<tr>
<td width="76" align="left" valign="middle"><font style="Stencil"><strong>Password</strong></font></td>
<td colspan="2" align="left"><input type="password" name="password" autocomplete="off" value="123456"  onCopy="return false" onPaste="return false" onDrag="return false" OnDrop="return false" ></td></tr>
<tr>
<td width="76" height="37"></td>
<td colspan="2" align="left" valign="middle"><input type="submit" name="submit" class="btn_01" value="Login"><br><a href="#overlay" id="button"><strong><small>Forgot your password?</small></strong></a></td>
<td colspan="2" align="left" valign="middle"></td>
</tr>
<tr><td width="76"></td>
<td width="37" align="left" valign="middle"><strong><a href="" style="text-decoration:none"></a></strong></td>
<td width="222" align="left" valign="middle">&nbsp;</td>
</tr>
<tr>
  <td></td>
  
</tr>
</table></DIV> <BR/></div><center><?php if($emsg!='') echo $emsg;?></center>
</form></td>
      </tr>
      
    </table></td>
  </tr>
  
  <tr>
    <td class="rightbot">&nbsp;</td>
  </tr>
</table>
</div>

<div id="overlay">            
   <div id="popup">
            <!-- ANY CONTENTS -->
        <?php
            $email = $_REQUEST['mail'];
            $qu = mysqli_query($dbcnx,"select * from admin_login where email = '$email' and status='Active'") or die("select error".mysqli_error());
            $fe = mysqli_fetch_array($qu, MYSQLI_ASSOC);
            $status=$fe['status'];
            //echo $status;
            $usernamex = $fe['username'];
            $passwordx = $fe['password'];
            $mobilenox = $fe['mobileno'];
            $mail = $fe['email'];
            $mailid="orangeoms@hotmail.com";
            $subject = "Forgot Your Password or User Name?";
            $messages = "Hai ".$usernamex.","."User Name :". $usernamex.","."Password"." :". $passwordx.","."For More Information Pls Contact: "."-".$mailid." ,"."Thank you.";
            $message = "Hai ".$usernamex.","."User Name :". $usernamex.","."Password"." :". $passwordx.","."For More Information Pls Contact: "."-".$mailid." ,"."Thank you.";
            //echo $email;


            if(isset($_REQUEST['email']) && $email==$mail && !empty($email))
            {
              mail($email,$subject,$messages);
              echo "<strong style='color:#00CC00'>Mail Sent Successfully</strong>";

                //user Email//
                $ch = curl_init();
                    $user="orangeonlineinformation@gmail.com:orange123";
                
                    $receipientno="<br>".$mobilenox."<br>"; 
                    $senderID="TEST SMS"; 
                    $msgtxt="<br>".str_replace("</br>"," ",$message)."<br>"; 
                    curl_setopt($ch,CURLOPT_URL,  "http://api.mVaayoo.com/mvaayooapi/MessageCompose");
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                    curl_setopt($ch, CURLOPT_POST, 1);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, "user=$user&senderID=$senderID&receipientno=$mobilenox&msgtxt=$message");

                  $buffer = curl_exec($ch);
                  if(empty ($buffer))
                    { echo " buffer is empty "; }
                    else
                    {  } 
                  curl_close($ch);
              
            }
            if($message=='' && $messages=='')
            {
            echo "<strong style='color:##CC0033'>Your Profile Is Inactive.Pls Contact Our Admin</strong>";
            }
        ?>
         <a href="#"><img class="close_button" src="images/close.png"/></a>
                
        <form class="login" method="post">

              <br /> <label>Enter Your e-Mail Address</label>
    
              <input style="width:400px;" type="text" tabindex="1" name="mail" class="input" placeholder="registered mail address only..."><br><br>
    
              
                  <input type="submit" name="email" value="Send..." tabindex="2">

        </form>
          </br>
      </div>
</div>

<div id="footer">
<div class="footerinner">&copy; 2015, Find The Doctors.info All Rights Reserved. <div style="width:100px; padding-right:20px; float:right">
<a href="https://www.facebook.com/" target="blank"><img src="images/icon/Facebook.png"  height="24" width="24" alt=""/></a>&nbsp; &nbsp; 
<a href="http://www.in.com/" target="blank"><img src="images/icon/in.jpeg" height="24" width="24" alt=""/></a>&nbsp; &nbsp; 
<a href="https://twitter.com/" target="blank"><img src="images/icon/twitter.png" height="24" width="24" alt=""/></a>
 </div>
</div>
</div>