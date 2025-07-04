<?php
class DBConnection{
	// function getConnection(){
	//   //change to your database server/user name/password
	// 	mysql_connect("localhost","chennaid","``0909ECR+123cdc~~~") or
    //      die("Could not connect: " . mysql_error());
    // //change to your database name
	// 	mysql_select_db("oms") or 
	// 	     die("Could not select database: " . mysql_error());
	// }


	function getConnection(){
		//change to your database server/user name/password
		  mysqli_connect("localhost","chennaid_root","``0909ECR+123cdc~~~","chennaid_broadway") or
		  
		   die("Could not connect: " . mysql_error());
	  //change to your database name
		//   mysql_select_db("oms") or 
		// 	   die("Could not select database: " . mysql_error());
	  }
}
?>