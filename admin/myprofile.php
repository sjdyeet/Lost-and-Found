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
		<title><?php echo $login_session; ?></title>
       
        <!-- CSS Reset -->
		<link rel="stylesheet" type="text/css" href="css/reset.css" tppabs="http://www.xooom.pl/work/magicadmin/css/reset.css" media="screen" />
       
        <!-- Fluid 960 Grid System - CSS framework -->
		<link rel="stylesheet" type="text/css" href="css/grid.css" tppabs="http://www.xooom.pl/work/magicadmin/css/grid.css" media="screen" />
		
       
        
        <!-- Main stylesheet -->
        <link rel="stylesheet" type="text/css" href="css/styles.css" tppabs="http://www.xooom.pl/work/magicadmin/css/styles.css" media="screen" />
        
        
        
        <!-- Table sorter stylesheet -->
        <link rel="stylesheet" type="text/css" href="css/tablesorter.css" tppabs="http://www.xooom.pl/work/magicadmin/css/tablesorter.css" media="screen" />
        
        <!-- Themes. Below are several color themes. Uncomment the line of your choice to switch to different color. All styles commented out means blue theme. -->
        <link rel="stylesheet" type="text/css" href="css/theme-blue.css" tppabs="http://www.xooom.pl/work/magicadmin/css/theme-blue.css" media="screen" />
       
        
		<!-- JQuery engine script-->
		<script type="text/javascript" src="jquery/jquery-1.3.2.min.js" tppabs="http://www.xooom.pl/work/magicadmin/js/jquery-1.3.2.min.js"></script>
        
		<!-- JQuery WYSIWYG plugin script -->
		<script type="text/javascript" src="jquery/jquery.wysiwyg.js" tppabs="http://www.xooom.pl/work/magicadmin/js/jquery.wysiwyg.js"></script>
        
        <!-- JQuery tablesorter plugin script-->
		<script type="text/javascript" src="jquery/jquery.tablesorter.min.js" tppabs="http://www.xooom.pl/work/magicadmin/js/jquery.tablesorter.min.js"></script>
        
		<!-- JQuery pager plugin script for tablesorter tables -->
		<script type="text/javascript" src="jquery/jquery.tablesorter.pager.js" tppabs="http://www.xooom.pl/work/magicadmin/js/jquery.tablesorter.pager.js"></script>
        
		<!-- JQuery password strength plugin script -->
		<script type="text/javascript" src="jquery/jquery.pstrength-min.1.2.js" tppabs="http://www.xooom.pl/work/magicadmin/js/jquery.pstrength-min.1.2.js"></script>
        
		<!-- JQuery thickbox plugin script -->
		<script type="text/javascript" src="jquery/thickbox.js" tppabs="http://www.xooom.pl/work/magicadmin/js/thickbox.js"></script>
		
        
        <!-- Initiate tablesorter script -->
        <script type="text/javascript">
			$(document).ready(function() { 
				$("#myTable") 
				.tablesorter({
					// zebra coloring
					widgets: ['zebra'],
					// pass the headers argument and assing a object 
					headers: { 
						// assign the sixth column (we start counting zero) 
						6: { 
							// disable it by setting the property sorter to false 
							sorter: false 
						} 
					}
				}) 
			.tablesorterPager({container: $("#pager")}); 
		}); 
		</script>
        
        <!-- Initiate password strength script -->
		<script type="text/javascript">
			$(function() {
			$('.password').pstrength();
			});
        </script>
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
                                <li id="current"><a href="myprofile.php" title="View Or Change Your Profile Settings">My Profile</a></li>
                                <li><a href="Setting.php" title="Add or Remove Some Settings">Settings</a></li>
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
            <div style="clear:both;"></div>
            
            <div class="grid_6">
                
                <div class="module">
                     <h2><span>Edit Profile</span></h2>
                        
                     <div class="module-body">                                                 
                         <form action="update.php" method="post">
                       		<table>                           
                            	<tr>
                                <?php
									include('../config.php');
									$query="SELECT *FROM adminmaster WHERE emailid ='{$login_session}'";
									$result=mysqli_query($con, $query) or die(mysqli_error($con));
									while($row=mysqli_fetch_array($result,MYSQLI_ASSOC))
									{
								 ?>
                                	<td>First Name</td>
                                    <td><input type="text" class="input-medium" name="txtFirstName" required="required" 
                                    value="<?php echo $row['FirstName']; ?>" /></td>
                                </tr>
                                <tr>
                                	<td>Last Name</td>
                                    <td><input type="text" class="input-medium" name="txtLastName" required="required" 
                                    value="<?php  echo $row['LastName']; ?>" /> </td>
                                </tr>
                                <tr>
                                	<td>User Name</td>
                                    <td><input type="text" class="input-medium" name="txtUserName" required="required"
                                    value="<?php  echo $row['UserName']; ?>" /></td>
                                </tr>
                                <tr>
                                	<td>Email Address</td>
                                    <td><input type="text" class="input-medium" name="txtEmail" required="required"
                                    value="<?php  echo $row['EmailID']; ?>"/></td>
                                </tr>
								<tr>
                                	<td>Mobile Number</td>
                                    <td><input type="text" class="input-medium" name="txtMobileNumber" required="required"
                                    value="<?php  echo $row['MobileNumber']; ?>" /></td>
                                </tr>
                                <?php
									}
									?>
                            </table>
                            
                            <fieldset>
                            
                                &nbsp;&nbsp;<input class="submit-green" type="submit" value="Update" name="btnState" />
                            </fieldset>
                         </form>
                     </div>
                </div> <!-- module -->
                <div style="clear:both;"></div>
			</div> <!-- End .grid_6 -->
           
            
           	
           
           
                
            <div class="grid_6">
                <div class="module">
                     <h2><span>Change Password</span></h2>
                        
                     <div class="module-body">
                        <form action="update.php" method="post">
                            <p>
                                <label>Type in new password</label>
                                <input class="input-medium password" type="password" name="txtNewPassword" required="required" 
                                 />
                            </p>
                            <p>
                                <label>Repeat password</label>
                                <input type="password" class="input-medium" name="txtConfirmPassword" required="required"  
                                 />
                            </p>
                           
                            <fieldset>
                                <input class="submit-green" type="submit" value="Submit" name="btnChange"  /> 
                                <input class="submit-gray" type="reset" value="Cancel" />
                            </fieldset>
                        </form>
                        
                        
                        
                     </div> <!-- End .module-body -->
                </div> <!-- End .module -->
                <div style="clear:both;"></div>
            </div> <!-- End .grid_6 -->
            <div style="clear:both;"></div>
            
			
            
            
            
            <!-- End .grid_6 -->

            
            <div style="clear:both;"></div>
        </div> <!-- End .container_12 -->
	</body>
</html>

