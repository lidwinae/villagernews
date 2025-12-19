<?php
// article.php - HANYA FORM
error_reporting(0);
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title></title>
<meta name="keywords" content="" />
<meta name="description" content="" />
<link href="http://fonts.googleapis.com/css?family=Didact+Gothic" rel="stylesheet" />
<link href="default.css" rel="stylesheet" type="text/css" media="all" />
<link href="fonts.css" rel="stylesheet" type="text/css" media="all" />

</head>
<body>
<div id="header-wrapper-article">
	<div id="header" class="container">
		<div id="logo">
			<h1><a href="#">Nope!</a></h1>
		</div>
		<div id="menu">
			<ul>
				<li><a href="index.php" accesskey="1" title="">Homepage</a></li>
				<li><a href="article.php" accesskey="2" title="">Article</a></li>
			</ul>
		</div>
	</div>
</div>
<div id="wrapper">
	<div id="three-column" class="container">
		<div class="title">
			<h3>Apaanih?</h3>
            <br><br>
			<img src="images/anotherscreenshot.png" alt="Random Screenshot" style="width:20%;">
		</div>
		<div class="boxA">
			<form method="post" action="Villagerss.php">
				<label for="username"><strong>Coba masukkan pesan di atas:</strong></label><br><br>
				<input type="text" name="username" id="username" required 
					   style="width: 80%; padding: 10px; border: 2px solid #ccc; border-radius: 5px;">
				<br><br>
				<input type="submit" value="Enter" 
					   style="background-color: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">
			</form>
		</div>
		<div class="boxB">
            <p></p>
		</div>
		<div class="boxC">
			<p></p>
			<a></a>
		</div>
	</div>
</div>
<div id="copyright" class="container">
	<p>&copy; by lidwinae.</p>
</div>
</body>
</html>