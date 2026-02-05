<?php  

if (isset($_COOKIE['login'])) {
	include 'view/page.php';
}else{
	include 'view/auth/login.php';
}


