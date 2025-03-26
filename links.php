<?php include('config/meta.php'); ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="robots" content="nofollow, noindex" />
  <title><?php echo $title?></title>
  
 <meta name="description" content=" <?php $description ?>">
<meta name="keywords" content="<?php $keyword ?>">
<meta name="author" content="<?php $author?>">
<link rel="icon" type="image/png" href="assets\images\tittlelogo.png.png">
<link rel="shortcut icon" type="image/x-icon" href="assets\images\tittlelogo.png.png">
<link rel="canonical" href="<?php $canonical_tag  ?>" />
 <link rel="alternate" href="" hreflang="en-us" />
<!-- Web Fonts -->
<link rel="stylesheet" href="assets/fonts/roboto/stylesheet.css">
<link rel="stylesheet" href="assets/fonts/opensans/stylesheet.css">
<link rel="stylesheet" href="assets/fonts/sourcesanspro/stylesheet.css">
<!-- Web Fonts -->
<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/animate.css">
<!--carousel styles-->
<link rel="stylesheet" href="assets/css/owl.carousel.min.css">
<link defer rel="stylesheet" href="assets/css/owl.theme.default.min.css">
<!-- Home styles B2C-->
<link rel="stylesheet" href="assets/css/style.min.css">
<link rel="stylesheet" href="assets/css/responsive.css">
<!-- Home styles B2C-->
<!--partner css-->
<link rel="stylesheet" href="assets/css/partners-styles.css">
<!-- Icon Fonts -->
<link defer rel="stylesheet" href="assets/css/font-awesome.min.css">
<link rel="stylesheet" href="assets/css/ionicons.min.css">
<!-- Icon Fonts -->
<script src="assets/js/jquery-2.2.3.min.js"></script>
<script async src="assets/js/bootstrap.js"></script>

<script>
$(document).ready(function() {
		"use strict";
		$('.menu > ul > li:has( > ul)').addClass('menu-dropdown-icon');
		$('.menu > ul > li > ul:not(:has(ul))').addClass('normal-sub');
		$(".menu > ul").before("<a href=\"#\" class=\"menu-mobile\">&nbsp;</a>");
		$(".menu > ul > li").hover(function(e) {
			if ($(window).width() > 943) {
				$(this).children("ul").stop(true, false).fadeToggle(150);
				e.preventDefault();
			}
		});
		$(".menu > ul > li").click(function() {
			if ($(window).width() <= 943) {
				$(this).children("ul").fadeToggle(150);
			}
		});
		$(".menu-mobile").click(function(e) {
			$(".menu > ul").toggleClass('show-on-mobile');
			e.preventDefault();
		});s
	});
	$(window).resize(function() {
		$(".menu > ul > li").children("ul").hide();
		$(".menu > ul").removeClass('show-on-mobile');
	});

</script>
</head>