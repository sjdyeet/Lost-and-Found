<!DOCTYPE html>
<html>
<head>
<?php
			include('loginvarifier.php');
?>
<title>Lost Something</title>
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
                <a href="found.php" target=""><b>Found</b></a>
                <span class="right">
                    <a href="logout.php">
                        <strong>LogOut(<?php echo $login_session; ?>)</strong>
                    </a>
                </span>
                <div class="clr"></div>
            </div>
			<header>
				<h1>Did you Lost Something?</h1>
            </header>       
      <div  class="form">
      <?php      	  
				include('config.php');
				$query="Select *from usermaster where EmailId='{$login_session}'";
				
				$result=mysqli_query($con, $query) or die(mysqli_error($con));
				
				while($row=mysqli_fetch_array($result))
				{
					
			?>
    		<form id="contactform" method="post" action="" enctype="multipart/form-data"> 
    			<p class="contact"><label for="name">Product Name</label></p> 
    			<input id="name" name="txtProduct" placeholder="Lost Thing" required tabindex="1" type="text" title="Lost thing"> 
    			 
    			<p class="contact"><label for="email">Image</label></p> 
    			<input type="file" name="file" tabindex="2" required>
                
                <p class="contact"><label for="username">Lost From</label></p> 
    			<input id="username" name="txtLostFrom" placeholder="Where did you Lost?" required tabindex="3" type="text" title="Where did you Found?"> 
    			 <p class="contact"><label for="username">Contact Number</label></p> 
    			<input id="username" name="txtMobileNumber" placeholder="Your Contact Number" required tabindex="4" type="text" title="Provide Your Contact Number"> 
                <p class="contact"><label for="username">Email Address</label></p> 
    			<input id="username" name="txtEmail" value="<?php echo $row['EmailID']; ?>" placeholder="Your Email Address" readonly required tabindex="5" type="text" title="Your Email Address"> 
                  <?php
			   }
				?>
                <p class="contact"><label for="username">Person Name</label></p> 
    			<input id="username" name="txtPersonName" placeholder="The Person Who have Lost" required tabindex="6" type="text" title="The Person Who have found?">  
        
               
  			<p class="contact"><label for="username">Category</label></p> 
            <select tabindex="7" class="select-style gender" name="txtCategory">
            <?php
							include('config.php');
							$query="select *from categorymaster ORDER BY CategoryName ASC";
							$result=mysqli_query($con, $query);
							while($row=mysqli_fetch_array($result,MYSQLI_ASSOC))
							{
								echo "<option value='".$row['CategoryName']."'>".$row['CategoryName']."</option>";	
							}
			?>
           
            
            </select><br><br>
            
            
            <input class="buttom" name="submit" id="submit" tabindex="8" value="Add Lost" type="submit"> 	 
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

	if($_SERVER['REQUEST_METHOD'] === 'POST')
	{
		if(
			isset($_POST['txtProduct']) && isset($_POST['txtCategory']) && isset($_POST['txtLostFrom']) &&
			isset($_POST['txtPersonName']) && isset($_POST['txtMobileNumber']) && isset($_POST['txtEmail']) &&
			isset($_FILES["file"]["name"])
		)
		{
			$product=$_POST['txtProduct'];
			$cat=$_POST['txtCategory'];
			$lostFrom=$_POST['txtLostFrom'];
			$person=$_POST['txtPersonName'];
			$contact=$_POST['txtMobileNumber'];
			$Email=$_POST['txtEmail'];	
			$filename=$_FILES["file"]["name"];
			$filetype=$_FILES["file"]["type"];
			$filesize=$_FILES["file"]["size"];
			$fileerror=$_FILES["file"]["error"];
			$tempname=$_FILES["file"]["tmp_name"];

			$maxSize = 2 * 1024 * 1024; // 2MB limit

			if ((($filetype == "image/gif") or ($filetype == "image/jpg") or ($filetype == "image/jpeg") or 
			($filetype == "image/pjpeg")) and ($filesize <= $maxSize))
			{
				$username=$_SESSION['login_user'];
			  	if ($fileerror> 0)
				{
				  echo "File Error :  " . $fileerror . "<br />";
				}
				else {			  		  		  	  		  	  
				  if (file_exists("uploads/".$filename))
					{
					   echo "<b>".$filename . " already exists. </b>";
					}else
					{

					   move_uploaded_file($tempname,"uploads/".$filename);
					   ?>
						 <center>Uploaded File:<br>
						 <img src="uploads/<?php echo $filename; ?>"  width="250" height="250" alt="Image path Invalid" ></center> 
                     <?php
						 // Insert using prepared statement
						 $stmt = mysqli_prepare($con, "INSERT INTO lostmaster(ProductName,Category,Image,LostFrom,ContactNumber,EmailAdd,PersonName) VALUES(?,?,?,?,?,?,?)");
						 mysqli_stmt_bind_param($stmt, "sssssss", $product, $cat, $filename, $lostFrom, $contact, $Email, $person);
						 $result = mysqli_stmt_execute($stmt);
					if($result)
						{
							echo "<script>alert('Added Successfully');</script>";						
				   		$_SESSION['user_signup']=$username;																
									header( "refresh:0; url=index.php" );	
						}
						else
						{
							echo "<script>alert('Could Not Add');</script>";										 														
									header( "refresh:0; url=lost.php" );	
						}
					}
				}
			}
			else
	  	{
		  echo "<b><center>";
	  echo "Invalid file Type ::<br> file type ::".$filetype." <br> file size::: ".$filesize.", limit: ".$maxSize." bytes";
	  echo "</center></b>";
		}
		}
		else
		{
			echo "Some Values are Missing";
		}
	}
?>