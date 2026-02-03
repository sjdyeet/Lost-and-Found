<?php
include('../config.php');
$query="Select *from querymaster where flag=1";
$result=mysqli_query($con, $query) or die(mysqli_error($con));
$count=0;
while($row=mysqli_fetch_array($result,MYSQLI_ASSOC))
{
	$count++;
}
?>
