
<!DOCTYPE HTML>
<html>
<head>
<?php
			include('loginvarifier.php');
?>
<title>Lost And Found ::  Home (<?php echo $login_session; ?>)</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
 <link rel="shortcut icon" href="images/hlogo.png"> 
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<link href='http://fonts.googleapis.com/css?family=Lato:100,300,400,700,900' rel='stylesheet' type='text/css'>
<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
<link rel="stylesheet" type="text/css" href="css/imgeffect.css" />
<script src="js/jquery.min.js"></script>
<!-- start gallery Script -->
	<script type="text/javascript" src="js/jquery.easing.min.js"></script>	
	<script type="text/javascript" src="js/jquery.mixitup.min.js"></script>
				<script type="text/javascript">
				$(function () {
					
					var filterList = {
					
						init: function () {
						
							// MixItUp plugin
							// http://mixitup.io
							$('#portfoliolist').mixitup({
								targetSelector: '.portfolio',
								filterSelector: '.filter',
								effects: ['fade'],
								easing: 'snap',
								// call the hover effect
								onMixEnd: filterList.hoverEffect()
							});				
						
						},
						
						hoverEffect: function () {
						
							// Simple parallax effect
							$('#portfoliolist .portfolio').hover(
								function () {
									$(this).find('.label').stop().animate({bottom: 0}, 200, 'easeOutQuad');
									$(this).find('img').stop().animate({top: 0}, 500, 'easeOutQuad');				
								},
								function () {
									$(this).find('.label').stop().animate({bottom: 0}, 200, 'easeInQuad');
									$(this).find('img').stop().animate({top: 0}, 300, 'easeOutQuad');								
								}		
							);				
						
						}
			
					};
					
					// Run the show!
					filterList.init();
					
					
				});	
				</script>
				<!-- Add fancyBox main JS and CSS files -->
				<script src="js/jquery.magnific-popup.js" type="text/javascript"></script>
				<link href="css/magnific-popup.css" rel="stylesheet" type="text/css">
						<script>
							$(document).ready(function() {
								$('.popup-with-zoom-anim').magnificPopup({
									type: 'inline',
									fixedContentPos: false,
									fixedBgPos: true,
									overflowY: 'auto',
									closeBtnInside: true,
									preloader: false,
									midClick: true,
									removalDelay: 300,
									mainClass: 'my-mfp-zoom-in'
							});
						});
						</script>
				<script type="text/javascript" src="js/move-top.js"></script>
				<script type="text/javascript" src="js/easing.js"></script>
				<!----end gallery----------->
				
		   	<script type="text/javascript">
				jQuery(document).ready(function($) {
					$(".scroll").click(function(event){		
						event.preventDefault();
						$('html,body').animate({scrollTop:$(this.hash).offset().top},1200);
					});
				});
			</script>
</head>

<body>
		
				<div class="header_bg">
					<div class="wrap">
						<div class="header">
							
							<div class="logo">
								<a href="home.php"><img src="images/logo.png" alt="" /></a>
							</div>	
							
							<div class="nav">
								<ul>
			   <li><span style="color: #fff; font-weight: bold; padding: 10px 20px; display: inline-block; background: #1abc9c; border-radius: 4px; margin-right: 10px;"><?php echo "Welcome, ".$user_firstname." ".$user_lastname; ?></span></li>
			   <li><a href="#portfolio" class="scroll">Contents</a></li>
			   <li><a href="#contact" class="scroll">Contact</a></li>
					   <li class="active"><a href="logout.php">Logout</a></li>
					 <div class="clear"> </div>
					 </ul>
							<div class="clear"> </div>
						</div>
					</div>
				</div>
		
	<div class="wrap" id="portfolio">
				<div class="main">
					
					
			<div class="gallery">
					<div class="clear"> </div>
					<div class="container">
						<h2>Web Contents</h2>
						
			<div id="portfoliolist">
			
			<div class="portfolio card" data-cat="logo">
				<div class="portfolio-wrapper">				
					<a href="found.php">
						<ul class="ch-grid">
							<li>
								<div class="ch-item ch-simple color-1">
									<h3>Found Something?</h3>
						</ul>
					</a>
				</div>
			</div>		
				
			<div class="portfolio app" data-cat="app">
			</div>	
            
				
			
			<div class="portfolio app" data-cat="card">
				<div class="portfolio-wrapper">			
					<a href="lost.php">
						<ul class="ch-grid">
							<li>
								<div class="ch-item ch-simple color-2">
									<h3>Lost Something?</h3>
						</ul>
					</a>
				</div>
			</div>	
				
			<div class="hide">	
			<div class="portfolio app" data-cat="app">
				<div class="portfolio-wrapper">
					<a href="#contact" class="scroll">
						<ul class="ch-grid">
							<li>
								<div class="ch-item ch-simple color-3">
									<h3>Contact Us</h3>
								</div>
							</li>
						</ul>
					</a>
				</div>
			</div>	
			</div>	
			<div class="hide">
			<div class="portfolio card" data-cat="card">
				<div class="portfolio-wrapper">			
					<a href="index.php">
						<ul class="ch-grid">
							<li>
								<div class="ch-item ch-simple color-4">
									<h3>Recent Lost And Found</h3>
								</div>
							</li>
						</ul>
					</a>
				</div>
			</div>	
			</div>
			<div>
			<div class="portfolio card" data-cat="card">
				
			</div>	
			</div>
			<div>
			<div class="portfolio logo" data-cat="logo" id="hide">
				
			</div>																																							
		</div>
        <div class="hide">	
			<div class="portfolio web" data-cat="app">
				<div class="portfolio-wrapper">						
					<a href="editprofile.php">
						<ul class="ch-grid">
							<li>
								<div class="ch-item ch-simple color-5">
									<h3>Account Settings</h3>
								</div>
							</li>
						</ul>
					</a>
				</div>
			</div>	
			</div>
		</div>
        
	</div><!-- container -->
	<script type="text/javascript" src="js/fliplightbox.min.js"></script>
	<script type="text/javascript">$('body').flipLightBox()</script>
	<div class="clear"> </div>
	</div>
	</div>
	</div>
</div>
<!---End-gallery----->
<!-----start-about-------->


<!---------end-about------------->
<div class="contact" id="contact">
	<div class="wrap">
		<h2>Contact Us</h2>
		
		<div class="section group">
			  <div style="max-width: 600px; margin: 0 auto;">
				  <div class="contact-form">
                  <?php
				  	include('config.php');
					$query="Select *from usermaster where EmailID='{$login_session}'";
					$result=mysqli_query($con, $query) or die(mysqli_error($con));
					while($row=mysqli_fetch_array($result))
					{
					
				  ?>
				  	  <form method="post" action="contactus.php">
					    	<div style="display: flex; gap: 10px; margin-bottom: 10px;">
					    		<input type="text" readonly value="<?php echo $row['FirstName']; ?>" class="textbox" placeholder="Your Name" name="txtName" required title="Your Name" style="flex: 1;">
						    	<input type="text" readonly value="<?php echo $row['EmailID']; ?>" class="textbox" placeholder="Your Email Address" required name="txtEmail" title="Your Email Address" style="flex: 1;">
						    </div>
                                						    	<div class="clear"> </div>
						   
						    <div>
                            <input type="text" class="textbox" placeholder="Subject" required name="txtSubject" title="Subject">

                            <br>
						    	<textarea placeholder="You Message" required name="txtMessage" title="You Message"></textarea>
						    </div>
						  <span><input type="submit" class="" value="Submit"></span>
						  <div class="clear"></div>
					    </form>
                        <?php
						}
						?>
				  </div>
  				</div>
				 <div class="clear"></div>
			  </div>
     	</div>

<div class="footer" style="background: #333; color: #fff; text-align: center; padding: 20px 0; margin-top: 50px;">
    <p style="margin: 0; font-size: 14px;">Lost & Found System &copy; 2026</p>
</div>

		<script type="text/javascript">
							$(document).ready(function() {
								
								var defaults = {
						  			containerID: 'toTop', // fading element id
									containerHoverID: 'toTopHover', // fading element hover id
									scrollSpeed: 1200,
									easingType: 'linear' 
						 		};
								
								
								$().UItoTop({ easingType: 'easeOutQuart' });
								
							});
						</script>
		 <a href="#" id="toTop" style="display: block;"><span id="toTopHover" style="opacity: 1;"> </span></a>
		 <script src="js/jquery.scrollTo.js"></script>
		</div>
	</div>
</body>
</html>