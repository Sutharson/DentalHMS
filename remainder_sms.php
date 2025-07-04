<?php

$dat=date("d");



if($dat == 25 )

{

$curdate = date("Y-m-d");

$psms=mysql_query("SELECT *  from remain where date = '$curdate' ");

$ps = mysql_num_rows($psms);



if($ps == 0)

{

$mobile= 93833708901;  //$//

$hint = 'BROADWAY - EB';

$mess= "Hi sir, Today is last date for $hint payment   ";

$ch = curl_init();

$user="orangeonlineinformation@gmail.com1:orange123";

$receipientno="<br>".$mobileno."<br>"; 

$senderID="OOIDMS"; 

$msgtxt="<br>".$mess."<br>"; 

curl_setopt($ch,CURLOPT_URL,  "http://api.mVaayoo.com/mvaayooapi/MessageCompose");

curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

curl_setopt($ch, CURLOPT_POST, 1);

curl_setopt($ch, CURLOPT_POSTFIELDS, "user=$user&senderID=$senderID&receipientno=$mobile&msgtxt=$mess");

$buffer = curl_exec($ch);



$curdate = date("Y-m-d");

 $query="insert into remain set mess ='$mess', date='$curdate'";

 

$exqquery=mysql_query($query) or die("select error".mysql_error());

  /************email***********/



	

}}



if($dat == 26 )

{

$curdate = date("Y-m-d");

$psms=mysql_query("SELECT *  from remain where date = '$curdate' ");

$ps = mysql_num_rows($psms);



if($ps == 0)



{

	

	

	$mobile= 9383370890;

  

$hint = 'BSNL-LANDLINE ';

$mess= "Hi sir, Today is last date for $hint payment   ";

$ch = curl_init();

$user="orangeonlineinformation@gmail.com:orange123";

$receipientno="<br>".$mobileno."<br>"; 

$senderID="OOIDMS"; 

$msgtxt="<br>".$mess."<br>"; 

curl_setopt($ch,CURLOPT_URL,  "http://api.mVaayoo.com/mvaayooapi/MessageCompose");

curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

curl_setopt($ch, CURLOPT_POST, 1);

curl_setopt($ch, CURLOPT_POSTFIELDS, "user=$user&senderID=$senderID&receipientno=$mobile&msgtxt=$mess");

$buffer = curl_exec($ch);

$curdate = date("Y-m-d");

$query="insert into remain set mess ='$mess', date='$curdate'";

 

$exqquery=mysql_query($query) or die("select error".mysql_error());



}}

?>