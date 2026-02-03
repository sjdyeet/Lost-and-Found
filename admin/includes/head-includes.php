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

<!-- JQuery tablesorter plugin script-->
<script type="text/javascript" src="jquery/jquery.tablesorter.min.js" tppabs="http://www.xooom.pl/work/magicadmin/js/jquery.tablesorter.min.js"></script>

<!-- JQuery password strength plugin script -->
<script type="text/javascript" src="jquery/jquery.pstrength-min.1.2.js" tppabs="http://www.xooom.pl/work/magicadmin/js/jquery.pstrength-min.1.2.js"></script>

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

<!-- Initiate password strength script -->
<script type="text/javascript">
	$(function() {
	$('.password').pstrength();
	});
</script>
