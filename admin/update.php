<?php
	include('../config.php');
	include('loginvarifier.php');
	if(isset($_POST['txtFirstName']) and isset($_POST['txtLastName']) and isset($_POST['txtUserName']) and 
	isset($_POST['txtEmail']) and isset($_POST['txtMobileNumber']))
	{
			$firstName=$_POST['txtFirstName'];
			$lastName=$_POST['txtLastName'];
			$userName=$_POST['txtUserName'];
			$email=$_POST['txtEmail'];
			$mobil=$_POST['txtMobileNumber'];
			$stmt = mysqli_prepare($con, "UPDATE adminmaster SET FirstName=?, LastName=?, UserName=?, EmailID=?, MobileNumber=? WHERE EmailID=?");
			mysqli_stmt_bind_param($stmt, "ssssss", $firstName, $lastName, $userName, $email, $mobil, $login_session);
			$result=mysqli_stmt_execute($stmt);
			if($result)
			{
				echo "<script>alert('Successfully Updated');</script>";
				header( "refresh:0; url=myprofile.php" );			
			}
			else
			{
				echo "<script>alert('Something Went Wrong Could not update');</script>";
				header( "refresh:0; url=myprofile.php" );
			}
			
		}
		
	elseif(isset($_POST['txtNewPassword']) and isset($_POST['txtConfirmPassword']))
	{
		$newPassword=$_POST['txtNewPassword'];
		$confirmPassword=$_POST['txtConfirmPassword'];		
		$lenght=strlen($confirmPassword);
		if($lenght>=6 and $lenght<=32)
		{
			if($newPassword==$confirmPassword and $confirmPassword==$newPassword)
			{
				$stmt = mysqli_prepare($con, "UPDATE adminmaster SET Password=? WHERE EmailID=?");
				mysqli_stmt_bind_param($stmt, "ss", $newPassword, $login_session);
				$result=mysqli_stmt_execute($stmt) or die(mysqli_error($con));
				if($result)
				{
					echo "<script>alert('Successfully Updated');</script>";
					header( "refresh:0; url=myprofile.php" );	
				}
				else
				{
					echo "<script>alert('Something Went Wrong Could not update');</script>";
					header( "refresh:0; url=myprofile.php" );
				}
			}
			else
			{		echo "<script>alert('Password Doesn't matches');</script>";								
		   			 header( "refresh:0; url=myprofile.php" );	
			}
		}
		else
		{			
				echo "<script>alert('Characters should in the range of 6 to 32');</script>";
				header( "refresh:0; url=myprofile.php" );			
		}
	}
	else
	{
		echo "<script>alert('Some Error');</script>";
	}

?>