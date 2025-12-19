<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Villager News by lidwinae</title>
<meta name="keywords" content="" />
<meta name="description" content="" />
<link href="http://fonts.googleapis.com/css?family=Didact+Gothic" rel="stylesheet" />
<link href="default.css" rel="stylesheet" type="text/css" media="all" />
<link href="fonts.css" rel="stylesheet" type="text/css" media="all" />
<style>
    /* Custom styles for black navbar */
    #header-wrapper {
        background-color: #000 !important;
    }
    
    #menu ul li.active a {
        background-color: #333;
        color: #fff;
    }
</style>
</head>
<body>
<div id="header-wrapper">
	<div id="header" class="container">
		<div id="logo">
			<h1><a href="index.php">Villager News by lidwinae</a></h1>
		</div>
		<div id="menu">
			<ul>
				<?php
				$current_page = basename($_SERVER['PHP_SELF']);
				$home_active = ($current_page == 'index.php') ? 'class="active"' : '';
				$article_active = ($current_page == 'article.php') ? 'class="active"' : '';
				?>
				<li <?php echo $article_active; ?>><a href="article.php" accesskey="2" title="">Article</a></li>
			</ul>
		</div>
	</div>
	<div id="banner" class="container">
		<div class="title">
			<h2>Trusted Quality News by Villagers</h2>
			<span class="byline">Minecraft</span>
		</div>
	</div>
</div>
<div id="wrapper">
	<div id="three-column" class="container">
		<div class="title">
			<h2>Halaman Login di bawah ini</h2>
			<span class="byline">Di bawah ini Halaman Login</span>
		</div>
		<div class="boxA">
			<p></p>
			<a></a>
		</div>
		<div class="boxB">
			<p>Akses halaman dengan button di bawah ini</p>
			<a href="flag.php" class="button button-alt">Login Page</a>
		</div>
		<div class="boxC">
			<p></p>
			<a></a>
		</div>
	</div>
</div>
<div id="copyright" class="container">
	<p>&copy; by lidwinae</p>
</div>
</body>
</html>