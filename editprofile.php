<!DOCTYPE html>
<html>
<head>
<?php
			include('loginvarifier.php');
?>
<title>Edit Profile</title>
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
               
                
                <span class="right">
                    <a href="logout.php">
                        <strong>LogOut(<?php echo $login_session; ?>)</strong>
                    </a>
                </span>
                <div class="clr"></div>
            </div>
           
			<header>
				<h1>Edit Profile</h1>
            </header>       
      <div  class="form" >
     
     	<?php      	  
				include('config.php');
				$query="Select *from usermaster where EmailId='{$login_session}'";
				
				$result=mysqli_query($con, $query) or die(mysqli_error($con));
				
				while($row=mysqli_fetch_array($result))
				{
					
			?>
    		<form id="contactform" method="post" action="">  
             
    			<p class="contact"><label for="name">First Name</label></p> 
    			<input id="name" name="txtFirstName" required tabindex="1" type="text" title="Change First Name"> 
                
                <p class="contact"><label for="name">Last Name</label></p> 
    			<input id="name" name="txtLastName" required tabindex="2" type="text" title="Change Last Name"> 
    			 
                <p class="contact"><label for="username">User Name</label></p> 
    			<input id="username" name="txtUserName" required tabindex="3" type="text" title="Change User Name">
                 
    			 <p class="contact"><label for="username">Contact Number</label></p> 
    			<input id="username" name="txtMobileNumber" required tabindex="4" type="text" title="Change Contact Number"> 
                
                <p class="contact"><label for="username">Email Address</label></p> 
    			<input id="username" value="<?php echo $row['EmailID']; ?>" name="txtEmail" readonly required tabindex="5" type="text" title="Your Email Address"> 
                <?php
			   }
				?>               
        
               
  			<p class="contact"><label for="username" >Gender</label></p> 
            <select tabindex="7" class="select-style gender" name="txtGender">
           
           <option value="Male">Male</option>
           <option value="Female">Female</option>
            
            </select><br><br>
            
            
            <input class="buttom" name="submit" id="submit" tabindex="8" value="Change" type="submit"> 	 
   </form> 
   
</div>      
</div>

</body>
</html>



<?php
	include('config.php');
	if(!isset($_SESSION))
	{
		session_start();
	}

	if((isset($_POST['txtFirstName'])) and isset($_POST['txtLastName']) and isset($_POST['txtUserName']) and 
	isset($_POST['txtMobileNumber']) and isset($_POST['txtEmail']) and isset($_POST['txtGender']))
	{		
		$firstname=$_POST['txtFirstName'];		
		$lastname=$_POST['txtLastName'];
		$username=$_POST['txtUserName'];
		$contact=$_POST['txtMobileNumber'];
		$Email=$_POST['txtEmail'];	
		$gender=$_POST['txtGender'];
		
		$query="UPDATE usermaster SET FirstName='{$firstname}', LastName='{$lastname}', UserName='{$username}', MobileNumber='{$contact}', EmailID='{$Email}', Gender='{$gender}' WHERE EmailID='{$login_session}'";
		$result= mysqli_query($con, $query) or die(mysqli_error($con));
		
		if($result)
		{
			echo "<script>alert('Updated Successfully');</script>";
			header( "refresh:0; url=editprofile.php" );
		}
		else
		{
			echo "<script>alert('Could not update');</script>";
			header( "refresh:0; url=editprofile.php" );	
		}
	}	  
?>