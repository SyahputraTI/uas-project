<?php include "header5.php"; ?>
	<body style="background-color: black;">	
		<!-- Awal Page -->
		<div class="container">
    <div class="row" style="display: flex;
            flex-wrap: wrap;
            margin-top: 5rem;
            justify-content: center">
        <div class= "col-md-8">
            <h1>Data Menu</h1>
            



            <table id="dataTable" class="table table-borderet">
            	      <?php 

            if(@$_GET['pesan']=="inputBerhasil"){

            ?>
                    <div class="alert alert-success">
                    Penyimpanan Berhasil!
                    </div>
            <?php

            }
             ?>

                <thead>
                <tr>
                    <th>NO</th>
                    <th>JENIS KOPI</th>
                    <th>HARGA</th>
                   <th>PESAN</th>
                </tr>
                </thead>
                <tbody>
                <?php
                include "koneksi.php";
                $sql = $koneksi->query("select * from menu_9 ORDER BY  no");

                while ($row = $sql->fetch_assoc()) {
                ?>
                    <tr>
                        <td><?php echo $row['no'] ?></td>
                        <td><?php echo $row['jenis kopi'] ?></td>
                        <td><?php echo $row['harga'] ?></td>
                        <td>
                          <button type="button" class="btn btn-primary "  data-toggle="modal" data-target="#myModal20">
        Pesan Sekarang
        </button>
        <div class="modal fade" id="myModal20" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel" style="color: black">Masukan informasi untuk memesanan Kopi</h4>  
              </div>
              <div class="modal-body">
                <form action="prose-pemesanan.php" method="post">
                  <div class="form-group">
                  <label for="nama" style="color: black;">Nama</label>
                  <input type="text" class="form-control" name="nama" placeholder="Isikan Nama">
                  </div>
                  <div class="form-group">
                  <label for="no_hp" style="color: black;">No Hp/WhatsApp</label>
                  <input type="text" class="form-control" name="no_hp" placeholder="Isikan Nomer Hp/WhatsApp Yang Aktif">
                  </div>
                  <div class="form-group">
                  <label for="jenis_kopi" style="color: black;">Jenis Kopi</label>
                  <input type="text" class="form-control" name="jenis_kopi" placeholder="Isikan Jenis Kopi">
                  </div>
                  <div class="form-group">
                  <label for="harga" style="color: black;">Harga</label>
                  <input type="text" class="form-control" name="harga" placeholder="Isikan Jumlah Harga">
                  </div>
                  <button type="submit" class="btn btn-info">Pesan</button>
                  <button type="reset" class="btn btn-info">Batal</button>
                </form>
              </div>  
              <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-dismiss="modal">Keluar</button>
              </div>
            </div>
          </div>
        </div>
                      
                        </td>
                    </tr>
                <?php
                }
                ?>
                </tbody>

            </table>
        </div>	
      </div>
      <!--footer-->
  <hr>
  <footer class="bg-dark text-light pt-4">
  <div class="container">
    <div class="row">
    </div> 
     <!--logo-->
    <div class="row">
    <div class="col-md-2">
           <img src="images/Coklat Hitam Krem Ilustrasi Sederhana Logo Warung Kopi.png" style="border-radius: 50%; width: 130px; height: 50%; margin-top: 15px;" class="img-thumbnail img-responsive">
          </div>
    <!-- Tentang Kami -->
      <div class="col-md-6 mb-4">
        <h4 style="font-weight: bold; margin-top: 15px;"><em>Kenapa Memilih Kopi Kami?</h4></em>
        <p style="font-size: 14px; text-align: justify;">
        Kopi buatan kami dipilih karena menawarkan pengalaman rasa yang unik dan kaya, dengan biji kopi pilihan 
        yang unik diproses dengan metode khusus untuk menghasilkan aroma dan kelezatan yang tak tertandingi.
        Selain itu, kami mengutamakan keberlanjutan dalam proses produksi dan memberikan dampak positif bagi 
        petani kopi dan lingkungan sekitar. 
        </p>
      </div>
    <!-- Media Sosial -->
      <div class="col-md-3 mb-4 text-center">
        <h5 class="text-uppercase fw-bold" style="font-weight: bold; margin-top: 15px;"><em>Hubungi Kami</em></h5>
        <div class="d-flex justify-content-center gap-3 mt-2">
          <a href="https://wa.me/6282274241080" target="_blank" rel="noopener noreferrer"><em>WhatsApp</em></a>
            <img src="images/putra.png" alt="WhatsApp" width="30" height="30">
          </a>
          <a href="https://www.instagram.com/m.syahputra563" target="_blank"><em>Instagram</em></a>
            <img src="images/ig.jpg" alt="Instagram" width="40" height="40">
          </a>
        </div>
      </div>
      <!-- metode pembayaran -->
      <div class="col-md-3 mb-4 text-center">
        <h5 class="text-uppercase fw-bold" style="font-weight: bold; margin-top: 15px;"><em>Metode Pembayaran</em></h5>
        <div class="d-flex justify-content-center gap-3 mt-2">
            <img src="images/Dana.png" alt="WhatsApp" width="38" height="38">
            <img src="images/linkaja.png" alt="Instagram" width="36" height="36">
            <img src="images/gopay.png" alt="Instagram" width="36" height="36">
            <img src="images/Brimo.png" alt="Instagram" width="36" height="36">
        </div>
      </div>   
    </footer>
     <!-- Navbar Atas -->
    <center><div class="d-flex justify-content-center flex-wrap gap-3 border-top border-secondary pt-3" style="margin-top: 20px;">
      <a href="index.php" class="text-decoration-none text-info"> Home</a>
      <a href="about.php" class="text-decoration-none text-info"> About</a>
      <a href="menu.php" class="text-decoration-none text-info"> Menu</a>
      <a href="contact.php" class="text-decoration-none text-info"> Lokasi</a>
      
    </div></center>

     <!-- Hak Cipta -->
    <div class="text-center py-3 border-top border-secondary mt-3" style="font-size: 14px;"><p  style="color: #ffffff;">
      &copy; Kopi Kenangan Senja. Semua hak dilindungi.</p>
    </div>

		<?php include "footer.php";?>