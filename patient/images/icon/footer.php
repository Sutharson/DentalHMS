<? 
@session_start();

$clinicname=$_SESSION['clinicname'];
include("config.php");
?>
<? $res=mysql_query("select facebook,twitter,in1,clinicname from pagesettings where clinicname='$clinicname'") or die("select error".mysql_error());
   $result=mysql_fetch_array($res);
   $resfacebook=$result['facebook'];
   $resin=$result['in1'];
   $restwitter=$result['twitter'];?>
   

<div id="footer">
<div class="footerinner">&copy; 2015, Find The Doctors.info All Rights Reserved.
 <div style="width:100px; padding-right:20px; float:right">
<? if($resfacebook=='active'){?><a href="https://www.facebook.com/" target="blank"><img src="images/icon/Facebook.png"  height="24" width="24" alt=""/><? }?>&nbsp; &nbsp;
<? if($resin=='active'){?><a href="http://www.in.com/" target="blank"><img src="images/icon/in.jpeg" height="24" width="24" alt="" /></a><? }?>&nbsp; &nbsp; 
<? if($restwitter=='active'){?><a href="https://twitter.com/" target="blank"><img src="images/icon/twitter.png"  height="24" width="24" alt="" /><? }?></a>
 </div>
</div>
</div>
<div class="time">
<noscript > <div align="center" style="width:140px; color: #261D00; font-weight:bold;"> <a style="font-size:10px; line-height:12px; padding:2px 0px; font-family:arial; text-decoration: none; color: #261D00;" href="#">&nbsp;&nbsp;</a></div> 
</noscript> 
<script type="text/javascript" src="http://localtimes.info/clock.php?cp3_Hex=FFB200&cp2_Hex=FFFFFF&cp1_Hex=261D00&fwdt=150&ham=0&hbg=1&hfg=0&sid=0&mon=0&wek=0&wkf=0&sep=0&continent=Asia&country=India&city=Agartala&widget_number=1000"></script>
</div>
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

