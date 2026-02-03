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
                        <li <?php if(basename($_SERVER['PHP_SELF']) == 'admin.php') echo 'id="current"'; ?> title="View Your Dashboad"><a href="admin.php">Dashboard</a></li>  
                        <li <?php if(basename($_SERVER['PHP_SELF']) == 'lost.php') echo 'id="current"'; ?>><a href="lost.php" title="Lost Something?">Lost</a></li>
                        <li <?php if(basename($_SERVER['PHP_SELF']) == 'found.php') echo 'id="current"'; ?>><a href="found.php" title="Found Something?">Found</a></li> 
                        <li <?php if(basename($_SERVER['PHP_SELF']) == 'messages.php') echo 'id="current"'; ?>><a href="messages.php" title="You Might Have Some Messages">Messages(<?php echo $count; ?>)</a></li>
                        <li <?php if(basename($_SERVER['PHP_SELF']) == 'myprofile.php') echo 'id="current"'; ?>><a href="myprofile.php" title="View Or Change Your Profile Settings">My Profile</a></li>
                        <li <?php if(basename($_SERVER['PHP_SELF']) == 'Setting.php') echo 'id="current"'; ?>><a href="Setting.php" title="Add or Remove Some Settings">Settings</a></li>
                    </ul>
                </div><!-- End. #Logo -->
            </div><!-- End. .grid_12-->
            <div style="clear: both;"></div>
        </div><!-- End. .container_12 -->
    </div> <!-- End #header-main -->
    <div style="clear: both;"></div>
</div> <!-- End #header -->
