<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="content-type" content="text/html; charset=utf-8" />
        <?php
			include('loginvarifier.php');
		?>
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
		<title>Settings</title>
       
        <!-- CSS Reset -->
		<link rel="stylesheet" type="text/css" href="css/reset.css" tppabs="http://www.xooom.pl/work/magicadmin/css/reset.css" media="screen" />
       
        <!-- Fluid 960 Grid System - CSS framework -->
		<link rel="stylesheet" type="text/css" href="css/grid.css" tppabs="http://www.xooom.pl/work/magicadmin/css/grid.css" media="screen" />
		
       
        
        <!-- Main stylesheet -->
        <link rel="stylesheet" type="text/css" href="css/styles.css" tppabs="http://www.xooom.pl/work/magicadmin/css/styles.css" media="screen" />
        
        <!-- Themes. Below are several color themes. Uncomment the line of your choice to switch to different color. All styles commented out means blue theme. -->
        <link rel="stylesheet" type="text/css" href="css/theme-blue.css" tppabs="http://www.xooom.pl/work/magicadmin/css/theme-blue.css" media="screen" />
       
        
		<!-- JQuery engine script-->
		<script type="text/javascript" src="jquery/jquery-1.3.2.min.js" tppabs="http://www.xooom.pl/work/magicadmin/js/jquery-1.3.2.min.js"></script>
        
       
	</head>
	<body style="margin: 0; padding: 0;">
    	<!-- Header -->
        <div id="header">
            <!-- Header. Status part -->
            <div id="header-status">
                <div class="container_12">
                    <div class="grid_8">
					&nbsp;
                    </div>
                    <div class="grid_4" style="text-align: right;">
                        <span style="display: inline-block; padding: 10px 20px; margin: 10px; background: #333; color: #fff; border-radius: 4px; font-weight: bold;">Welcome, Admin</span>
                        <a href="../logout.php?redirect=index.php" id="logout" style="display: inline-block; padding: 10px 20px; margin: 10px; background: #b81d22; color: #fff; text-decoration: none; border-radius: 4px; font-weight: bold; transition: all 0.3s ease;">Logout</a>
                    </div>
                </div>
                <div style="clear:both;"></div>
            </div> <!-- End #header-status -->
            
            <!-- Header. Main part -->
            <div id="header-main">
                <div class="container_12">
                    <div class="grid_12">
                        <div id="logo">
                            <ul id="nav">
                                 <li  title="View Your Dashboad"><a href="admin.php">Dashboard</a></li>  
                                 <li><a href="lost.php" title="Lost Something?">Lost</a></li>
                                <li><a href="found.php" title="Found Something?">Found</a></li> 
                                <li><a href="messages.php" title="You Might Have Some Messages">Messages(<?php echo $count; ?>)</a></li>

                                <li ><a href="myprofile.php" title="View Or Change Your Profile Settings">My Profile</a></li>
                                <li id="current"><a href="Setting.php" title="Add or Remove Some Settings">Settings</a></li>
                            </ul>
                        </div><!-- End. #Logo -->
                    </div><!-- End. .grid_12-->
                    <div style="clear: both;"></div>
                </div><!-- End. .container_12 -->
            </div> <!-- End #header-main -->
            <div style="clear: both;"></div>
            <!-- Sub navigation -->
            
        </div> <!-- End #header -->
        
		<div class="container_12">
            <!-- Categories list -->
            <div class="grid_6">
                
                <div class="module">
                     <h2><span> Add/Remove Categories</span></h2>
                        
                     <div class="module-body">
                     <?php
							// Handle category addition
							if(isset($_POST['txtCategory']) && !empty($_POST['txtCategory'])) {
								$categoryName = $_POST['txtCategory'];
								$stmt = mysqli_prepare($con, "INSERT INTO categorymaster (CategoryName) VALUES (?)");
								mysqli_stmt_bind_param($stmt, "s", $categoryName);
								mysqli_stmt_execute($stmt);
								mysqli_stmt_close($stmt);
							}
							
							$query="select *from categorymaster";
							$result=mysqli_query($con, $query);
							while($row=mysqli_fetch_array($result,MYSQLI_ASSOC))
							{								
					?>
                    	 <a href="deletemessages.php?cat=<?php echo htmlspecialchars($row['CategoryID'], ENT_QUOTES, 'UTF-8'); ?>" class="removable" id="<?php echo htmlspecialchars($row['CategoryID'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($row['CategoryName'], ENT_QUOTES, 'UTF-8'); ?></a><br />
                    <?php			
							}
					 ?>
  
                         <form method="post">
                            <fieldset>
                                <input type="text" required="required" class="input-medium" name="txtCategory" />&nbsp;&nbsp;<input class="submit-green" type="submit" value="Add category" />
                            </fieldset>
                         </form>
                     </div>
                </div> <!-- module -->
                <div style="clear:both;"></div>
			</div> <!-- End .grid_6 -->
            
            <div style="clear:both;"></div>
        </div> <!-- End .container_12 -->
		
	</body>
</html>

