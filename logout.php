<?php
	session_start();
	if(session_destroy())
	{
		$redirect = 'index.php';
		if (isset($_GET['redirect'])) {
			$requested = basename($_GET['redirect']);
			$allowed = array('index.php', 'home.php');
			if (in_array($requested, $allowed, true)) {
				$redirect = $requested;
			}
		}
		header("Location: {$redirect}");
	}
?>