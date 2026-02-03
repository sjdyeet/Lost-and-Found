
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
		<title>Messages(<?php echo $count; ?>)</title>
       
         <!-- CSS Reset -->
		<link rel="stylesheet" type="text/css" href="css/reset.css" tppabs="http://www.xooom.pl/work/magicadmin/css/reset.css" media="screen" />
       
        <!-- Fluid 960 Grid System - CSS framework -->
		<link rel="stylesheet" type="text/css" href="css/grid.css" tppabs="http://www.xooom.pl/work/magicadmin/css/grid.css" media="screen" />
		
       
        
        <!-- Main stylesheet -->
        <link rel="stylesheet" type="text/css" href="css/styles.css" tppabs="http://www.xooom.pl/work/magicadmin/css/styles.css" media="screen" />
        
        <!-- Themes. Below are several color themes. Uncomment the line of your choice to switch to different color. All styles commented out means blue theme. -->
        <link rel="stylesheet" type="text/css" href="css/theme-blue.css" tppabs="http://www.xooom.pl/work/magicadmin/css/theme-blue.css" media="screen" />
      
        <style>
            .status-select {
                padding: 5px 10px;
                border-radius: 4px;
                border: 1px solid #ccc;
                font-weight: bold;
                cursor: pointer;
                font-size: 14px;
            }
            .status-pending {
                background-color: #b81d22;
                color: white !important;
            }
            .status-view {
                background-color: #28a745;
                color: white !important;
            }
            .status-select option {
                padding: 5px;
                font-weight: bold;
                font-size: 14px;
            }
            .status-select option[value="0"] {
                background-color: #b81d22;
                color: white;
            }
            .status-select option[value="1"] {
                background-color: #28a745;
                color: white;
            }
        </style>
        
		<!-- JQuery engine script-->
		<script type="text/javascript" src="jquery/jquery-1.3.2.min.js" tppabs="http://www.xooom.pl/work/magicadmin/js/jquery-1.3.2.min.js"></script>
        
        <script type="text/javascript">
            function updateStatus(queryID, newStatus) {
                var selectElement = document.getElementById('status_' + queryID);
                
                // Update the class based on selected value
                selectElement.className = 'status-select ' + (newStatus == '0' ? 'status-pending' : 'status-view');
                
                // Send AJAX request to update database
                var xhr = new XMLHttpRequest();
                xhr.open('GET', 'update_status.php?queryID=' + queryID + '&status=' + newStatus, true);
                xhr.send();
            }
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
                                <li id="current"><a href="messages.php" title="You Might Have Some Messages">Messages
                                (<?php echo $count; ?>)</a></li>
                                <li ><a href="myprofile.php" title="View Or Change Your Profile Settings">My Profile</a></li>
                                <li ><a href="Setting.php" title="Add or Remove Some Settings">Settings</a></li>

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
            <div class="grid_12">
 
  				<div class="bottom-spacing">
                
                    <!-- Button -->

                    <form action="" method="get">
                    <!-- Table records filtering -->
                    Search Email: <input type="text" class="input-short" name="txtSearch" />
                    <input class="submit-green" type="submit" value="Search Mail" name="btnState" />
                    </form>
                    
                </div>
                
                <!-- Example table -->
                <div class="module">
                	<h2><span>New Messages</span></h2>
                    
                    <div class="module-table-body">
                    	<form action="">
                        <table id="myTable">
                        	<thead>
                                <tr>
                                    <th style="width:5%">ID</th>
                                    <th style="width:15%">From</th>
                                    <th style="width:10%">Subject</th>
                                    <th style="width:21%">Message Content</th>
                                    <th style="width:18%">Date</th>
                                   
                                      
                                    <th style="width:15%">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                               <?php
									include('../config.php');
									
									// Check if search is submitted
									$searchEmail = '';
									$noResults = false;
									
									if(isset($_GET['btnState']) && !empty($_GET['txtSearch'])) {
										$searchEmail = $_GET['txtSearch'];
										// Use prepared statement for security
									$stmt = mysqli_prepare($con, "SELECT QueryID, PersonName, EmailAddress, Query, Subject, Date, flag FROM querymaster WHERE EmailAddress = ?");
										mysqli_stmt_bind_param($stmt, "s", $searchEmail);
										mysqli_stmt_execute($stmt);
										$result = mysqli_stmt_get_result($stmt);
										
										// Check if any results found
										if(mysqli_num_rows($result) == 0) {
											$noResults = true;
										}
									} else {
										// Show all messages if no search
									$query = "SELECT QueryID, PersonName, EmailAddress, Query, Subject, Date, flag FROM querymaster";
										$result = mysqli_query($con, $query) or die(mysqli_error($con));
									}
									
									if($noResults) {
										echo '<tr><td colspan="6" style="text-align:center; padding:20px; color:#b81d22; font-weight:bold;">Wrong email or the email you have typed is not present in the database!</td></tr>';
									} else {
										while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
								 ?>
                                <tr>
                                    <td class="align-center"><?php echo htmlspecialchars($row['QueryID'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><a href=""><?php echo htmlspecialchars($row['PersonName'], ENT_QUOTES, 'UTF-8'); ?></a></td>
                                    <td><?php echo htmlspecialchars($row['Subject'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($row['Query'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($row['Date'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    
                                    
                                    <td>
                                        <select id="status_<?php echo htmlspecialchars($row['QueryID'], ENT_QUOTES, 'UTF-8'); ?>" 
                                                class="status-select <?php echo ($row['flag'] == 0) ? 'status-pending' : 'status-view'; ?>" 
                                                onchange="updateStatus(<?php echo htmlspecialchars($row['QueryID'], ENT_QUOTES, 'UTF-8'); ?>, this.value)">
                                            <option value="0" <?php echo ($row['flag'] == 0) ? 'selected' : ''; ?>>Pending</option>
                                            <option value="1" <?php echo ($row['flag'] == 1) ? 'selected' : ''; ?>>View</option>
                                        </select>
                                    </td>
                                </tr>
                                    <?php
										}
									}
									?>
                            </tbody>
                        </table>
                        </form>
                     </div> <!-- End .module-table-body -->
                </div> <!-- End .module -->
                
			</div> <!-- End .grid_12 -->

                

	</body>
</html>