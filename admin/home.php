<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php include "header.php"; ?>
<body style="background-color: black;">
<div class="container-fluid">
		<div class="row">
			<div class="col-md-12">
					<div class="jumbotron">
						<h2 style="color: black;">SELAMAT DATANG ( <?php echo $_SESSION['username'];?> )</h2>
						<p style="color: black;">Ini adalah website Kopi Kenangan Senja Putra dimana website ini untuk memenuhi tugas kuliah </p>
						<p><a class="btn btn-warning btn-lg" href="tampil-kopi.php" role="button">Kopi</a>
						<a class="btn btn-danger btn-lg" href="tampil-user.php"role="button">User</a></p>
				</div>
      </div>
		</div>
</div><!-- Akhir Jumbotron -->
<?php include "footer.php";?>