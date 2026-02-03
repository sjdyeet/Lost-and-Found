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
		<title>Admin Panel--<?php echo $login_session; ?></title>
       
        <?php include('includes/head-includes.php'); ?>
        
       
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
				}); 
		}); 
		</script>
        
        <script type="text/javascript">
        function handleAction(value, selectElement) {
            if (!value) return;
            
            var parts = value.split('|');
            var action = parts[0];
            var url = parts[1];
            
            if (action === 'delete') {
                if (confirm('Are you sure you want to delete this item?\n\nThis action cannot be undone.')) {
                    window.location.href = url;
                } else {
                    selectElement.selectedIndex = 0;
                }
            } else if (action === 'edit') {
                window.location.href = url;
            }
        }
        </script>
       
	</head>
	<body>
    	<?php include('includes/header.php'); ?>
        
		<div class="container_12">
            <div style="clear:both;"></div>
            
            
            
            <div class="grid_12">
 
                
                <!-- Example table -->
                <div class="module">
                	<h2><span>New Founds Queries</span></h2>
                    
                    <div class="module-table-body">
                    	<form action="">
                        <table id="myTable" class="tablesorter">
                        	<thead>
                                <tr>                               
                                    <th style="width:5%">ID</th>
                                    <th style="width:15%">Product Name</th>
                                    <th style="width:10%">Category</th>
                                    <th style="width:21%">Found From</th>
                                    <th style="width:18%">Person Name</th>
                                    <th style="width:13%">Contact</th>
                                      
                                    <th style="width:15%">Operations</th>
                                </tr>
                            </thead>
                            <tbody>
                               
                                <tr>
                                <?php
									include('../config.php');
									$query="select *from foundmaster";
									$result=mysqli_query($con, $query) or die(mysqli_error($con));
									while($row=mysqli_fetch_array($result,MYSQLI_ASSOC))
									{												
								?>
                                	<td class="align-center"><?php echo $row['FoundID']; ?></td>
                                    <td><a href=""><?php echo $row['ProductName']; ?></a></td>
                                    <td><?php echo $row['Category']; ?></a></td>
                                    <td><?php echo $row['FoundFrom']; ?></td>
                                    <td><?php echo $row['PersonName']; ?></td>
                                    <td><?php echo $row['ContactNumber']; ?></td>
                                    
                                    <td>
                                        <select class="input-medium" onchange="handleAction(this.value, this);">
                                            <option value="" selected disabled>Actions ▼</option>
                                            <option value="edit|editfound.php?id=<?php echo $row['FoundID']; ?>">Edit</option>
                                            <option value="delete|deletemessages.php?deletefound=<?php echo $row['FoundID']; ?>">Delete</option>
                                        </select>
                                    </td>
                                
                             </tr>
                             <?php
									}
								?>
                            </tbody>
                        </table>
                        </form>
                     </div> <!-- End .module-table-body -->
                </div> <!-- End .module -->
                
			</div> <!-- End .grid_12 -->
           
           
           <div class="grid_12">
 
                
                <!-- Example table -->
                <div class="module">
                	<h2><span>New Lost Queries</span></h2>
                    
                    <div class="module-table-body">
                    	<form action="">
                        <table id="myTable" class="tablesorter">
                        	<thead>
                                <tr>
                                    <th style="width:5%">ID</th>
                                    <th style="width:15%">Product Name</th>
                                    <th style="width:10%">Category</th>
                                    <th style="width:21%">Lost From</th>
                                    <th style="width:18%">Person Name</th>
                                    <th style="width:13%">Contact</th>
                                    <th style="width:15%">Operations</th>
                                </tr>
                            </thead>
                            <tbody>
                               
                                <tr>
                                 <?php
									include('../config.php');
									$query="select *from lostmaster";
									$result=mysqli_query($con, $query);
									while($row=mysqli_fetch_array($result,MYSQLI_ASSOC))
									{
											
										
								?>
                                	<td class="align-center"><?php echo $row['LostID']; ?></td>
                                    <td><a href=""><?php echo $row['ProductName']; ?></a></td>
                                    <td><?php echo $row['Category']; ?></a></td>
                                    <td><?php echo $row['LostFrom']; ?></td>
                                    <td><?php echo $row['PersonName']; ?></td>
                                    <td><?php echo $row['ContactNumber']; ?></td>
                                    
                                    <td>
                                        <select class="input-medium" onchange="handleAction(this.value, this);">
                                            <option value="" selected disabled>Actions ▼</option>
                                            <option value="edit|editlost.php?id=<?php echo $row['LostID']; ?>">Edit</option>
                                            <option value="delete|deletemessages.php?deletelost=<?php echo $row['LostID']; ?>">Delete</option>
                                        </select>
                                    </td>
                                
                             </tr>
                                    <?php
									}
								?>
                            </tbody>
                        </table>
                        </form>
                     </div> <!-- End .module-table-body -->
                </div> <!-- End .module -->
                
			</div> <!-- End .grid_12 -->
           
  
            <div style="clear:both;"></div>
        </div> <!-- End .container_12 -->
  
            <div style="clear:both;"></div>
        </div> <!-- End .container_12 -->
		
	</body>
</html>