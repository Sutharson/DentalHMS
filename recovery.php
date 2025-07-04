<?php
session_start();
ini_set('session.bug_compat_warn',0);
ini_set('session.bug_compat_42',0);
error_reporting(1);
include('config.php');
//if(isset($_REQUEST['ip1']))
$email = $_REQUEST['email'];
$qu = mysqli_query($dbcnx,"select * from admin_login where email = '$email'");
$fe = mysqli_fetch_array($qu,MYSQLI_ASSOC);
$username = $fe['username'];
$password = $fe['password'];
$mobileno = $fe['mobileno'];
$mail = $fe['email'];
$subject = "Forgot Your Password or User Name?";
$messages = "Your User Name and Password for your OMS is,</br>User Name : $username</br>Password : $password";
$message = "Your User Name and Password for your OMS, User Name : $username,Password : $password";

if(isset($_REQUEST['send']) && $email==$mail && !empty($email))
{
	mail($email,$subject,$message);
	echo "<strong style='color:#00CC00'>Mail Sent Successfully</strong>";

  
     //user Email//
	  $ch = curl_init();
        $user="orangeonlineinformation@gmail.com:orange123";
		 
        $receipientno="<br>".$mobileno."<br>"; 
        $senderID="TEST SMS"; 
     $msgtxt="<br>".str_replace("</br>"," ",$message)."<br>"; 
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
	   header("location: index.php");
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body><form action="" method="post">
<table><tr>
<td>
Registerd Mail-Id:</td><td> <input type="text" name="email" /></td>
</tr>
<tr>
<td></td><td><input type="submit" name="send" value="Send"  /></td>

</form>
</body>
</html>