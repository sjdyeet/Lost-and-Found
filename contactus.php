<?php
	include('config.php');
	if(!isset($_SESSION))
	{
		session_start();
	}
	if(isset($_POST['txtName']) and isset($_POST['txtEmail']) and isset($_POST['txtMessage']) and isset($_POST['txtSubject']))
	{
			$name=$_POST['txtName'];
			$email=$_POST['txtEmail'];
			$message=$_POST['txtMessage'];
			$subject=$_POST['txtSubject'];
			$date=date("Y-m-d");
			$stmt = mysqli_prepare($con, "INSERT INTO querymaster(PersonName,EmailAddress,Query,Subject,Date,flag) VALUES(?,?,?,?,?,'1')");
			mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $message, $subject, $date);
			$result=mysqli_stmt_execute($stmt);
			
			if($result)
			{
				$ref = $_SERVER["HTTP_REFERER"];
				
				if ( $ref == '{$ref}' )
				{
					echo "<script>alert('You Query is Submitted Succesfully');</script>";
					header( "refresh:0; url=home.php" );

				}
				else
				{
					echo "<script>alert('You Query is Submitted Succesfully');</script>";
					header( "refresh:0; url=index.php" );
				}			
			}
			else
			{
					echo "Could not submit your Query";
									
			}						
	}
	else
	{
			echo "Some Values are missing";	
	}
?>