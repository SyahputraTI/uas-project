<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php include "header2.php"; ?>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <form action="proses-edit-kopi.php" method="POST">
                <?php
                $id=$_GET['id'];
                include "../koneksi.php";
                $tampil=$koneksi->query("select * from pesan where no='$id'");
                $row=$tampil->fetch_assoc();
                ?>
                    <div class="form-group">
                        <label for="no" style="color: black;">NO</label>
                        <input type="number" name="no" value="<?php echo $row['no']?>" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="jenis_kopi" style="color: black;">JENIS KOPI</label>
                        <input type="text" name="jenis_kopi" value="<?php echo $row['jenis_kopi']?>" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="harga" style="color: black;">HARGA</label>
                        <input type="number" name="harga" value="<?php echo $row['harga']?>" class="form-control">
                    </div>

                    <input type="submit" name="kirim" value="UBAH" class="btn btn-info">
                    <input type="reset" name="kosongkan" value="Kosongkan" class="btn btn-danger">
                </form>
            </div>
        </div>
    </div>

<?php include "footer.php";?>