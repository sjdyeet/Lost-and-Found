<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="content-type" content="text/html; charset=utf-8" />
        <?php
			include('loginvarifier.php');
		?>
        <?php
			include('includes/message-count.php');
		?>
		<title>Lost</title>
       
        <?php include('includes/head-includes.php'); ?>
	</head>
	<body>
    	<?php include('includes/header.php'); ?>
        
		<div class="container_12">
            <div style="clear:both;"></div>
            
            <div class="grid_6">
                
                <div class="module">
                     <h2><span>Lost Query</span></h2>
                        
                     <div class="module-body">                                                 
                         <form action="addLost.php" method="post" enctype="multipart/form-data">
                       		<table>                           
                            	<tr>
                                	<td>Product Name</td>
                                    <td><input type="text" class="input-medium" name="txtProductName" required="required" /></td>
                                </tr>
                                <tr>
                                	<td>Category</td>
                                    <td>
                    <select class="input-medium" name="txtCategory">
                    	<?php
							include('../config.php');
							$query="select *from categorymaster";
							$result=mysqli_query($con, $query);
							while($row=mysqli_fetch_array($result,MYSQLI_ASSOC))
							{
								echo "<option value='".$row['CategoryName']."'>".$row['CategoryName']."</option>";	
							}
						?>
                        
                    </select></td>
                                </tr>
                                <tr>
                                	<td>Image</td>
                                    <td><input type="file" name="LostImage" required="required" /> </td>
                                </tr>
                                <tr>
                                	<td>Lost From</td>
                                    <td><input type="text" class="input-medium" name="txtLostFrom" required="required" /></td>
                                </tr>
                                <tr>
                                	<td>Person Name</td>
                                    <td><input type="text" class="input-medium" name="txtPersonName" required="required" /></td>
                                </tr>
								<tr>
                                	<td>Contact</td>
                                    <td><input type="text" class="input-medium" name="txtMobileNumber" required="required" /></td>
                                </tr>
                                <tr>
                                	<td>Email Address</td>
                                    <td><input type="text" class="input-medium" name="txtEmailAddress" required="required" /></td>
                                </tr>
                            </table>
                            
                            <fieldset>
                            
                                &nbsp;&nbsp;<input class="submit-green" type="submit" value="Add Item" name="btnAddItem" />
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