<!DOCTYPE html>
<html lang="en">

	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="author" content="NULL">
		<meta property="og:title" content="Study For Me">
		<meta name="description" content="온라인 스톱워치. 여러 스톱워치를 개별로 분류하여 관리하는 사이트. 사람들과 공유하여 공부해보세요.">
		<meta name="naver-site-verification" content="a8204b8672b5a6ac7697c120c43f53b0db7614f7" />
		<meta name="google-site-verification" content="JJtgq0Yz5dXaEOWvdp69JpHTa86TIoR3V38eWCga6w0" />
		<title>Study For Me</title>
		<!--[if lt IE 9]> <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script> <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script> <![endif]-->
		<script src="https://kit.fontawesome.com/4843fbc14e.js" crossorigin="anonymous"></script>
		<script  src="https://code.jquery.com/jquery-latest.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.11/clipboard.min.js"></script>
		<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8710777674184597"
     crossorigin="anonymous"></script>
	</head>

	<style type="text/css">
		* {
			margin: 0;
			padding: 0;
			font-family: 'Malgun Gothic';
		}
		html {
			width: 100%;
			height: 100%;
			color: #1e1e23;
		}
		body{
			width: 100%;
			height: 100%;
			padding:0;
			font-size: 12pt;
			text-align: center;
		}
		ul, ol {
			list-style: none;
		}
		a {
			text-decoration: none;
		}
		.cantainer{
			width: 100%;
			height: 100%;
		}
		.message {
			display: none;
			position: absolute;
			background: #FDD663;
			padding: 20px 10px;
			border-radius: 10px;
			top: 50%;
			left: 50%;
			width: 200px;
			transform: translate(-50%, -50%);
		}
	 </style>



	<body id="page-top" class="index">
		<div class="cantainer">
			<?php include_once('./header.php'); ?>
			<?php include_once('./stopwatch.php'); ?>
		</div>

		<div class='message'></div>
	</body>

</html>