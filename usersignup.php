<!DOCTYPE html>
<html lang="en">
    <head>
		<meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"> 
		<meta name="viewport" content="width=device-width, initial-scale=1.0"> 
        <title>SignUp</title>
        <meta name="description" content="Custom Login Form Styling with CSS3" />
        <meta name="keywords" content="css3, login, form, custom, input, submit, button, html5, placeholder" />
        <meta name="author" content="Codrops" />
        <link rel="shortcut icon" href="images/hlogo.png"> 
        <link rel="stylesheet" type="text/css" href="css/style1.css" />
		<script src="js/modernizr.custom.63321.js"></script>
		
    </head>
    <body>
        <div class="container">
		
			<!-- Codrops top bar -->
            <div class="codrops-top">
                <a href="index.php">
                    <strong>&laquo; Return to Lost and Found </strong>
                </a>
                
            </div>
			
			<header>
			
				

				<div class="support-note">
					<span class="note-ie">Sorry, only modern browsers.</span>
				</div>
				<cetenr><h1><b>Sign Up</b></h1></center>
			</header>
            
			
			<section class="main">
				<form class="form-1" method="post" action="">
					<p class="field">
						<input type="text" name="txtFirstName" placeholder="First Name" title="Your First Name" required>
						<i class="" ></i>
					</p>
                    <p class="field">
                    <input type="text" name="txtLastName" placeholder="Last Name" title="Your Last Name" required>
						<i class="" ></i>
					</p>
                    <p class="field">
                    <input type="text" name="txtUserName" placeholder="User Name" title="UserName" required>
						<i class="" ></i>
					</p>                    
						<p class="field">
							<input type="password" name="txtPassword" placeholder="Password" title="Password" required>
							<i class=""></i>
					</p>
					<p class="field">
							<input type="password" name="txtConfirmPassword" placeholder="Confirm Password" title="Password" required>
							<i class=""></i>
					</p>
                    
                    <p class="field">
                    <input type="text" name="txtEmail" placeholder="Email Address" title="Your Email Address" required>
						<i class="" ></i>
					</p>
						<p class="field">
                    <input type="text" name="txMobile" placeholder="Mobile Number" title="Your Mobile Number" required maxlength="10">
						<i class="" ></i>
					</p>
                  
                    <p class="field">
                    	Gender:&nbsp;&nbsp;&nbsp;<select name="cmbGender" title="Select Gender" required="required">
                        	<option value="Male">Male</option>
                            <option value="Female">Female</option> 
                        </select>						
					</p>
                      <br>
                    <p class="field">
                    	<textarea name="txtAddress" placeholder="You Address" required rows="3" cols="32"></textarea>
					</p>
						<p class="field">
                        <br>
							Already a Member?&nbsp;<a title="Already a Member?" href="userlogin.php"><strong>LogIn</strong></a>
					</p>
					<p class="submit">
					<button type="submit" name="submit" title="Sign Up">Submit</button>
                   
				</form>
			</section>
        </div>
    </body>
</html>
<?php
	if(!isset($_SESSION))
	{
		session_start();
	}
	include('config.php');
	if(isset($_POST['txtFirstName']) and isset($_POST['txtLastName']) and isset($_POST['txtUserName']) and 
	isset($_POST['txtPassword']) and isset($_POST['txtConfirmPassword']) and isset($_POST['txtEmail']) and 
	isset($_POST['txMobile']) and isset($_POST['cmbGender']
	) and isset($_POST['txtAddress']))
	{
		
		$firstname=$_POST['txtFirstName'];
		$lastname=$_POST['txtLastName'];
		$username=$_POST['txtUserName'];
		$email=$_POST['txtEmail'];
		$password=sha1($_POST['txtPassword']);
		$confirmPassword=sha1($_POST['txtConfirmPassword']);
		$mobile=$_POST['txMobile'];
		$gender=$_POST['cmbGender'];
		$address=$_POST['txtAddress'];
		$passchars=strlen($_POST['txtPassword']);
		$confirmcode=rand(1000,9999);
		
		// Check if email exists using prepared statement
		$stmt = mysqli_prepare($con, "SELECT EmailID FROM usermaster WHERE EmailID=?");
		mysqli_stmt_bind_param($stmt, "s", $email);
		mysqli_stmt_execute($stmt);
		$resultsel = mysqli_stmt_get_result($stmt);
		
		// Check if mobile exists using prepared statement
		$stmt2 = mysqli_prepare($con, "SELECT MobileNumber FROM usermaster WHERE MobileNumber=?");
		mysqli_stmt_bind_param($stmt2, "s", $mobile);
		mysqli_stmt_execute($stmt2);
		$resultsel2 = mysqli_stmt_get_result($stmt2);
		//mail Confirmation code		
		 
		if(mysqli_num_rows($resultsel)==0)
		{
			if(mysqli_num_rows($resultsel2)==0)
			{	
			if($passchars>=6)
			{
				if($password==$confirmPassword and $confirmPassword==$password)
				{
					// Generate next UserID with leading zeros (001, 002, 003, etc.)
					$queryMaxID = "SELECT MAX(CAST(UserID AS UNSIGNED)) as maxid FROM usermaster";
					$resultMaxID = mysqli_query($con, $queryMaxID);
					$rowMaxID = mysqli_fetch_array($resultMaxID);
					$nextID = str_pad(($rowMaxID['maxid'] + 1), 3, '0', STR_PAD_LEFT);
					
					// Insert new user using prepared statement
					$stmt_insert = mysqli_prepare($con, "INSERT INTO usermaster(UserID,FirstName,LastName,UserName,Password,EmailID,MobileNumber,Gender,Address1) VALUES(?,?,?,?,?,?,?,?,?)");
					mysqli_stmt_bind_param($stmt_insert, "sssssssss", $nextID, $firstname, $lastname, $username, $password, $email, $mobile, $gender, $address);
					$result = mysqli_stmt_execute($stmt_insert);		
					
						if($result)
						{		   								
									$from="Lost And Found";
									$subject = 'Confirmation Code';  
									$message = "Your Email Address has been Register to <a href='http://www.lostandfound.com'>Lost And Found</a><br>Your UserName is:".$email."<br>Password:".$_POST['txtPassword']; 
									// mail($email, $subject, $message); // Commented out - mail() may not work on localhost
									$_SESSION['login_user']=$email;																				
									header("location:home.php");
						}
						else
						{
							echo "<center>Something went wrong</center>";						
						}
					}
					else
					{
						echo "<center>Password Doesn't Matches</center>";
					}
			}
			else
			{
					echo "<center>Paasword must 6 to 32 characters long</center>";
			}
			}
		
		else
		{
				echo "<center>Mobile Number is  Already Registered</center>";
		}
	}
			else
			{
				echo "<center>Email Already Exists</center>";	
			}
		}
		else
		{
			
		}
	
?>
