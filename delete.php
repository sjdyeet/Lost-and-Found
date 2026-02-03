<!DOCTYPE html>
<html>
<head>
<?php
			include('loginvarifier.php');
?>
<title>Change Password</title>
<link rel="shortcut icon" href="images/hlogo.png"> 
	<meta http-equiv="X-UA-Compatible" content="IE=EmulateIE7; IE=EmulateIE9">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no"/>
    <link rel="stylesheet" type="text/css" href="css/style2.css" media="all" />
    <link rel="stylesheet" type="text/css" href="css/demo2.css" media="all" />
</head>
<body background="images/bgnoise_lg.png">
<div class="container">
			<!-- freshdesignweb top bar -->
            <div class="freshdesignweb-top">
                <a href="home.php" target=""><b>Home</b></a>
                <a href="changepass.php" target=""><b>Change Password</b></a>
                <a href="editprofile.php" target=""><b>Edit Profile</b></a>
               
                
                <span class="right">
                    <a href="logout.php">
                        <strong>LogOut(<?php echo $login_session; ?>)</strong>
                    </a>
                </span>
                <div class="clr"></div>
            </div>
           
			<header>
				<h1>Delete Records?</h1>
            </header>       
      <div  >
    		  
				
                
            	<?php
					if(!isset($_SESSION))
					{
						session_start();	
					}
					include('config.php');
					
					if(isset($_GET['id']))
					{
						$id = $_GET['id'];
						$del_query = "DELETE FROM foundmaster WHERE FoundID = {$id} AND EmailAdd='{$login_session}'";
						$del_result = mysqli_query($con, $del_query) or die(mysqli_error($con));
						if(mysqli_affected_rows($con) > 0)
						{
							echo "<center>Record deleted successfully.</center>";
						}
						else
						{
							echo "<center>Could not delete record or record not found.</center>";
						}
						echo "<center><a href='home.php'>Back to Home</a></center>";
					}
					
					$query="Select * from foundmaster where EmailAdd='{$login_session}'";
					$result=mysqli_query($con, $query) or die(mysqli_error($con));
					if(mysqli_num_rows($result) > 0)
					{
						echo "<table border='1' style='width:100%; color:white;'><tr><th>Product</th><th>Action</th></tr>";
						while($row=mysqli_fetch_array($result))
						{
							
							?>
							<tr>
								<td style='text-align:center;'><?php echo $row['ProductName']; ?></td>
								<td style='text-align:center;'><a style='color:red;' href="delete.php?id=<?php echo $row['FoundID']; ?>">Delete</a></td>
							</tr>
							<?php
						}
						echo "</table>";
					}
					else
					{
						echo "<center>No records to delete.</center>";
					}
				?>	
</div>      
</div>

</body>
</html>



