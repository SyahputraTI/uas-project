<!DOCTYPE html>
<html>
  <head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kopi Putra</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
		<link href="bootstrap/css/dataTables.bootstrap.min.css" rel="stylesheet">
		<link href="bootstrap/css/styles.css" rel="stylesheet">
		<style>
       body {
        padding-top: 60px;
        color: #fff; 
      }
      .navbar {
       background-color: rgba(1, 1, 1, 0.8);
       }
      .navbar .navbar-brand {
      	font-size: 2rem;
        font-weight: 700;
        color: #fff;
        font-style: italic;
        }
        .Menu p {
            text-align: center;
            max-width: 30rem;
            font-size: 1.9rem;
            margin: auto;
            font-weight: 100;
            line-height: 1.6;
           }
           .Menu .row {
            display: flex;
            flex-wrap: wrap;
            margin-top: 5rem;
            justify-content: center;          
           }
           .Menu .row .Menu-card {
            text-align: center;
            padding-bottom: 10rem;
           }
           .Menu .row .Menu-card img {
            border-radius: 50%;
            width: 80%;
            height: 250px;
           }
           .Menu .row .Menu-card .Menu-card-title {
            margin: 1.5rem auto 0.5rem;
           }
           .contact p {
            text-align: center;
            max-width: 30rem;
            font-size: 1.9rem;
            margin: auto;
            font-weight: 100;
            line-height: 1.6;
           }
           .contact .row {
            display: flex;
            flex-wrap: wrap;
            margin-top: 5rem;
            justify-content: center;          
           }
           .contact .row .container{
            display: flex;
            justify-content: center;
            width: 100%;
           }
           .contact .row .container{
            display: flex;
            justify-content: center;
            height: 100%;
           }
		</style>
  </head>
  <body>
    
	<!-- Awal script Navbar -->
    <nav class="navbar navbar-default navbar-fixed-top" id="scrollspy">
      <div class="container">
        <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
            <span class="sr-only">Toggle Nav</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <a class="navbar-brand" href="index.php"><marquee>Kopi Kenangan Senja</marquee></a>
        </div>
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
          <ul class="nav navbar-nav navbar-right">
            <li>
							<a href="index.php"><span class="glyphicon glyphicon-home"></span> Home <span class="sr-only">(current)</span></a>
						</li>
            <li>
							<a href="about.php"><span class="glyphicon glyphicon-user"></span> About</a>
						</li>
            <li>
							<a href="menu.php"><span class="glyphicon glyphicon-glass"></span> Menu</a>
						</li>
            <li>
							<a href="contact.php"><span class="glyphicon glyphicon-info-sign"></span> Lokasi</a>
						</li>
            <li>
							<a href="data menu.php"><span class="glyphicon glyphicon-hand-down"></span> Data Menu</a>
						</li>
						
						<li>
							<a href="galeri.php"><span class="glyphicon glyphicon-picture"></span> Galeri</a>
						</li>
            <li>
							<a href="login.php"><span class="glyphicon glyphicon-lock"></span> Login</a>
						</li>
            <li class="active">
              <a href="edit-data-menu.php"><span class="glyphicon glyphicon-hand-down"></span> edit-data-menu</a>
            </li>
          </ul>
        </div>
      </div>
    </nav><!-- Akhir script Navbar -->