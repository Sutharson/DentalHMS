 <?php 



 session_start();




  global  $tbl_name,$pagelinks,$page,$pagination;



 $adjacents=4;



  $limit = 5;   



   $query=mysqli_query($dbcnx, "SELECT COUNT(*) as num FROM $tbl_name");



   $total_pages=mysqli_fetch_array($query, MYSQLI_ASSOC);



    $total_pages = $total_pages['num'];



	if($page < $pagelinks){ $plimit=$pagelinks; $start=1;}else{ $plimit=$page+5; $start=$page-5;}



	if(isset($_GET['page']))



	  $page = $_GET['page'];



    if($page)



        $start = ($page - 1) * $limit;             //first item to display on this page



    else



        $start = 0;                                //if no page var is given, set start to 0



    



    /* Get data. */



	



    $sql = "SELECT  * FROM  $tbl_name  order by id desc LIMIT $start, $limit";



    $result = mysqli_query($dbcnx, $sql);



    



    /* Setup page vars for display. */



	 



    if ($page == 1) $page = 1;                    //if no page var is given, default to 1.



    $prev = $page - 1;                            //previous page is page - 1



    $next = $page + 1;                            //next page is page + 1



    $lastpage = ceil($total_pages/$limit);        //lastpage is = total pages / items per page, rounded up.



    $lpm1 = $lastpage - 1;                        //last page minus 1



    



    /* Now we apply our rules and draw the pagination object.



        We're actually saving the code to a variable in case we want to draw it more than once.



    */



	$pagination = "";



	if($page < $pagelinks){ $lmpl=$pagelinks; $start=1;}else{ $plimit=$page+5; $start=$page-5;}



	



	



    if($lastpage > 1)



    {    



        $pagination .= "<div class=\"pagination\">";



       //First Button



		if($page > 1)



	$pagination.= "<a href=\"$targetpag?page=1\"><span class=\"correntnext\"><b>First</b></span></a>";



	else



	$pagination.= "";



	  //previous button



        if ($page > 1)



            $pagination.= "<a href=\"$targetpage?page=$prev\"><span class=\"correntnext\"><b>previous</b></span></a>";



        else



            $pagination.= "";    



        



        //pages    



        if ($lastpage < 2 + ($adjacents * 2))    //not enough pages to bother breaking it up



        {    



            for ($counter = 1; $counter <= $lastpage; $counter++)



            {



                if ($counter == $page)



                    $pagination.= "<span class=\"current\">$counter</span>";



                else



                    $pagination.= "<a href=\"$targetpage?page=$counter\"><span class=\"correntnext\">$counter</span></a>";                    



            }



        }



        elseif($lastpage >  $adjacents * 2)    //enough pages to hide some



        {



            //close to beginning; only hide later pages



            if($page < 1 + ($adjacents * 2))        



            {



                for ($counter = 1; $counter < 2 + ($adjacents * 2); $counter++)



                {



                    if ($counter == $page)



                        $pagination.= "<span class=\"current\">$counter</span>";



                    else



                        $pagination.= "<a href=\"$targetpage?page=$counter\"><span class=\"correntnext\">$counter</span></a>";                    



                }



               /* $pagination.= "...";



                $pagination.= "<a href=\"$targetpage?page=$lpm1\"><b>$lpm1</b></a>";



                $pagination.= "<a href=\"$targetpage?page=$lastpage\"><b>$lastpage</b></a>";*/   



            }



            //in middle; hide some front and some back



            elseif($lastpage - ($adjacents * 2) > $page && $page > ($adjacents * 2))



            {



              /* $pagination.= "<a href=\"$targetpage?page=1\">1</a>";



                $pagination.= "<a class='correntnext' href=\"$targetpage?page=2\">2</a>";



                $pagination.= "...";*/



                for ($counter = $page - $adjacents; $counter <= $page + $adjacents; $counter++)



                {



                    if ($counter == $page)



                        $pagination.= "<span class=\"current\">$counter</span>";



                    else



                        $pagination.= "<a href=\"$targetpage?page=$counter\"><span class=\"correntnext\">$counter</span></a>";                    



                }



                /*$pagination.= "...";



                $pagination.= "<a href=\"$targetpage?page=$lpm1\"><b>$lpm1</b></a>";



                $pagination.= "<a href=\"$targetpage?page=$lastpage\"><b>$lastpage</b></a>";      */  



            }



            //close to end; only hide early pages



            else



            {



                /*$pagination.= "<span class=\"correntnext\"><a href=\"$targetpage?page=1\">1</a></span>";



                $pagination.= "<span class=\"correntnext\"><a href=\"$targetpage?page=2\">2</a></span>";



                $pagination.= "...";*/



                for ($counter = $lastpage - (2 + ($adjacents * 2)); $counter <= $lastpage; $counter++)



                {



                    if ($counter == $page)



                        $pagination.= "<span class=\"current\">$counter</span>";



                    else



                        $pagination.= "<a href=\"$targetpage?page=$counter\"><span class=\"correntnext\">$counter</span></a>";                    



                }



            }



        }



        //next button



        if ($page < $counter - 1)



            $pagination.= "<a href=\"$targetpage?page=$next\"><span class=\"correntnext\"><b>next</b></span></a>";



        else



            $pagination.= "";



			//last Button



		if($page==$lastpage)



		 $pagination.= ""; 



	 	  else



	 	   $pagination.= "<a href=\"$targetpage?page=$lastpage\"><span class=\"correntnext\"><b>Last</b></span></a>";



        $pagination.= "</div>\n";        



    }



	?>