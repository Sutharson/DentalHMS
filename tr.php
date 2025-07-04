<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
			include("config.php");
			include("header.php");
			error_reporting(1);
			 $date1=$_POST['date1'];
			 $search=$_POST['search'];
			$name=$_POST['name'];
			 $date=$_POST['date'];
			 $branch=$_POST['branch'];
			 $doctorname=$_POST['doctorname'];
			 $treadvised=$_POST['treadvised'];
			 $tredone=$_POST['tredone'];
			 $paid=$_POST['paid'];
			 $balance=$_POST['balance'];
			 $type=$_POST['type'];
			 $sql=mysqli_query($dbcnx ,"select name,branch,doctorname from accountentry where name='$name'and branch='$branch' and doctorname='$doctorname'") or die("select error".mysqli_error());
		     $rows=mysqli_num_rows($sql);
			 if($rows>0)
			  {
			  echo "This Information is already exits";
			  }
			  
else
{					
				if(isset($_REQUEST['submit']) && !empty($name) && !empty($date) && !empty($branch) && !empty($date) && !empty($doctorname) && !empty($treadvised) && !empty($tredone) && !empty($paid) && !empty($balance) && !empty($type))
			{

			 $insert=mysqli_query($dbcnx ,"insert into accountentry values('null','$name','$date','$branch','$doctorname','$treadvised','$tredone','$paid','$balance','$type')");
              
			 			 }
						 
						 
			 }
			 
			 
			 
			 
?>

<?php include("menu.php"); ?>
<?php include("menu.php"); ?>
<form name="niw" action="#" method="POST" onmouseover="numinwrd() ">
<link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>
<script type="text/javascript" src="js/tcal.js"></script>
<fieldset><legend><b>Accounts Entry </b></legend>
<table width="920" align="center" cellspacing="0px;" id="Countryview">
  
 <tr style=" background-color:#666666; color:#FFFFFF;" width="1000" align="center">
   <td width="60" height="30" align="center">Date</td>
   <td width="86" align="center" valign="middle" style="color:#FFFFFF; border-left:1px solid #999900;">Search</td>
   <td width="86" align="center" valign="middle" style="color:#FFFFFF; border-left:1px solid #999900;" >Branch</td>
   <td width="86" align="center" valign="middle" style="color:#FFFFFF; border-left:1px solid #999900;">Name& Mobile NO</td>
   <td width="86" align="center" valign="middle" style="color:#FFFFFF; border-left:1px solid #999900;">Dr.</td>
   <td width="86" align="center" valign="middle" style="color:#FFFFFF; border-left:1px solid #999900;">Treatment Advised</td>
   <td width="86" align="center" valign="middle" style="color:#FFFFFF; border-left:1px solid #999900;">Treatment Done</td>
   <td width="86" align="center" valign="middle" style="color:#FFFFFF; border-left:1px solid #999900;">Paid(Rs)</td>
   <td width="70" align="center" valign="middle" style="color:#FFFFFF; border-left:1px solid #999900;">Balance(Rs)</td>
   <td width="50" align="center" valign="middle" style="color:#FFFFFF; border-left:1px solid #999900;">Type</td></tr>
   <tr>
			<td>
			<input class="tcal" type="txt_box" name="date" value="" readonly="" style='width:100px'/>
			</td>
			<td>
			<input class="tcal" type="txt_box" name="date1" value="" readonly="" style='width:100px'/>
			</td>
			<td>
			<select style='width:100px' name="branch"><option value="">select</option><?php
			
			 $select=mysqli_query($dbcnx ,"select * from branchinfo ") or die("select error".mysqli_error());
			
			 while($fetch=mysqli_fetch_array($select,MYSQLI_ASSOC))
			 {
			 echo "<option value={$fetch['branchname']} > {$fetch['branchname']}</option>";
			 }?>
				  
				  </select></td>
				  <td>
				  <input type="text" name="name" value=""  /></td>
				  <td>
				  <select style='width:100px'name="doctorname"><option value="">select</option><?php $select=mysqli_query($dbcnx ,"select * from doctorinfo") or die("select error".mysqli_error());
				  while($fetch=mysqli_fetch_array($select,MYSQLI_ASSOC))
				  {
				  echo "<option value={$fetch['doctorname']}>{$fetch['doctorname']}</option>";
				  }
				  ?>
				  </select></td>
				  <td>
				  <select style='width:100px' name="treadvised"><option value="">select</option><?php $select=mysqli_query($dbcnx ,"select * from treatmentadvisedinfo") or die("select error".mysqli_error());

				   while($fetch=mysqli_fetch_array($select,MYSQLI_ASSOC))
				  {
				  echo "<option value={$fetch['treatment']}>{$fetch['treatment']}</option>";
				  }
				   ?>
				 </select></td>
				 <td>
				 <select style='width:100px' name="tredone"><option value="">select</option><?php $select=mysqli_query($dbcnx ,"select * from treatmentdoneinfo") or die("select error".mysqli_error());
				 while($fetch=mysqli_fetch_array($select,MYSQLI_ASSOC))
				 {
				echo "<option value={$fetch['treatment']}>{$fetch['treatment']}</option>";
				 }
				  ?>
				  </select></td>
				  <td>
				  <input type="text" name="paid" size=5 ></td>
				  <td>
				  <input type="text" name="balance" size=5 ></td>
				  <td><select style='width:100px' name="type"><option value="">-select-</option><option>card</option><option>cash</option></select></td></tr>
                 <tr><td align="center"><input type="submit" name="submit" value="Showall"> &nbsp;&nbsp;</td><td align="center"><input type="submit" name="search" value="search"> &nbsp;&nbsp;</td>
				<td align="center"><input type="reset" name="reset" value="refresh"> &nbsp;&nbsp;</td>
				  <td align="center"><input type="reset" name="exit" value="Exit" width="100"></td>
				  </tr>
 </table>
</fieldset>
<link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>
<script type="text/javascript" src="js/tcal.js"></script>
<fieldset><legend><b>Accounts Details</b></legend>
<table width="875" align="center" cellspacing="0px;" id="Countryview">
 
 <tr style=" background-color:#666666; color:#FFFFFF;" valign="middle">
 <td width="73" align="center" valign="middle" style="color:#FFFFFF; border-left:1px solid #999900;">S1.No</td>
   <td width="98" align="center" valign="middle" style="color:#FFFFFF; border-left:1px solid #999900;">Date</td>
   <td width="106" align="center" valign="middle" style="color:#FFFFFF; border-left:1px solid #999900;">Branch</td>
   <td width="99" align="center" valign="middle" style="color:#FFFFFF; border-left:1px solid #999900;">Name& Mobile NO</td>
   <td width="100" align="center" valign="middle" style="color:#FFFFFF; border-left:1px solid #999900;">Dr.</td>
   <td width="106" align="center" valign="middle" style="color:#FFFFFF; border-left:1px solid #999900;">Treatment Advised</td>
   <td width="116" align="center" valign="middle" style="color:#FFFFFF; border-left:1px solid #999900;">Treatment Done</td>
   <td width="56" align="center" valign="middle" style="color:#FFFFFF; border-left:1px solid #999900;">Paid</td>
   <td width="57" align="center" valign="middle" style="color:#FFFFFF; border-left:1px solid #999900;">Balance</td>
   <td width="42" align="center" valign="middle" style="color:#FFFFFF; border-left:1px solid #999900;">Type</td>
  
   </tr>
  
  <?php
  if($_REQUEST['submit'])
  {
  $select=mysqli_query($dbcnx ,"select * from accountentry");
  }
  elseif($_REQUEST['search'])
   {
   $select = mysqli_query($dbcnx ,"select * from accountentry where date between '$date' and '$date1' and branch='$branch'");
     }
			 while($fetch=mysqli_fetch_array($select,MYSQLI_ASSOC))
			 {
			 echo "<tr>";
		    echo "<td>".$fetch['id']."</td>","<td>".$fetch['date']."</td>","<td>".$fetch['branch']."</td>","<td>".$fetch['name']."</td>","<td>".$fetch['doctorname']."</td>","<td>".$fetch['treatmentadvised']."</td>","<td>".$fetch['treatmentdone']."</td>" ."<td>".$fetch['paid']."</td>","<td>".$fetch['balance']."</td>","<td>".$fetch['type']."</td>";
			echo "</tr>";
			 }
			 ?>
			 <tr height="30">
			 <td colspan="10" align="right">
<b>Total Paid:</b><input type="text" name="num" id="num" maxlength=9   onmouseover="isNumeric()" value=<?php
if($_REQUEST['submit'])
 {
 $select=mysqli_query($dbcnx ,"select  sum(paid) as addtion from accountentry") or die("select error".mysqli_error());
  $fetch=mysqli_fetch_array($select,MYSQLI_ASSOC);
 echo  $fetch['addtion']; 
 } 
 elseif($_REQUEST['search'])
 {
  $select1=mysqli_query($dbcnx ,"select  sum(paid) as addtion from accountentry where date between '$date' and '$date1' and branch='$branch'") or die("select error".mysqli_error());
  $fetch=mysqli_fetch_array($select1,MYSQLI_ASSOC);
 echo  $fetch['addtion'];
 }?> ><div id="number"></div>

 </td></tr>
	<tr height="30">
		<td colspan="10" align="right"><b>Cash:<?php
 
			 ?></b></td>
	</tr>
	<tr height="30">
		<td colspan="10" align="right"><b>Card:</b></td>
		</tr>

</td></tr>
</table></td></tr></table>
</fieldset>
</form>
<div style="font-size: 10px;color: #dadada;" id="dumdiv" align=center>


<script type="text/javascript">

var nume=document.getElementById('num').value;

   function isNumeric()
  {
	
      var elem=document.niw.num.value;
     if(elem!="") 
      {
        var numericExpression = /^[0-9]+$/;
	       if(elem.match(numericExpression))
          {
		      return true;
        	}
         else
         {
		    alert("Please Enter Only Number ");
		  document.niw.num.value="";
	 	   return false;
	     }
    }
}


function numinwrd()
  {
     var numbr=document.getElementById('num').value;
     var str=new String(numbr)   
     var splt=str.split("");
     var rev=splt.reverse();
     var once=['Zero', ' One', 'Two', 'Three', 'Four',  'Five', 'Six', 'Seven', 'Eight', 'Nine'];
     var twos=['Ten', ' Eleven', ' Twelve', ' Thirteen', ' Fourteen', ' Fifteen', ' Sixteen', ' Seventeen', ' Eighteen', ' Nineteen'];
     var tens=[ '', 'Ten', ' Twenty', ' Thirty', ' Forty', ' Fifty', ' Sixty', ' Seventy', ' Eighty', ' Ninety' ];
     numlen=rev.length;
     var word=new Array();
     
      var j=0;   
     for(i=0;i<numlen;i++)
       {
          switch(i)
           {
            case 0:
                  if((rev[i]==0) || (rev[i+1]==1))
                   {
                      word[j]='';                    
                   }
                   else
                   {
                     word[j]=once[rev[i]];
                    }
                   word[j]=word[j] ;
                   
                   break;
            case 1:
                abovetens();  
                   break;
              case 2:
                if(rev[i]==0)
                {
                  word[j]='';
                } 
               else if((rev[i-1]==0) || (rev[i-2]==0) )
                {
                   word[j]=once[rev[i]]+"Hundred ";                
                }
                else 
                {
                    word[j]=once[rev[i]]+"Hundred and";
                } 
               break;
             case 3:
                    if(rev[i]==0 || rev[i+1]==1)
                   {
                      word[j]='';                    
                   } 
                   else
                   {
                     word[j]=once[rev[i]];
                   }
                if((rev[i+1]!=0) || (rev[i] > 0))
                {
	                 word[j]= word[j]+" Thousand";
	              }
                  break;  
             case 4:
                  abovetens(); 
                    break;  
           
              case 5:
                   if((rev[i]==0) || (rev[i+1]==1))
                   {
                      word[j]='';                    
                   } 
                   else
                   {
                     word[j]=once[rev[i]];
                   }
                word[j]=word[j]+"Lakhs";
                  break;  
          
           case 6:
                  abovetens(); 
                    break;
         
          case 7:
                   if((rev[i]==0) || (rev[i+1]==1))
                   {
                      word[j]='';                    
                   } 
                   else
                   {
                     word[j]=once[rev[i]];
                   }
              word[j]= word[j]+"Crore";
                    break;  
          
           case 8:
                  abovetens(); 
                    break;    
                 default:
	               break;
              }
       
          j++;  
       
       }   
  
 function abovetens()
{
     if(rev[i]==0)
        {
            word[j]='';
        } 
    else if(rev[i]==1)
        {
           word[j]=twos[rev[i-1]];
        }
       else
         {
             word[j]=tens[rev[i]];
         }
}

word.reverse();
var finalw='';
for(i=0;i<numlen;i++)
{

  finalw= finalw+word[i];

}
document.getElementById('number').innerHTML=finalw;
}

</script>  



<?php include('footer.php');?>
