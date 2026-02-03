<!DOCTYPE HTML>
<head>
<?php
session_start();
include('config.php');
?>
<title>Recent Lost And Founds</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

<link href="css/style4.css" rel="stylesheet" type="text/css" media="all"/>
<link href="css/slider.css" rel="stylesheet" type="text/css" media="all"/>
<script type="text/javascript" src="js/jquery-1.7.2.min.js"></script> 
<script type="text/javascript" src="js/move-top.js"></script>
<script type="text/javascript" src="js/easing.js"></script>
<script type="text/javascript" src="js/startstop-slider.js"></script>
<script type="text/javascript" src="js/search-autocomplete.js"></script>
</head>

<body>
<div class="wrap">
<div class="header">
<div class="headertop_desc">
<div class="call"></div>
<div class="account_desc">
<ul><li></li></ul>
</div>
<div class="clear"></div>
</div>

<div class="header_top">
<div class="logo">
<a href="home.php"><img src="images/logo.png" alt="" /></a>
</div>

<div class="auth-buttons" style="float: right; margin-top: 20px;">
<?php
if(isset($_SESSION['login_user'])) {
    $email = $_SESSION['login_user'];
    $query = "SELECT FirstName, LastName FROM usermaster WHERE EmailID='$email'";
    $result = mysqli_query($con, $query);
    if($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo '<span style="display: inline-block; padding: 10px 20px; margin-left: 10px; background: #333; color: #fff; border-radius: 4px; font-weight: bold;">Welcome, ' . htmlspecialchars($row['FirstName'] . ' ' . $row['LastName']) . '</span>';
        echo '<a href="logout.php" style="display: inline-block; padding: 10px 20px; margin-left: 10px; background: #b81d22; color: #fff; text-decoration: none; border-radius: 4px; font-weight: bold; transition: all 0.3s ease;">Logout</a>';
    }
} else {
    echo '<a href="userlogin.php" style="display: inline-block; padding: 10px 20px; margin-left: 10px; background: #52cfeb; color: #fff; text-decoration: none; border-radius: 4px; font-weight: bold; transition: all 0.3s ease;">Sign In</a>';
    echo '<a href="usersignup.php" style="display: inline-block; padding: 10px 20px; margin-left: 10px; background: #b81d22; color: #fff; text-decoration: none; border-radius: 4px; font-weight: bold; transition: all 0.3s ease;">Sign Up</a>';
}
?>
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
        $('.wrapper-dropdown-2').removeClass('active');
    });
});
</script>

<div class="clear"></div>
</div>

<div class="header_bottom">
<div class="menu">
<ul>
<li class="active"><a href="home.php">Home</a></li>
<div class="clear"></div>
</ul>
</div>
<div class="search_box">
	<form method="GET" action="index.php" style="display: flex; width: 100%;">
		<input type="text" id="searchInput" name="search" placeholder="Search for items..." autocomplete="off" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
		<?php if(isset($_GET['cat'])): ?>
			<input type="hidden" name="cat" value="<?php echo htmlspecialchars($_GET['cat']); ?>">
		<?php endif; ?>
		<button type="submit" style="background: none; border: none; cursor: pointer; padding: 0 10px;">
			<img src="images/search.png" alt="Search" style="width: 20px; height: 20px;">
		</button>
		<div id="searchResults" class="search-results"></div>
	</form>
</div>
<div class="clear"></div>
</div>

<div class="header_slide">
<div class="header_bottom_left">				
<div class="categories">
<ul>
<h3>Categories</h3>

<?php
include('config.php');

// Get selected category from URL
$selected_category = isset($_GET['cat']) ? $_GET['cat'] : '';

// Add "All Categories" option
$all_active = empty($selected_category) ? ' class="active"' : '';
?>
<li<?php echo $all_active; ?>>
<a href="index.php">All Categories</a>
</li>
<?php

$query = "SELECT * FROM categorymaster";
$result = mysqli_query($con, $query) or die(mysqli_error($con));

while ($row = mysqli_fetch_assoc($result)) {
    // Check if this category is selected
    $active_class = ($selected_category == $row['CategoryID']) ? ' class="active"' : '';
?>
<li<?php echo $active_class; ?>>
<a href="index.php?cat=<?php echo htmlspecialchars($row['CategoryID'], ENT_QUOTES, 'UTF-8'); ?>">
<?php echo htmlspecialchars($row['CategoryName'], ENT_QUOTES, 'UTF-8'); ?>
</a>
</li>
<?php } ?>

</ul>
</div>					
</div>

<div class="header_bottom_right">					 
<div class="slider">					     
<div id="slider">
<div id="mover">

<div id="slide-1" class="slide">
<div class="slider-text">
<h2><br><span>Gallary</span></h2>
<div class="features_list">
<h4><a href="home.php">Return to Home</a></h4>
</div>
</div>
<div class="clear"></div>
</div>

</div>
</div>
<div class="clear"></div>
</div>
</div>
<div class="clear"></div>
</div>
</div>

<div class="main">
<div class="content">
<div class="content_top">
<div class="heading">
<h3>Lost and Founds
<?php 
if (!empty($search_query)) {
    echo ' - Search Results for: "' . htmlspecialchars($search_query) . '"';
    if ($total_results > 0) {
        echo ' (' . $total_results . ' item' . ($total_results > 1 ? 's' : '') . ' found)';
    }
}
?>
</h3>
</div>
<div class="clear"></div>
</div>

<div class="section group">

<?php
include('config.php');

// Get search query from URL
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build query based on category filter and search query
$selected_category_name = "";
if (!empty($selected_category)) {
    $cat_query = "SELECT CategoryName FROM categorymaster WHERE CategoryID = '" . mysqli_real_escape_string($con, $selected_category) . "'";
    $cat_res = mysqli_query($con, $cat_query);
    if($row_cat = mysqli_fetch_assoc($cat_res)) {
        $selected_category_name = $row_cat['CategoryName'];
    }
}

$found_conditions = array();
$lost_conditions = array();

if (!empty($selected_category_name)) {
    $found_conditions[] = "Category = '" . mysqli_real_escape_string($con, $selected_category_name) . "'";
    $lost_conditions[] = "Category = '" . mysqli_real_escape_string($con, $selected_category_name) . "'";
}

if (!empty($search_query)) {
    $escaped_search = mysqli_real_escape_string($con, $search_query);
    $found_conditions[] = "(ProductName LIKE '%$escaped_search%' OR Category LIKE '%$escaped_search%' OR FoundFrom LIKE '%$escaped_search%')";
    $lost_conditions[] = "(ProductName LIKE '%$escaped_search%' OR Category LIKE '%$escaped_search%' OR LostFrom LIKE '%$escaped_search%')";
}

$found_where = count($found_conditions) > 0 ? "WHERE " . implode(' AND ', $found_conditions) : "";
$lost_where = count($lost_conditions) > 0 ? "WHERE " . implode(' AND ', $lost_conditions) : "";

$query = "
    SELECT FoundID AS ID, ProductName, Category, Image, FoundFrom AS Location, ContactNumber, EmailAdd, PersonName, 'found' AS Type FROM foundmaster $found_where
    UNION ALL
    SELECT LostID AS ID, ProductName, Category, Image, LostFrom AS Location, ContactNumber, EmailAdd, PersonName, 'lost' AS Type FROM lostmaster $lost_where
    ORDER BY ID DESC
";

$result = mysqli_query($con, $query) or die(mysqli_error($con));
$total_results = mysqli_num_rows($result);

$imgdir = "uploads/";

// Check if no results found
if ($total_results == 0 && !empty($search_query)) {
?>
    <div class="no-results" style="text-align: center; padding: 50px; width: 100%; grid-column: 1 / -1;">
        <img src="images/no-results.png" alt="No Results" style="width: 150px; height: 150px; margin-bottom: 20px;" onerror="this.style.display='none'">
        <h2 style="color: #b81d22; font-size: 24px; margin-bottom: 10px;">No Items Found</h2>
        <p style="color: #666; font-size: 16px; margin-bottom: 20px;">
            The item with product name "<strong><?php echo htmlspecialchars($search_query); ?></strong>" is not listed.
        </p>
        <a href="index.php" style="display: inline-block; padding: 12px 30px; background: #b81d22; color: #fff; text-decoration: none; border-radius: 4px; font-weight: bold;">
            View All Items
        </a>
    </div>
<?php
} elseif ($total_results == 0) {
?>
    <div class="no-results" style="text-align: center; padding: 50px; width: 100%; grid-column: 1 / -1;">
        <h2 style="color: #666; font-size: 20px;">No items available in this category</h2>
        <a href="index.php" style="display: inline-block; padding: 12px 30px; background: #b81d22; color: #fff; text-decoration: none; border-radius: 4px; font-weight: bold; margin-top: 20px;">
            View All Items
        </a>
    </div>
<?php
}

while ($row = mysqli_fetch_assoc($result)) {
    $imagename = $imgdir . $row['Image'];
    $itemType = $row['Type'];
    $typeLabel = ($itemType == 'found') ? 'Found' : 'Lost';
    $labelColor = ($itemType == 'found') ? '#28a745' : '#dc3545';
?>

<div class="grid_1_of_4 images_1_of_4">
<a href="preview.php?id=<?php echo htmlspecialchars($row['ID'], ENT_QUOTES, 'UTF-8'); ?>&type=<?php echo $itemType; ?>">
<img src="<?php echo htmlspecialchars($imagename, ENT_QUOTES, 'UTF-8'); ?>" alt="" width="200" height="200" />
</a>

<div style="margin-top: 5px;">
    <span style="background: <?php echo $labelColor; ?>; color: white; padding: 2px 8px; border-radius: 3px; font-size: 11px; text-transform: uppercase; font-weight: bold;">
        <?php echo $typeLabel; ?>
    </span>
</div>

<h2><?php echo htmlspecialchars($row['ProductName'], ENT_QUOTES, 'UTF-8'); ?></h2>

<div class="price-details">
<div class="price-number">
<p><span class="rupees"><?php echo htmlspecialchars($row['Category'], ENT_QUOTES, 'UTF-8'); ?></span></p>
</div>
<div class="add-cart">
<h4><a href="preview.php?id=<?php echo htmlspecialchars($row['ID'], ENT_QUOTES, 'UTF-8'); ?>&type=<?php echo $itemType; ?>">View Details</a></h4>
</div>
<div class="clear"></div>
</div>
</div>

<?php } ?>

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
    $().UItoTop({ easingType: 'easeOutQuart' });
});
</script>

<a href="#" id="toTop"><span id="toTopHover"></span></a>
</body>
</html>