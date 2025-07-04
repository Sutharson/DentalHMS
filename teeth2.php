<!DOCTYPE html>

<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Teeth Document</title>
<link href="css/style.css" rel="stylesheet" type="text/css" />

<style type="text/css">
/* This class is placed on the HTML Panel Container element
 * whenever it is loading data.
 */

.HTMLPanelLoading {
 background-color:#999999;
}
/* This class is placed on the HTML Panel Container element
 * when a load request has failed.
 */

.HTMLPanelError {
	background-color:#FF0000;
}
/* These classes are used to hide any HTML Panel state markup
 * within an HTML Panel container.
 */
.HTMLPanelLoadingContent, .HTMLPanelErrorContent {
	display: none;
}
</style>
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js">
</script>
<script>
$(document).ready(function(){
  $("p").dblclick(function(){
   alert("Session Passed Successfully");
  });
});
</script>

<script type="text/javascript">
	
$(document).ready(function() {
	
	/* see if anything is previously checked and reflect that in the view*/
	$(".checklist input:checked").parent().addClass("selected");
	
	/* handle the user selections */
	$(".checklist .checkbox-select").click(
		function(event) {
			event.preventDefault();
			$(this).parent().addClass("selected");
			$(this).parent().find(":checkbox").attr("checked","checked");
		}
	);
	
	$(".checklist .checkbox-deselect").click(
		function(event) {
			event.preventDefault();
			$(this).parent().removeClass("selected");
			$(this).parent().find(":checkbox").removeAttr("checked");
		}
	);
	
});
	
</script>
	
	
<style type="text/css">



legend {
	font-size: 17px;
}

fieldset {
	border: 0; float:left; width:100%;
}

.checklist {
	list-style: none;
	margin: 0;
	padding: 0;
}

.checklist li {
	float: left; padding-top:2px; border:1px solid  #CCCCCC; border-radius:2px; 
	margin-right: 3px;
	background:url(i/checkb oxbg.gif) no-repeat 0 0;
	width: 45px;  
	height: 80px;
	position: relative; 
	font: normal 11px/1.3 "Lucida Grande","Lucida","Arial",Sans-serif;
}

.checklist li.selected {
background:url(i/tick.png) no-repeat 0 0;
	background-position: 15px 60px;
}

.checklist li.selected .checkbox-select {
	display: none;
}

.checkbox-select {
	display: block;
	float: left; border:0px solid #993300;
	position: absolute;
	top:0px;
	left:0px;
	width:45px;
	height: 80px;
	background:url(i/se lect.gif) no-repeat 0 0;
	text-indent:-99999px;
	
}

.checklist li input {
	display: none;	
}
a.checkbox-deselect {
	display: none;
	color: white;
	font-weight: normal  ;
	text-decoration: none;
	position:absolute;
	top: 00px; border:0px solid #66FF00; height: 80px; width:45px; text-indent:-99999px;
	
}
.checklist li.selected a.checkbox-deselect {
	display: block;
}
.checklist li label {
	display: block;
	text-align: center;
	padding: 2px;
}
</style>
<script type="text/javascript">
        function show() { document.getElementById('adult').style.display = 'block'; }
        function hide() { document.getElementById('adult').style.display = 'none'; }
		function show1() { document.getElementById('child').style.display = 'block'; }
        function hide1() { document.getElementById('child').style.display = 'none'; }
		function show2() { document.getElementById('text').style.display = 'block'; }
        function hide2() { document.getElementById('text').style.display = 'none'; }
		
		function submitform()
{
  document.cart.submit();
}
      </script>
</head>
<?php
include 'config.php';
//session_start();
$rad = $_SESSION['radio'] = isset($_REQUEST['radio']);
echo $rad.' ';
?>

    <?php
    

$others = $_SESSION['text'] = isset($_REQUEST['text']);
echo $others;
$db = $_SESSION['db'] = isset($_REQUEST['db']);
$db2 = $_SESSION['db2'] = isset($_REQUEST['db2']);
$db3 = $_SESSION['other'] = isset($_REQUEST['other']);
$db4 = $_SESSION['type'] = isset($_REQUEST['type']);
echo $db, $db2;
?>
<body>
<form method="post" name="cart">
<input type="hidden" value="<?php echo $others;  ?>" name="other" />
<input type="hidden" value="<?php echo $rad;  ?>" name="type" />
<input name="db" type="hidden" value="
<?php
foreach($_SESSION['jqdemo'] = isset($_POST['jqdemo']) as $checkbox)
	{
    echo $checkbox . ',';
	
	
	}
	?>"  />
	
	<input name="db2" type="hidden" value="
	<?php
	
	
	foreach($_SESSION['checkbox2'] = isset($_REQUEST['checkbox2']) as $note)
{
	echo $note.',';
	
}
	?>
    " />

<table width="100%" border="0" cellpadding="0" cellspacing="0" >
  <tr>
    <td height="38">
      <input type="radio" checked="checked" name="radio" id="radio" value="Adult" onClick="hide1(); show();" />
   Adult
    
      <input type="radio" name="radio" id="radio" value="Child" onClick="hide(); show1();"/>
   Child</td>
  </tr>
  <tr>
    <td>
   <form method="post" name="adult" action="#"> <div class="searchbg" id="adult" align=" center"  style="background:none; margin:5px; padding:5px 2px 5px 2px; "> <table width="100%" border="0" cellspacing="0" cellpadding="0" >
  <tr>
    <td width="49%" align="left"  style="padding:3px; border-left:1px solid #CCCCCC ;border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC"><fieldset>
		
			<ul class="checklist">
			
            <li>
					<input name="jqdemo[]" value="18" type="checkbox" id="choice_a"/>
					<label for="choice_a">18 <img src="images/teeth1.png" title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="17" type="checkbox" id="choice_b"/>
					<label for="choice_b">17<img src="images/teeth2.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="16" type="checkbox" id="choice_c" />
					<label for="choice_c">16<img src="images/teeth3.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				
                
                <li>
					<input name="jqdemo[]" value="15" type="checkbox" id="choice_d"/>
					<label for="choice_d">15<img src="images/teeth4.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    	<li>
					<input name="jqdemo[]" value="14" type="checkbox" id="choice_d"/>
					<label for="choice_d">14<img src="images/teeth5.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    	<li>
					<input name="jqdemo[]" value="13" type="checkbox" id="choice_d"/>
					<label for="choice_d">13<img src="images/teeth6.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    	<li>
					<input name="jqdemo[]" value="12" type="checkbox" id="choice_d"/>
					<label for="choice_d">12<img src="images/teeth7.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    	<li>
					<input name="jqdemo[]" value="11" type="checkbox" id="choice_d"/>
					<label for="choice_d">11<img src="images/teeth8.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			</ul>
		
      
			
		</fieldset></td>
         <td width="1%" align="left" valign="top" style="border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC ;border-right:1px solid #CCCCCC" >1</td>
    <td width="1%" align="right" valign="top" style="border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC;">2</td>
    <td width="49%" align="left"  style="padding:3px;border-top:1px solid #CCCCCC;border-bottom:1px solid #CCCCCC;border-right:1px solid #CCCCCC"><fieldset>
		
			<ul class="checklist">
				<li>
					<input name="jqdemo[]" value="21" type="checkbox" id="choice_a"/>
					<label for="choice_a"> 21<img src="images/teeth9.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="22" type="checkbox" id="choice_b"/>
					<label for="choice_b">22<img src="images/teeth10.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="23" type="checkbox" id="choice_c" />
					<label for="choice_c">23<img src="images/teeth11.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="24" type="checkbox" id="choice_d"/>
					<label for="choice_d">24<img src="images/teeth12.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    	<li>
					<input name="jqdemo[]" value="25" type="checkbox" id="choice_d"/>
					<label for="choice_d">25<img src="images/teeth13.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="26" type="checkbox" id="choice_d"/>
					<label for="choice_d">26<img src="images/teeth14.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="27" type="checkbox" id="choice_d"/>
					<label for="choice_d">27<img src="images/teeth15.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="28" type="checkbox" id="choice_d"/>
					<label for="choice_d">28<img src="images/teeth16.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
			</ul>
		
      
			
		</fieldset></td>
  </tr>
  <tr>
    <td align="left"  style="padding:3px; border-left:1px solid #CCCCCC ;border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC"><fieldset>
		
			<ul class="checklist">
				<li>
					<input name="jqdemo[]" value="48" type="checkbox" id="choice_a"/>
					<label for="choice_a">48 <img src="images/teeth17.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="47" type="checkbox" id="choice_b"/>
					<label for="choice_b">47<img src="images/teeth18.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="46" type="checkbox" id="choice_c"/>
					<label for="choice_c">46<img src="images/teeth19.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="45" type="checkbox" id="choice_d"/>
					<label for="choice_d">45<img src="images/teeth20.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="44" type="checkbox" id="choice_d"/>
					<label for="choice_d">44<img src="images/teeth21.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="43" type="checkbox" id="choice_d"/>
					<label for="choice_d">43<img src="images/teeth22.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="42" type="checkbox" id="choice_d"/>
					<label for="choice_d">42<img src="images/teeth23.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="41" type="checkbox" id="choice_d"/>
					<label for="choice_d">41<img src="images/teeth24.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
			</ul>
		
      
			
		</fieldset></td>
        <td width="1%" align="left" valign="top" style="border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC ;border-right:1px solid #CCCCCC"  >4</td>
    <td width="1%" align="right" valign="top" style="border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC ;" >3</td>
    <td align="left" valign="top"  style="padding:3px;border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC ;border-right:1px solid #CCCCCC"><fieldset>
		
			<ul class="checklist">
				<li>
					<input name="jqdemo[]" value="31" type="checkbox" id="choice_a"/>
					<label for="choice_a">31 <img src="images/teeth25.png" title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="32" type="checkbox" id="choice_b"/>
					<label for="choice_b">32<img src="images/teeth26.png"  title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="33" type="checkbox" id="choice_c" />
					<label for="choice_c">33<img src="images/teeth27.png" title="12"  /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="34" type="checkbox" id="choice_d"/>
					<label for="choice_d">34<img src="images/teeth28.png" title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="35" type="checkbox" id="choice_d"/>
					<label for="choice_d">35<img src="images/teeth29.png"  title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="36" type="checkbox" id="choice_d"/>
					<label for="choice_d">36<img src="images/teeth30.png"  title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="37" type="checkbox" id="choice_d"/>
					<label for="choice_d">37<img src="images/teeth31.png"  title="12"  /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="38" type="checkbox" id="choice_d"/>
					<label for="choice_d" >38<img src="images/teeth32.png"  title="12"  alt="" width="25" height="46" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
			</ul>
		
      
			
		</fieldset></td>	
  <tr>
    <td colspan="4" align="left"  style="padding:3px; border-left:1px solid #CCCCCC ;border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC"><table width="100%" border="1">
      <tr>
        <td>Notes</td>
        </tr>
      <tr>
        <td><table width="100%" border="0" cellpadding="0" cellspacing="5">
          <tr>
            <td>&nbsp;</td>
            <td><input type="checkbox" value="A" name="checkbox2[]" id="checkbox3" />
              <label for="checkbox3"></label></td>
            <td>RK</td>
            <td><input type="checkbox" value="B" name="checkbox2[]" id="checkbox4" /></td>
            <td>asdasd</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td><input type="checkbox" value="C" name="checkbox2[]" id="checkbox5" />
              <label for="checkbox5"></label></td>
            <td>dsfsd</td>
            <td><input type="checkbox" value="D" name="checkbox2[]" id="checkbox6" /></td>
            <td>asfasdf</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td><input type="checkbox" value="E" name="checkbox2[]" id="checkbox7" />
              <label for="checkbox7"></label></td>
            <td>dsfsd</td>
            <td><input type="checkbox" value="F" name="checkbox2[]" id="checkbox8" /></td>
            <td>asfas</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td><input type="checkbox" value="G" name="checkbox2[]" id="checkbox9" />
              <label for="checkbox9"></label></td>
            <td>sads</td>
            <td><input type="checkbox" value="I" name="checkbox2[]" id="checkbox10" /></td>
            <td>asfa</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td width="16%">&nbsp;</td>
            <td width="2%"><input type="checkbox" value="J" name="checkbox2[]" id="checkbox"  />
              <label for="checkbox"></label></td>
            <td width="44%">dgfsdfsd</td>
            <td width="2%"></td>
            <td width="5%"><input  type="text" name="text" placeholder="If, Others"/></td>
            <td width="31%"></td>
          </tr>
        </table></td>
      </tr>
    </table></td>
      </table> 
     <p> <input type="submit" name="submit" value="Submit" /></p>
</div></form>
<form method="post" name="child" action="#"><div class="searchbg" id="child" align=" center"  style="background:none; padding:10px 10px 10px 15px; display:none;"> <table width="100%" border="0" cellspacing="0" cellpadding="0" >
  <tr>
    <td width="47%" align="left"  style="padding:5px 5px 5px 40px ;border-left:1px solid #CCCCCC ;border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC">
    <fieldset>
		
			<ul class="checklist">
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="55" type="checkbox" id="choice_a"/>
					<label for="choice_a">55 <img src="images/childteeth1.png"title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			<li style="margin-right:25px">
					<input name="jqdemo[]" value="54" type="checkbox" id="choice_b"/>
					<label for="choice_b">54<img src="images/childteeth2.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			<li style="margin-right:25px">
					<input name="jqdemo[]" value="53" type="checkbox" id="choice_c" />
					<label for="choice_c">53<img src="images/childteeth3.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			<li style="margin-right:25px">
					<input name="jqdemo[]" value="52" type="checkbox" id="choice_d"/>
					<label for="choice_d">52<img src="images/childteeth4.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
            <li style="margin-right:25px">
					<input name="jqdemo[]" value="51" type="checkbox" id="choice_d"/>
					<label for="choice_d">51<img src="images/childteeth5.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			</ul>
		
      
			
		</fieldset></td>
    <td width="2%" align="left" valign="top" style="border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC ;border-right:1px solid #CCCCCC" >5</td>
    <td width="2%" align="right" valign="top"  style="border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC ;" >6</td>
    <td width="49%" align="left"  style="padding:5px 5px 5px 40px; border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC ;border-right:1px solid #CCCCCC"><fieldset>
		
			<ul class="checklist">
			<li style="margin-right:25px">
					<input name="jqdemo[]" value="61" type="checkbox" id="choice_a"/>
					<label for="choice_a"> 61<img src="images/childteeth6.png"  title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="62" type="checkbox" id="choice_b"/>
					<label for="choice_b">62<img src="images/childteeth7.png"  title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="63" type="checkbox" id="choice_c" />
					<label for="choice_c">63<img src="images/childteeth8.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="64" type="checkbox" id="choice_d"/>
					<label for="choice_d">64<img src="images/childteeth9.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    <li style="margin-right:25px">
					<input name="jqdemo[]" value="65" type="checkbox" id="choice_d"/>
					<label for="choice_d">65<img src="images/childteeth10.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			</ul>
		
      
			
		</fieldset></td>
  </tr>
  <tr>
    <td align="left"  style="padding:5px 5px 5px 40px; border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC ;border-left:1px solid #CCCCCC"><fieldset>
		
			<ul class="checklist">
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="85" type="checkbox" id="choice_a"/>
					<label for="choice_a">85<img src="images/childteeth11.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="84" type="checkbox" id="choice_b"/>
					<label for="choice_b">84<img src="images/childteeth12.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="83" type="checkbox" id="choice_c" />
					<label for="choice_c">83<img src="images/childteeth13.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="82" type="checkbox" id="choice_d"/>
					<label for="choice_d">82<img src="images/childteeth14.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                 <li style="margin-right:25px">
					<input name="jqdemo[]" value="81" type="checkbox" id="choice_d"/>
					<label for="choice_d">81<img src="images/childteeth15.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			</ul>
		</fieldset></td>
    <td width="2%" align="left" valign="top" style="border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC ;border-right:1px solid #CCCCCC"  >8</td>
    <td width="2%" align="right" valign="top" style="border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC ;" >7</td>
    <td align="left" valign="top"  style="padding:5px 5px 5px 40px; border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC ;border-right:1px solid #CCCCCC"><fieldset>
			<ul class="checklist">
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="71" type="checkbox" id="choice_a"/>
					<label for="choice_a">71<img src="images/childteeth16.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="72" type="checkbox" id="choice_b"/>
					<label for="choice_b">72<img src="images/childteeth17.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="73" type="checkbox" id="choice_c"/>
					<label for="choice_c">73<img src="images/childteeth18.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="74" type="checkbox" id="choice_d"/>
					<label for="choice_d">74<img src="images/childteeth19.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
                   <li style="margin-right:25px">
					<input name="jqdemo[]" value="75" type="checkbox" id="choice_d"/>
					<label for="choice_d">75<img src="images/childteeth20.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
			</ul>
		</fieldset></td>
  </tr>
  <td colspan="4" align="left"  style="padding:3px; border-left:1px solid #CCCCCC ;border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC"><table width="100%" border="1">
      <tr>
        <td>Notes</td>
        </tr>
      <tr>
        <td><table width="100%" border="0" cellpadding="0" cellspacing="5">
          <tr>
            <td>&nbsp;</td>
            <td><input type="checkbox" value="A" name="checkbox2[]" id="checkbox3" />
              <label for="checkbox3"></label></td>
            <td>RK</td>
            <td><input type="checkbox" value="B" name="checkbox2[]" id="checkbox4" /></td>
            <td>asdasd</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td><input type="checkbox" value="C" name="checkbox2[]" id="checkbox5" />
              <label for="checkbox5"></label></td>
            <td>dsfsd</td>
            <td><input type="checkbox" value="D" name="checkbox2[]" id="checkbox6" /></td>
            <td>asfasdf</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td><input type="checkbox" value="E" name="checkbox2[]" id="checkbox7" />
              <label for="checkbox7"></label></td>
            <td>dsfsd</td>
            <td><input type="checkbox" value="F" name="checkbox2[]" id="checkbox8" /></td>
            <td>asfas</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td><input type="checkbox" value="G" name="checkbox2[]" id="checkbox9" />
              <label for="checkbox9"></label></td>
            <td>sads</td>
            <td><input type="checkbox" value="H" name="checkbox2[]" id="checkbox10" /></td>
            <td>asfa</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td width="17%">&nbsp;</td>
            <td width="2%"><input type="checkbox" value="I" name="checkbox2[]" id="checkbox" />
              <label for="checkbox"></label></td>
            <td width="44%">dgfsdfsd</td>
            <td width="2%"></td>
            <td width="18%"><input type="text" name="text" placeholder="If, Others"/></td>
            <td width="17%"></td>
          </tr>
        </table></td>
      </tr>
    </table></td>
  </table>
  <p><input type="submit" name="submit1" value="Submit" /></p>
</div></form>
</td>
  </tr>
</table>
</form>
</body>
</html>
