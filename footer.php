<?php

@session_start();

$username=$_SESSION['username'];

$clinicname=$_SESSION['clinicname'];

date_default_timezone_set("Asia/Calcutta");

include("config.php");

?>

<?php $res=mysqli_query($dbcnx, "select facebook,twitter,in1,username,news,clinicname from pagesettings where username='$username' and clinicname='$clinicname'") or die("select error".mysqli_error());

   $result=mysqli_fetch_array($res, MYSQLI_ASSOC);

   $resfacebook=isset($result['facebook']);

   $resin=isset($result['in1']);

   $restwitter=isset($result['twitter']);

    $resnews=isset($result['news']);
?>

<?php 
    
   $renews=mysqli_query($dbcnx, "select message,createddate from news  where status='Active' order by id asc") or die("select error".mysqli_error());

   $resultnews=mysqli_fetch_array($renews, MYSQLI_ASSOC);
   
   $resnewsmsg=isset($resultnews['message']);
   
   $cdate=date('Y-m-d');

   //#$// Need to fix - There is no online appointment table
   
//    $checkappt=mysqli_query($dbcnx, "select firstname,apptdate,time from online_appointment where apptdate='$cdate' and branch='$clinicname'") or die("select error".mysqli_error());
//    $checkapptvalue=mysqli_fetch_array($checkappt, MYSQLI_ASSOC);
//    $fname=$checkapptvalue['firstname'];
//    $apptd=$checkapptvalue['apptdate'];
//    $atime=$checkapptvalue['time'];
   

   ?>

<div align="left"><marquee  onmouseover="this.stop()" onmouseout="this.start()" scrollamount="5" direction="left to right" width="100%" height="50px" align="center"  bgcolor="#FFFFFF"><?php if($resnewsmsg!=''){?><img src="images/icon/news.png" height="20" width="50" /><b> <font color="#9966FF" style="font-size:22px;">Dms Updated News:</font><font style="font-size:22px;color:#FF0000"><b><? echo $resnewsmsg;?></b></font><b>.<?php }?><?php if($apptd!='' && $atime!=''){?> New Appointment Patient Name: <font color="#FF0000"><?php echo $fname;?></font> Time:<font color="#FF0000"><?php echo $atime;?>.</font>  </b><?php }?> </marquee></div>

<div id="footer">

<div class="footerinner">


&copy; 2017, Find The Doctors.info All Rights Reserved.

 <div style="width:140px; padding-right:10px; float:right">

<?php if($resfacebook=='active'){?><a href="https://www.facebook.com/" target="blank"><img src="images/icon/Facebook.png"  height="24" width="24" alt=""/></a><?php }?>&nbsp; &nbsp;

<?php if($resin=='active'){?><a href="http://www.in.com/" target="blank"><img src="images/icon/in.jpeg" height="24" width="24" alt="" /></a><?php }?>&nbsp; &nbsp; 

<?php if($restwitter=='active'){?><a href="https://twitter.com/" target="blank"><img src="images/icon/twitter.png"  height="24" width="24" alt="" /><?php }?></a>

<a style="cursor:pointer" onclick="window.open('chat','popup','width=810,height=450,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false>

<img src="images/chat.png" align="Live Chat" /> </a>



 </div>

</div>

</div>

<?php  $clinicname=$_SESSION['clinicname'];  if($clinicname!='cdc-tri'){?> <div class="time">

<noscript > <div align="center" style="width:140px; color: #261D00; font-weight:bold;"> <a style="font-size:10px; line-height:12px; padding:2px 0px; font-family:arial; text-decoration: none; color: #261D00;" href="#">&nbsp;&nbsp;</a></div> 

</noscript> 

<script type="text/javascript" src="http://localtimes.info/clock.php?cp3_Hex=FFB200&cp2_Hex=FFFFFF&cp1_Hex=261D00&fwdt=150&ham=0&hbg=1&hfg=0&sid=0&mon=0&wek=0&wkf=0&sep=0&continent=Asia&country=India&city=Agartala&widget_number=1000"></script>

</div><?php }?>

<script type="text/javascript">

jQuery("document").ready(function($){

var nav = $('#htwoone');

$(window).scroll(function () {

        if ($(this).scrollTop() > 88) {

            nav.addClass("nv-con");

        } else {

            nav.removeClass("nv-con");

        }

    });

 

});

	</script>
	 

</body>

</html>






