<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="content-type" content="text/html; charset=utf-8" />
        <?php
			include('loginvarifier.php');
		?>
		<title>Edit Found Item--<?php echo $login_session; ?></title>
       
        <!-- CSS Reset -->
		<link rel="stylesheet" type="text/css" href="css/reset.css" media="screen" />
       
        <!-- Fluid 960 Grid System - CSS framework -->
		<link rel="stylesheet" type="text/css" href="css/grid.css" media="screen" />
		
        <!-- Main stylesheet -->
        <link rel="stylesheet" type="text/css" href="css/styles.css" media="screen" />
        
        <!-- Themes -->
        <link rel="stylesheet" type="text/css" href="css/theme-blue.css" media="screen" />
       
		<!-- JQuery engine script-->
		<script type="text/javascript" src="jquery/jquery-1.3.2.min.js"></script>
        
	</head>
	<body>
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
                                <li><a href="admin.php">Dashboard</a></li> 
                                <li><a href="lost.php" title="Lost Something?">Lost</a></li>
                                <li id="current"><a href="found.php" title="Found Something?">Found</a></li> 
                                <li><a href="messages.php" title="You Might Have Some Messages">Messages</a></li>
                                <li><a href="myprofile.php" title="View Or Change Your Profile Settings">My Profile</a></li>
                                <li><a href="Setting.php" title="Add or Remove Some Settings">Settings</a></li>
                            </ul>
                        </div><!-- End. #Logo -->
                    </div><!-- End. .grid_12-->
                    <div style="clear: both;"></div>
                </div><!-- End. .container_12 -->
            </div> <!-- End #header-main -->
        </div> <!-- End #header -->
        
        <div id="wrapper">        	
            <div class="container_12">
            
            <div class="grid_12">
                
                <div class="module">
                     <h2><span>Edit Found Item</span></h2>
                        
                     <div class="module-body">
<?php
include('../config.php');

if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($con, $_GET['id']);
    $query = "SELECT * FROM foundmaster WHERE FoundID='$id'";
    $result = mysqli_query($con, $query);
    
    if(mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
?>
                                                 
                         <form action="updatefound.php" method="post" enctype="multipart/form-data">
                       		<table>
                            	<input type="hidden" name="FoundID" value="<?php echo $row['FoundID']; ?>" />
                                
                                <tr>
                                	<td><label>Product Name</label></td>
                                    <td><input type="text" name="ProductName" value="<?php echo htmlspecialchars($row['ProductName']); ?>" class="input-long" required /></td>
                                </tr>
                                
                                <tr>
                                	<td><label>Category</label></td>
                                    <td>
                                        <select name="Category" class="input-long" required>
                                            <?php
                                            $cat_query = "SELECT * FROM categorymaster";
                                            $cat_result = mysqli_query($con, $cat_query);
                                            while($cat_row = mysqli_fetch_array($cat_result, MYSQLI_ASSOC)) {
                                                $selected = ($cat_row['CategoryName'] == $row['Category']) ? 'selected' : '';
                                                echo '<option value="'.$cat_row['CategoryName'].'" '.$selected.'>'.$cat_row['CategoryName'].'</option>';
                                            }
                                            ?>
                                        </select>
                                    </td>
                                </tr>
                                
                                <tr>
                                	<td><label>Found From</label></td>
                                    <td><input type="text" name="FoundFrom" value="<?php echo htmlspecialchars($row['FoundFrom']); ?>" class="input-long" required /></td>
                                </tr>
                                
                                <tr>
                                	<td><label>Person Name</label></td>
                                    <td><input type="text" name="PersonName" value="<?php echo htmlspecialchars($row['PersonName']); ?>" class="input-long" required /></td>
                                </tr>
                                
                                <tr>
                                	<td><label>Contact Number</label></td>
                                    <td><input type="text" name="ContactNumber" value="<?php echo htmlspecialchars($row['ContactNumber']); ?>" class="input-long" required /></td>
                                </tr>
                                
                                <tr>
                                	<td><label>Current Image</label></td>
                                    <td>
                                        <?php if(!empty($row['Image'])) { ?>
                                            <img src="../uploads/<?php echo $row['Image']; ?>" width="100" height="100" alt="Product Image" />
                                        <?php } else { ?>
                                            No image uploaded
                                        <?php } ?>
                                    </td>
                                </tr>
                                
                                <tr>
                                	<td><label>Change Image (Optional)</label></td>
                                    <td><input type="file" name="Image" class="input-long" /></td>
                                </tr>
                            </table>
                            
                            <div class="module-button">
                            	<input type="submit" value="Update" class="input-submit" />
                                <a href="admin.php"><input type="button" value="Cancel" class="input-submit" /></a>
                            </div>
                        </form>
<?php
    } else {
        echo '<p>Found item not found!</p>';
    }
} else {
    echo '<p>No item ID specified!</p>';
}
?>
                     </div>
                </div>
                
            </div> <!-- End .grid_12 -->
                        
                <div style="clear:both;"></div>
            
            </div> <!-- End .container_12 -->
        </div> <!-- End #wrapper -->
        
    </body>
</html>
