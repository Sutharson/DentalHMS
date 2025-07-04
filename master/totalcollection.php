<?php session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";

error_reporting(0);
include("config.php");

$username=$_SESSION['username'];

date_default_timezone_set('Asia/Calcutta');

$x=date('d-m-Y',strtotime('first day of this month'));
	//echo $x;
	$y=date('d-m-Y',strtotime('last day of this month'));
	//echo $y;
?>


<body onLoad="window.print();">

  <div align="center"><h1>Total Collection----<?php 
   echo $z=date('d-m-Y'); $z1=date('d-m-Y',strtotime('-1 days')); $z2=date('d-m-Y',strtotime('-2 days'));?><br />
</h1></div>	
  <table width="100%" border="1" cellspacing="0" cellpadding="0" align="center">
  <tr>
  <td bgcolor="#CCCCFF" width:"30%"><font size="+1"><?php echo $z;?></font></td>
  <td bgcolor="#CCCCFF"  width:"15%"><font size="+1">Cash</font></td>
  <td bgcolor="#CCCCFF"  width:"10%"><font size="+1">Card</font></td>
  <td bgcolor="#CCCCFF"  width:"15%"><font size="+1">Total</font></td>
  <td bgcolor="#CCCCFF"  width:"10%"><font size="+1">Expense</font></td>
  <td bgcolor="#CCCCFF"  width:"10%"><font size="+1">Cash box</font></td>
  <td bgcolor="#CCCCFF"  width:"10%"><font size="+1">Emergency Cash</font></td>
  </tr>
    <tr>
  <td bgcolor="#FFFFCC"><font size="+1">CDC-ECR</font></td>
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a=mysqli_query($dbcnx, "select sum(amount) as cash from payment_history where clinicname='cdc-ecr' and date between '$x' and '$z2' and paymenttype='Cash'") or die("select error".mysqli_error());
  $b=mysqli_fetch_array($a, MYSQLI_ASSOC); echo $c=$b['cash'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a1=mysqli_query($dbcnx, "select sum(amount) as card from payment_history where clinicname='cdc-ecr' and date between '$x' and '$z2' and paymenttype='Card'") or die("select error".mysqli_error());
  $b1=mysqli_fetch_array($a1, MYSQLI_ASSOC); echo $c1=$b1['card'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a2=mysqli_query($dbcnx, "select sum(amount) as total from payment_history where clinicname='cdc-ecr' and date between '$x' and '$z2' and paymenttype='Cash' or  paymenttype='Card'") or die("select error".mysqli_error());
  $b2=mysqli_fetch_array($a2, MYSQLI_ASSOC); echo $c2=$b2['total'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a3=mysqli_query($dbcnx, "select expense,er,clinicname,date  from dailysheet where clinicname='cdc-ecr'  and date between '$x' and '$y' ") or die("select error".mysqli_error());
  $b3=mysqli_fetch_array($a3, MYSQLI_ASSOC); echo $c3=$b3['expense'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a4=mysqli_query($dbcnx, "select cb,clinicname,date  from dailysheet where clinicname='cdc-ecr' and date='$z'") or die("select error".mysqli_error());
  $b4=mysqli_fetch_array($a4, MYSQLI_ASSOC); echo $c4=$b4['cb'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a5=mysqli_query($dbcnx, "select eb,clinicname,date  from dailysheet where clinicname='cdc-ecr' and date='$z'") or die("select error".mysqli_error());
  $b5=mysqli_fetch_array($a5, MYSQLI_ASSOC); echo $c5=$b5['eb'];?></font></td>
  
  </tr>
  
   <tr>
  
  </tr>
  <tr>
  <td bgcolor="#FFFFCC">yesterday</td>
  <td bgcolor="#FFFFCC"><font size="+2"><?php $aa=mysqli_query($dbcnx, "select sum(amount) as cash from payment_history where clinicname='cdc-ecr' and date='$z1' and paymenttype='Cash'") or die("select error".mysqli_error());
  $bb=mysqli_fetch_array($aa, MYSQLI_ASSOC); echo $cc=$bb['cash'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $aa1=mysqli_query($dbcnx, "select sum(amount) as card from payment_history where clinicname='cdc-ecr' and date='$z1' and paymenttype='Card'") or die("select error".mysqli_error());
  $bb1=mysqli_fetch_array($aa1, MYSQLI_ASSOC); echo $cc1=$bb1['card'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $aa2=mysqli_query($dbcnx, "select sum(amount) as total from payment_history where clinicname='cdc-ecr' and date='$z1' and paymenttype='Cash' and paymenttype='Card'") or die("select error".mysqli_error());
  $bb2=mysqli_fetch_array($aa2, MYSQLI_ASSOC); echo $cc2=$bb2['total'];?></font></td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  </tr>
  
  
  <tr>
  <td bgcolor="#FFFFCC">total</td>
  <td bgcolor="#FFFFCC"><font size="+2"><?php $d=$c+$cc; echo $d;?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $d1=$c1+$cc1; echo $d1;?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $d2=$c2+$cc2; echo $d2; ?></font></td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  </tr>
  
  
  
  
  <tr>
  <td bgcolor="#FFFFCC"><font size="+1">CDC-OMR</font></td>
  <td bgcolor="#FFFFCC"><?php $ao=mysqli_query($dbcnx, "select sum(amount) as cash from payment_history where clinicname='cdc-omr' and date between '$x' and '$z2' and paymenttype='Cash'") or die("select error".mysqli_error());
  $bo=mysqli_fetch_array($ao, MYSQLI_ASSOC); echo $co=$bo['cash'];?></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a1o=mysqli_query($dbcnx, "select sum(amount) as card from payment_history where clinicname='cdc-omr' and date between '$x' and '$z2' and paymenttype='Card'") or die("select error".mysqli_error());
  $b1o=mysqli_fetch_array($a1o, MYSQLI_ASSOC); echo $c1o=$b1o['card'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a2o=mysqli_query($dbcnx, "select sum(amount) as total from payment_history where clinicname='cdc-omr' and date between '$x' and '$z2' and paymenttype='Cash' and paymenttype='Card'") or die("select error".mysqli_error());
  $b2o=mysqli_fetch_array($a2o, MYSQLI_ASSOC); echo $c2o=$b2o['total'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a3o=mysqli_query($dbcnx, "select expense,er,clinicname,date  from dailysheet where clinicname='cdc-omr' and date between '$x' and '$y' ") or die("select error".mysqli_error());
  $b3o=mysqli_fetch_array($a3o, MYSQLI_ASSOC); echo $c3o=$a3o['expense'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a4o=mysqli_query($dbcnx, "select cb,clinicname,date  from dailysheet where clinicname='cdc-omr' and date='$z'") or die("select error".mysqli_error());
  $b4o=mysqli_fetch_array($a4o, MYSQLI_ASSOC); echo $c4o=$b4o['cb'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a5o=mysqli_query($dbcnx, "select eb,clinicname,date  from dailysheet where clinicname='cdc-omr' and date='$z'") or die("select error".mysqli_error());
  $b5o=mysqli_fetch_array($a5o, MYSQLI_ASSOC); echo $c5o=$b5o['eb'];?></font></td>
  
  </tr>
  
   <tr>
  
  
  </tr>
  <tr>
  <td bgcolor="#FFFFCC">yesterday</td>
  <td bgcolor="#FFFFCC"><font size="+2"><?php $aao=mysqli_query($dbcnx, "select sum(amount) as cash from payment_history where clinicname='cdc-omr' and date='$z1' and paymenttype='Cash'") or die("select error".mysqli_error());
  $bbo=mysqli_fetch_array($aao, MYSQLI_ASSOC); echo $cco=$bbo['cash'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $aa1o=mysqli_query($dbcnx, "select sum(amount) as card from payment_history where clinicname='cdc-omr' and date='$z1' and paymenttype='Card'") or die("select error".mysqli_error());
  $bb1o=mysqli_fetch_array($aa1o, MYSQLI_ASSOC); echo $cc1o=$bb1o['card'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $aa2o=mysqli_query($dbcnx, "select sum(amount) as total from payment_history where clinicname='cdc-omr' and date='$z1' and paymenttype='Cash' and paymenttype='Card'") or die("select error".mysqli_error());
  $bb2o=mysqli_fetch_array($aa2o, MYSQLI_ASSOC); echo $cc2o=$bb2o['total'];?></font></td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  </tr>
  <tr>
  <td bgcolor="#FFFFCC">total</td>
  <td bgcolor="#FFFFCC"></td>
  
  <td bgcolor="#FFFFCC"></td>
  
  <td bgcolor="#FFFFCC"></td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  </tr>
  
  
  
  
  
  
  <tr>
  <td bgcolor="#FFFFCC"><font size="+1">CDC-ADYAR</font></td>
  <td bgcolor="#FFFFCC"><font size="+2"><?php $aad=mysqli_query($dbcnx, "select sum(amount) as cash from payment_history where clinicname='cdc-ady' and date between '$x' and '$z2' and paymenttype='Cash'") or die("select error".mysqli_error());
  $bad=mysqli_fetch_array($aad, MYSQLI_ASSOC); echo $cad=$bad['cash'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a1ad=mysqli_query($dbcnx, "select sum(amount) as card from payment_history where clinicname='cdc-ady' and date between '$x' and '$z2' and paymenttype='Card'") or die("select error".mysqli_error());
  $b1ad=mysqli_fetch_array($a1ad, MYSQLI_ASSOC); echo $c1ad=$b1ad['card'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a2ad=mysqli_query($dbcnx, "select sum(amount) as total from payment_history where clinicname='cdc-ady' and date between '$x' and '$z2' and paymenttype='Cash' and paymenttype='Card'") or die("select error".mysqli_error());
  $b2ad=mysqli_fetch_array($a2ad, MYSQLI_ASSOC); echo $c2ad=$b2ad['total'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a3ad=mysqli_query($dbcnx, "select expense,er,clinicname,date  from dailysheet where clinicname='cdc-ady' and date between '$x' and '$y' ") or die("select error".mysqli_error());
  $b3ad=mysqli_fetch_array($a3ad, MYSQLI_ASSOC); echo $c3ad=$a3ad['expense'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a4ad=mysqli_query($dbcnx, "select cb,clinicname,date  from dailysheet where clinicname='cdc-ady' and date='$z'") or die("select error".mysqli_error());
  $b4ad=mysqli_fetch_array($a4ad, MYSQLI_ASSOC); echo $c4ad=$b4ad['cb'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a5ad=mysqli_query($dbcnx, "select eb,clinicname,date  from dailysheet where clinicname='cdc-ady' and date='$z'") or die("select error".mysqli_error());
  $b5ad=mysqli_fetch_array($a5ad, MYSQLI_ASSOC); echo $c5ad=$b5ad['eb'];?></font></td>
  
  </tr>
  
   <tr>
 
  </tr>
  <tr>
  <td bgcolor="#FFFFCC">yesterday</td>
  <td bgcolor="#FFFFCC"><font size="+2"><?php $aaad=mysqli_query($dbcnx, "select sum(amount) as cash from payment_history where clinicname='cdc-ady' and date='$z1' and paymenttype='Cash'") or die("select error".mysqli_error());
  $bbad=mysqli_fetch_array($aaad, MYSQLI_ASSOC); echo $ccad=$bbad['cash'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $aa1ad=mysqli_query($dbcnx, "select sum(amount) as card from payment_history where clinicname='cdc-ady' and date='$z1' and paymenttype='Card'") or die("select error".mysqli_error());
  $bb1ad=mysqli_fetch_array($aa1ad, MYSQLI_ASSOC); echo $cc1ad=$bb1ad['card'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $aa2ad=mysqli_query($dbcnx, "select sum(amount) as total from payment_history where clinicname='cdc-ady' and date='$z1' and paymenttype='Cash' and paymenttype='Card'") or die("select error".mysqli_error());
  $bb2ad=mysqli_fetch_array($aa2ad, MYSQLI_ASSOC); echo $cc2ad=$bb2ad['total'];?></font></td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  </tr>
  
  
   <tr>
  <td bgcolor="#FFFFCC">total</td>
  <td bgcolor="#FFFFCC"></td>
  
  <td bgcolor="#FFFFCC"></td>
  
  <td bgcolor="#FFFFCC"></td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  </tr>
  
  
  
  
  
  <tr>
  <td bgcolor="#FFFFCC"><font size="+1">CDC-CHROMEPET</font></td>
  <td bgcolor="#FFFFCC"><font size="+2"><?php $ach=mysqli_query($dbcnx, "select sum(amount) as cash from payment_history where clinicname='cdc-chr' and date between '$x' and '$z2' and paymenttype='Cash'") or die("select error".mysqli_error());
  $bch=mysqli_fetch_array($ach, MYSQLI_ASSOC); echo $cch=$bch['cash'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a1ch=mysqli_query($dbcnx, "select sum(amount) as card from payment_history where clinicname='cdc-chr' and date between '$x' and '$z2' and paymenttype='Card'") or die("select error".mysqli_error());
  $b1ch=mysqli_fetch_array($a1ch, MYSQLI_ASSOC); echo $c1ch=$b1ch['card'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a2ch=mysqli_query($dbcnx, "select sum(amount) as total from payment_history where clinicname='cdc-chr' and date between '$x' and '$z2' and paymenttype='Cash' and paymenttype='Card'") or die("select error".mysqli_error());
  $b2ch=mysqli_fetch_array($a2ch, MYSQLI_ASSOC); echo $c2ch=$b2ch['total'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a3ch=mysqli_query($dbcnx, "select expense,er,clinicname,date  from dailysheet where clinicname='cdc-chr' and date between '$x' and '$y' ") or die("select error".mysqli_error());
  $b3ch=mysqli_fetch_array($a3ch, MYSQLI_ASSOC); echo $c3ch=$b3ch['expense'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a4ch=mysqli_query($dbcnx, "select cb,clinicname,date  from dailysheet where clinicname='cdc-chr' and date='$z'") or die("select error".mysqli_error());
  $b4ch=mysqli_fetch_array($a4ch, MYSQLI_ASSOC); echo $c4ch=$b4ch['cb'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a5ch=mysqli_query($dbcnx, "select eb,clinicname,date  from dailysheet where clinicname='cdc-chr' and date='$z'") or die("select error".mysqli_error());
  $b5ch=mysqli_fetch_array($a5ch, MYSQLI_ASSOC); echo $c5ch=$b5ch['eb'];?></font></td>
  
  </tr>
  
   <tr>
  
  </tr>
  <tr>
  <td bgcolor="#FFFFCC">yesterday</td>
  <td bgcolor="#FFFFCC"><font size="+2"><?php $aach=mysqli_query($dbcnx, "select sum(amount) as cash from payment_history where clinicname='cdc-chr' and date='$z1' and paymenttype='Cash'") or die("select error".mysqli_error());
  $bbch=mysqli_fetch_array($aach, MYSQLI_ASSOC); echo $ccch=$bbch['cash'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $aa1ch=mysqli_query($dbcnx, "select sum(amount) as card from payment_history where clinicname='cdc-chr' and date='$z1' and paymenttype='Card'") or die("select error".mysqli_error());
  $bb1ch=mysqli_fetch_array($aa1ch, MYSQLI_ASSOC); echo $cc1ch=$bb1ch['card'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $aa2ch=mysqli_query($dbcnx, "select sum(amount) as total from payment_history where clinicname='cdc-chr' and date='$z1' and paymenttype='Cash' and paymenttype='Card'") or die("select error".mysqli_error());
  $bb2ch=mysqli_fetch_array($aa2ch, MYSQLI_ASSOC); echo $cc2ch=$bb2ch['total'];?></font></td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  </tr>
   <tr>
  <td bgcolor="#FFFFCC">total</td>
  <td bgcolor="#FFFFCC"></td>
  
  <td bgcolor="#FFFFCC"></td>
  
  <td bgcolor="#FFFFCC"></td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  </tr>
  
  
  
  
  
  
  
  <tr>
  <td bgcolor="#FFFFCC"><font size="+1">CDC-TRIPLICANE</font></td>
  <td bgcolor="#FFFFCC"><?php $atri=mysqli_query($dbcnx, "select sum(amount) as cash from payment_history where clinicname='cdc-tri' and date between '$x' and '$z2' and paymenttype='Cash'") or die("select error".mysqli_error());
  $btri=mysqli_fetch_array($atri, MYSQLI_ASSOC); echo $ctri=$btri['cash'];?></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a1tri=mysqli_query($dbcnx, "select sum(amount) as card from payment_history where clinicname='cdc-tri' and date between '$x' and '$z2' and paymenttype='Card'") or die("select error".mysqli_error());
  $b1tri=mysqli_fetch_array($a1, MYSQLI_ASSOC); echo $c1tri=$b1tri['card'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a2tri=mysqli_query($dbcnx, "select sum(amount) as total from payment_history where clinicname='cdc-tri' and date between '$x' and '$z2' and paymenttype='Cash' and paymenttype='Card'") or die("select error".mysqli_error());
  $b2tri=mysqli_fetch_array($a2tri, MYSQLI_ASSOC); echo $c2tri=$b2tri['total'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a3tri=mysqli_query($dbcnx, "select expense,er,clinicname,date  from dailysheet where clinicname='cdc-tri' and date between '$x' and '$y' ") or die("select error".mysqli_error());
  $b3tri=mysqli_fetch_array($a3tri, MYSQLI_ASSOC); echo $c3tri=$b3tri['expense'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a4tri=mysqli_query($dbcnx, "select cb,clinicname,date  from dailysheet where clinicname='cdc-tri' and date='$z'") or die("select error".mysqli_error());
  $b4tri=mysqli_fetch_array($a4tri, MYSQLI_ASSOC); echo $c4tri=$b4tri['cb'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a5=mysqli_query($dbcnx, "select eb,clinicname,date  from dailysheet where clinicname='cdc-tri' and date='$z'") or die("select error".mysqli_error());
  $b5=mysqli_fetch_array($a5, MYSQLI_ASSOC); echo $c5=$b5['eb'];?></font></td>
  
  </tr>
  
   <tr>
 
  </tr>
  <tr>
  <td bgcolor="#FFFFCC">yesterday</td>
  <td bgcolor="#FFFFCC"><font size="+2"><?php $aatri=mysqli_query($dbcnx, "select sum(amount) as cash from payment_history where clinicname='cdc-tri' and date='$z1' and paymenttype='Cash'") or die("select error".mysqli_error());
  $bbtri=mysqli_fetch_array($aatri, MYSQLI_ASSOC); echo $cctri=$btri['cash'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $aa1tri=mysqli_query($dbcnx, "select sum(amount) as card from payment_history where clinicname='cdc-tri' and date='$z1' and paymenttype='Card'") or die("select error".mysqli_error());
  $bb1tri=mysqli_fetch_array($aa1tri, MYSQLI_ASSOC); echo $cc1tri=$bb1tri['card'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $aa2tri=mysqli_query($dbcnx, "select sum(amount) as total from payment_history where clinicname='cdc-tri' and date='$z1' and paymenttype='Cash' and paymenttype='Card'") or die("select error".mysqli_error());
  $bb2tri=mysqli_fetch_array($aa2tri, MYSQLI_ASSOC); echo $cc2tri=$bb2tri['total'];?></font></td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  </tr>
  
  
  
   <tr>
  <td bgcolor="#FFFFCC">total</td>
  <td bgcolor="#FFFFCC"></td>
  
  <td bgcolor="#FFFFCC"></td>
  
  <td bgcolor="#FFFFCC"></td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  </tr>
  
  
  <tr>
  <td bgcolor="#FFFFCC"></td>
  <td bgcolor="#FFFFCC"><font size="+2"><?php $atri=mysqli_query($dbcnx, "select sum(amount) as cash from payment_history where clinicname='cdc-tri' and date between '$x' and '$y' and paymenttype='Cash'") or die("select error".mysqli_error());
  $btri=mysqli_fetch_array($atri, MYSQLI_ASSOC); echo $ctri=$btri['cash'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a1tri=mysqli_query($dbcnx, "select sum(amount) as card from payment_history where clinicname='cdc-tri' and date between '$x' and '$y' and paymenttype='Card'") or die("select error".mysqli_error());
  $b1tri=mysqli_fetch_array($a1tri, MYSQLI_ASSOC); echo $c1tri=$b1tri['card'];?></font></td>
  
  <td bgcolor="#FFFFCC"><font size="+2"><?php $a2tri=mysqli_query($dbcnx, "select sum(amount) as total from payment_history where clinicname='cdc-tri' and date between '$x' and '$y' and paymenttype='Cash' and paymenttype='Card'") or die("select error".mysqli_error());
  $b2tri=mysqli_fetch_array($a2tri, MYSQLI_ASSOC); echo $c2tri=$b2tri['total'];?></font></td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  <td bgcolor="#FFFFCC">&nbsp;&nbsp;</td>
  
  </tr>
  </table>
  <table width="50%"  cellspacing="0" cellpadding="0" align="left">
  <div style="height:40px;">
  <tr><td width="40%" bgcolor="#FFFFCC"><font size="+1">Total Collection</font></td>
  <td width="10%" bgcolor="#FFFFCC"><font size="+2">Cash:<?php $totalcash=$c+$co+$cad+$cch+$ctri; echo $totalcash;?></font></td>��
   <td width="10%" bgcolor="#FFFFCC"><font size="+2"> Card:
     <?php $totalcard=$c1+$c1o+$c1ad+$c1ch+$c1tri; echo $totalcard;?>
   </font></td>
   <td width="10%" bgcolor="#FFFFCC"><font size="+2">Total:<?php $total=$totalcash+$totalcard; echo $total;?></font></td>
  </tr>
  <tr><td bgcolor="#FFFFCC">&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
  <tr><td bgcolor="#FFFFCC"><font size="+1">ECR</font></td><td bgcolor="#FFFFCC"><font size="+1"><?php echo "RS".$c3;?></font></td><td><input type="" name=""  style="width:300px" value="<?php  echo $b3['er'];?>" disabled="disabled"></td></tr>
   <tr><td bgcolor="#FFFFCC">&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
   <tr><td bgcolor="#FFFFCC"><font size="+1">OMR</font></td><td bgcolor="#FFFFCC"><font size="+1"><?php if($c3o!=''){echo "RS".$c3o;}?></font></td><td><input type="" name="" style="width:300px" value="<?php  echo $b3o['er'];?>" disabled="disabled"></td></tr>
    <tr><td bgcolor="#FFFFCC">&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
    <tr><td bgcolor="#FFFFCC"><font size="+1">ADYAR</font></td><td bgcolor="#FFFFCC"><font size="+1"><?php if($c3ad!=''){echo "RS".$c3ad;}?></font></td><td><input type="" name="" style="width:300px" value="<?php  echo $b3ad['er'];?>" disabled="disabled"></td></tr>
	 <tr><td bgcolor="#FFFFCC">&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
	 <tr><td bgcolor="#FFFFCC"><font size="+1">CHROMEPET</font></td><td bgcolor="#FFFFCC"><font size="+1"><?php if($c3ch!=''){echo "RS".$c3ch;}?></font></td><td><input type="" name="" style="width:300px"  value="<?php  echo $b3ch['er'];?>" disabled="disabled"></td></tr>
	  <tr><td bgcolor="#FFFFCC">&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
	  <tr><td bgcolor="#FFFFCC"><font size="+1">TRIPLICANE</font></td><td bgcolor="#FFFFCC"><font size="+1"><?php if($c3tri!=''){echo"RS".$c3tri;}?></font></td><td><input type="" name=""  style="width:300px" value="<?php  echo $b3tri['er'];?>" disabled="disabled"></td></tr></div>
  </table>
  
        












