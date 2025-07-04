<?php
include('config.php');
include('header.php');
?>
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

<script type="text/javascript" src="js/j query.min.js"></script>
<script type="text/javascript">
	
$(document).ready(function() {
	
	$(".checklist input:checked").parent().addClass("selected");
	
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
	float: left; padding-top:2px;
	margin-right: 4px;
	background:url(i/checkboxbg.gif) no-repeat 0 0;
	width:54px;
	height: 87px;
	position: relative; 
	font:normal 11px/1.3 "Lucida Grande","Lucida","Arial",Sans-serif;
}
.checklist li.selected {
	background-position: -54px 0;
}
.checklist li.selected .checkbox-select {
	display:none;
}
.checkbox-select {
	display: block;
	float: left;
	position: absolute;
	top: 70px;
	left: 7px;
	width: 45px;
	height: 23px;
	background: url(i/select.gif) no-repeat 0 0;
	text-indent: -9999px;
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
	top:69px;
	right:4px;
}
.checklist li.selected a.checkbox-deselect {
	display:block;
}
.checklist li label {
	display:block;
	text-align:center;
	padding: 2px;
}
</style>
<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main.php" style="text-decoration:none">Home</a> >> Patient Index</div>
<table width="100%"   align="left"   border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
    
   <td align="left" valign="top" class="rightmidlarge">
  <table width="100%" border="0">
  <tr>
    <td align="center" valign="top"><a onclick="window.open('teeth.php','popup','width=1003,height=310,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,left=200,top=200,');" href="#">teeth</a></td>
  </tr>
</table>
   </td>
   </tr>
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
</table>
</div>

<?php include('footer.php');?>