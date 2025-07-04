
<?php
$sdate=$_GET['sdate'];
$edate=$_GET['edate'];
$edate=$_GET['edate'];

include('config.php');
$sdate=$_GET['sdate'];
$edate=$_GET['edate'];
echo $sdate;
echo $edate;
//header to give the order to the browser
header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=exported-data.csv');

//select table to export the data
$select_table=mysqli_query($dbcnx,"select * from  flapsurgerypendingcases where treatmentdate between '$sdate' and '$edate' ");
$rows = mysqli_fetch_assoc($select_table,MYSQLI_ASSOC);

if ($rows)
{
getcsv(array_keys($rows));
}
while($rows)
{
getcsv($rows);
$rows = mysqli_fetch_assoc($select_table,MYSQLI_ASSOC);
}

// get total number of fields present in the database
function getcsv($no_of_field_names)
{
$separate = '';


// do the action for all field names as field name
foreach ($no_of_field_names as $field_name)
{
if (preg_match('/\\r|\\n|,|"/', $field_name))
{
$field_name = '' . str_replace('', $field_name) . '';
}
echo $separate . $field_name;

//sepearte with the comma
$separate = ',';
}

//make new row and line
echo "\r\n";
}
?>
















  




