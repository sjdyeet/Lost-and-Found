
<!DOCTYPE HTML>
<head>
<?php
			include('loginvarifier.php');
?>
<title>Recent Lost And Founds</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<link href="css/style4.css" rel="stylesheet" type="text/css" media="all"/>
<script type="text/javascript" src="js/jquery-1.7.2.min.js"></script> 
<script type="text/javascript" src="js/move-top.js"></script>
<script type="text/javascript" src="js/easing.js"></script>
<script src="js/easyResponsiveTabs.js" type="text/javascript"></script>
<link href="css/easy-responsive-tabs.css" rel="stylesheet" type="text/css" media="all"/>
<link rel="stylesheet" href="css/global.css">
<script src="js/slides.min.jquery.js"></script>
<script>
		$(function(){
			$('#products').slides({
				preload: true,
				preloadImage: 'img/loading.gif',
				effect: 'slide, fade',
				crossfade: true,
				slideSpeed: 350,
				fadeSpeed: 500,
				generateNextPrev: true,
				generatePagination: false
			});
		});
	</script>
</head>
<body>
  <div class="wrap">
	<div class="header">
		<div class="headertop_desc">
			<div class="call">
				 
			</div>
			<div class="account_desc">
				<ul>
					<li></li>
				</ul>
			</div>
			<div class="clear"></div>
		</div>
		<div class="header_top">
			<div class="logo">
				<a href="index.html"><img src="images/logo.png" alt="" /></a>
			</div>
			  <div class="cart">
			  	   <p><div id="dd" class="">
			  	   	<ul class="dropdown">
							<li></li>
					</ul></div></p>
			  </div>
			  <script type="text/javascript">
			function DropDown(el) {
				this.dd = el;
				this.initEvents();
			}
			DropDown.prototype = {
				initEvents : function() {
					var obj = this;

					obj.dd.on('click', function(event){
						$(this).toggleClass('active');
						event.stopPropagation();
					});	
				}
			}

			$(function() {

				var dd = new DropDown( $('#dd') );

				$(document).click(function() {
					// all dropdowns
					$('.wrapper-dropdown-2').removeClass('active');
				});

			});

		</script>
	 <div class="clear"></div>
  </div>
	<div class="header_bottom">
	     	<div class="menu">
	     		<ul>
			    	<li><a href="home.php">Home</a></li>
			    	<li><a href="index.php">Back To Items</a></li>
			    	<div class="clear"></div>
     			</ul>
	     	</div>
	     	<div class="search_box">
	     		
	     	</div>
	     	<div class="clear"></div>
	     </div>	     	
   </div>
 <div class="main">
    <div class="content">
    	
    	</div>
    	<div class="section group">
        <?php	
			include('config.php');
					if (isset($_GET["id"])) 
					{
						$id = (int)$_GET["id"];
						$type = isset($_GET['type']) ? $_GET['type'] : 'found';
						
						if ($type == 'lost') {
							$query = "SELECT LostID AS ID, ProductName, Category, Image, LostFrom AS Location, ContactNumber, EmailAdd, PersonName, 'lost' AS Type FROM lostmaster WHERE LostID='{$id}'";
							$locationLabel = "Lost From";
							$personLabel = "Lost By";
						} else {
							$query = "SELECT FoundID AS ID, ProductName, Category, Image, FoundFrom AS Location, ContactNumber, EmailAdd, PersonName, 'found' AS Type FROM foundmaster WHERE FoundID='{$id}'";
							$locationLabel = "Found From";
							$personLabel = "Found By";
						}
						
						$result=mysqli_query($con, $query) or die(mysqli_error($con));
						$imgdir = "uploads/";
				
				
						while($row=mysqli_fetch_array($result,MYSQLI_ASSOC))
						{
							$tempname = $row['Image'];
							$imagename=$imgdir."".$tempname;
				
						
					?>
				<div class="cont-desc span_1_of_2">
				  <div class="product-details">				
					<div class="grid images_3_of_2">
						<div id="container">
						   <div id="products_example">
							   <div id="products">
								<div class="slides_container">
									<a href="" target="_blank"><img src="<?php echo $imagename; ?>" alt=" " width="350" 
                                    height="350" /></a>
									
								</div>
								<ul class="pagination">
									
								</ul>
							</div>
						</div>
					</div>
				</div>
                
				<div class="desc span_3_of_2">
					<h2><?php echo htmlspecialchars($row['ProductName'], ENT_QUOTES, 'UTF-8'); ?> </h2>
					<p>Category:<?php echo htmlspecialchars($row['Category'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><?php echo $locationLabel; ?>:<?php echo htmlspecialchars($row['Location'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <p>Contact:<?php echo htmlspecialchars($row['ContactNumber'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <p>Email Address:<span><?php echo htmlspecialchars($row['EmailAdd'], ENT_QUOTES, 'UTF-8'); ?></span></p>						
					<div class="price">
						<p><?php echo $personLabel; ?>: <span><?php echo htmlspecialchars($row['PersonName'], ENT_QUOTES, 'UTF-8'); ?></span></p>
					</div>
                   
					<div class="available">
						<p></p>
					<ul>
						
					</ul>
					</div>
				<div class="share-desc">
					<div class="share">
						
						<ul>
					    						    
			    		</ul>
					</div>
					<div class="button"><span><a href="preview.php?id=<?php echo $id; ?>&type=<?php echo $type; ?>&ask=1" onclick="return confirm('Send a request for this item?');"><?php echo ($type == 'lost') ? 'I Found This' : 'Ask For Item'; ?></a></span></div>					
					<div class="clear"></div>
				</div>
				 <div class="wish-list">
				 	<ul>
				 		
				 	</ul>
				 </div>
			</div>
			<div class="clear"></div>
		  </div>
		<div class="product_desc">	
							</div>

				 <div class="product-tags">
						 
					
					</div>
					
			    </div>	

				<div class="review">
					
				  	 </div>				
				</div>
			</div>
		 </div>
          
                    <?php 
						}
					}
				?>
	 </div>
	    <script type="text/javascript">
    $(document).ready(function () {
        $('#horizontalTab').easyResponsiveTabs({
            type: 'default', //Types: default, vertical, accordion           
            width: 'auto', //auto or any width like 600px
            fit: true   // 100% fit in a container
        });
    });
   </script>		
   <div class="content_bottom">
    		<div class="heading">
    		
    		</div>
    		<div class="see">
    			
    		</div>
    		<div class="clear"></div>
    	</div>
   <div class="section group">
				
 		
				</div>
			</div>			
        </div>
        <div class="copy_right">
				<p>Lost & Found System © 2026</p>
		   </div>
    </div>
   <script type="text/javascript">
		$(document).ready(function() {			
			$().UItoTop({ easingType: 'easeOutQuart' });
			
		});
	</script>
    <a href="#" id="toTop"><span id="toTopHover"> </span></a>
</body>
</html>


<?php
	// Only send email if 'ask' parameter is set (when button is clicked)
	if (isset($_GET["id"]) && isset($_GET["ask"])) 
	{
		include('config.php');
		$id = (int)$_GET["id"];
		$type = isset($_GET['type']) ? $_GET['type'] : 'found';
		
		if ($type == 'lost') {
			$query="Select * from lostmaster where LostID='{$id}'";
			$actionWord = "found";
		} else {
			$query="Select * from foundmaster where FoundID='{$id}'";
			$actionWord = "asked for";
		}
		
		$result=mysqli_query($con, $query) or die(mysqli_error($con));
		
		if($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
			$to = $row['EmailAdd'];
			$from = $login_session;
			$subject = "Inquiry: ".$row['ProductName'];
			$message = $from." has ".$actionWord." the item you uploaded (".$row['ProductName']."). Please contact them by email.";
			
			// Suppress mail errors and show user message instead
			$mail_sent = @mail($to, $subject, $message);
			
			if($mail_sent) {
				echo "<script>alert('Your request has been sent successfully!');</script>";
			} else {
				// Email failed - show contact info instead
				echo "<script>alert('Email service is not configured. Please contact directly:\\n\\nEmail: ".$to."\\nPhone: ".$row['ContactNumber']."');</script>";
			}
			echo "<script>window.location.href='preview.php?id=".$id."';</script>";
		}
	}
?>
