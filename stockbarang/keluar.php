<?php
require 'function.php';
require 'cek.php';

$query = "
    SELECT
        bk.id_keluar,
        b.barang,
        j.jenis,
        w.nama_warna,
        k.nama,
        bk.stok,
        bk.tanggal
    FROM tb_barang_keluar bk
    JOIN tb_barang b ON bk.id_barang = b.id_barang
    JOIN tb_jenis j ON bk.id_jenis = j.id_jenis
    JOIN tb_warna w ON bk.id_warna = w.id_warna
    JOIN tb_karyawan k ON bk.id_karyawan = b.id_karyawan
    ORDER BY bk.tanggal DESC";
    
        
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Barang Keluar</title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/js/all.min.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <a class="navbar-brand" href="index.php">GUDANG</a>
            <button class="btn btn-link btn-sm order-1 order-lg-0" id="sidebarToggle" href="#"><i class="fas fa-bars"></i></button>
            <!-- Navbar-->
            <ul class="navbar-nav ml-auto ml-md-0">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="userDropdown" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                        <a class="dropdown-item" href="#">Settings</a>
                        <a class="dropdown-item" href="#">Activity Log</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="logout.php">Logout</a>
                    </div>
                </li>
            </ul>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Core</div>
                            <a class="nav-link" href="index.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Stock Barang
                            </a>
                            <a class="nav-link" href="masuk.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Barang Masuk
                            </a>
                            <a class="nav-link" href="keluar.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Barang Keluar
                            </a>
                            <a class="nav-link" href="logout.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Logout
                            </a>
                            <!-- <div class="sb-sidenav-menu-heading">Interface</div>
                            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                                Layouts
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="layout-static.html">Static Navigation</a>
                                    <a class="nav-link" href="layout-sidenav-light.html">Light Sidenav</a>
                                </nav>
                            </div>
                            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages" aria-expanded="false" aria-controls="collapsePages">
                                <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                                Pages
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapsePages" aria-labelledby="headingTwo" data-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#pagesCollapseAuth" aria-expanded="false" aria-controls="pagesCollapseAuth">
                                        Authentication
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapseAuth" aria-labelledby="headingOne" data-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
                                            <a class="nav-link" href="login.php">Login</a>
                                            <a class="nav-link" href="register.html">Register</a>
                                            <a class="nav-link" href="password.html">Forgot Password</a>
                                        </nav>
                                    </div>
                                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#pagesCollapseError" aria-expanded="false" aria-controls="pagesCollapseError">
                                        Error
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapseError" aria-labelledby="headingOne" data-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
                                            <a class="nav-link" href="401.html">401 Page</a>
                                            <a class="nav-link" href="404.html">404 Page</a>
                                            <a class="nav-link" href="500.html">500 Page</a>
                                        </nav>
                                    </div>
                                </nav>
                            </div>
                            <div class="sb-sidenav-menu-heading">Addons</div>
                            <a class="nav-link" href="charts.html">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                                Charts
                            </a>
                            <a class="nav-link" href="tables.html">
                                <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                                Tables
                            </a>
                        </div> -->
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        Lunera
                    </div>
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid">
                        <h1 class="mt-4">Stock Barang</h1>
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-chart-area mr-1"></i>
                                        Tabel Barang Keluar
                                    </div>
                                    <div class="card-body">
                            <form action ="barang_keluar.php" method ="POST" name= "tb_barang_keluar.">
                                <div class="form-group">
                                    <label>Pengambil</label>
                                        <select name="nama" class="form-control" required>
                                            <option value="">-- Pilih karyawan --</option>
                                            <?php
                                            $karyawan = mysqli_query($conn, "SELECT * FROM tb_karyawan");
                                            while($k=mysqli_fetch_assoc($karyawan)){
                                                echo "<option value='".$k['id_karyawan']."'>".$k['nama']."</option>";
                                            }
                                            ?>
                                        </select>
                                </div>
                                <div class="form-group">
                                    <label>Jenis</label>
                                        <select name="jenis" class="form-control" required>
                                            <option value="">-- Pilih Jenis --</option>
                                            <?php
                                            $jenis = mysqli_query($conn, "SELECT * FROM tb_jenis");
                                            while($j=mysqli_fetch_assoc($jenis)){
                                                echo "<option value='".$j['id_jenis']."'>".$j['jenis']."</option>";
                                            }
                                            ?>
                                        </select>
                                </div>
                                <div class="form-group">
                                    <label>Nama Barang</label>
                                        <select name="barang" class="form-control" required>
                                            <option value="">-- Pilih Nama Barang --</option>
                                            <?php
                                            $barang = mysqli_query($conn, "SELECT * FROM tb_barang");
                                            while($b=mysqli_fetch_assoc($barang)){
                                                echo "<option value='".$b['id_barang']."'>".$b['barang']."</option>";
                                            }
                                            ?>
                                        </select>
                                <div class="form-group">
                                    <label>Warna</label>
                                        <select name="barang" class="form-control" required>
                                            <option value="">-- Pilih Warna --</option>
                                            <?php
                                            $warna = mysqli_query($conn, "SELECT * FROM tb_warna");
                                            while($w=mysqli_fetch_assoc($warna)){
                                                echo "<option value='".$w['id_warna']."'>".$w['nama_warna']."</option>";
                                            }
                                            ?>
                                        </select>
                                </div>
                                <div class="form-group">
                                    <label>Jumlah</label>
                                        <input type="number" name="stok" class="form-control" required>
                                            <?php
                                            $jumlah = mysqli_query($conn, "SELECT * FROM tb_barang");
                                            while($jl=mysqli_fetch_assoc($jumlah)){
                                                echo "<option value='".$jl['id_barang']."'>".$jl['stok']."</option>";
                                            }
                                            ?>
                                </div>
                                <div class="form-group">
                                    <label>Tanggal</label>
                                        <input type="date" name="tanggal" class="form-control" required>
                                            <?php
                                            $tanggal = mysqli_query($conn, "SELECT * FROM tb_barang_keluar");
                                            while($t=mysqli_fetch_assoc($tanggal)){
                                                echo "<option value='".$t['id_keluar']."'>".$t['tanggal']."</option>";
                                            }
                                            ?>
                                    <button type="submit" class="btn btn-primary" data-toggle="modal" data-target="#myModal">
                                        Simpan
                                    </button>
                                </div>
                            </form>
            </div>
            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="card-header">
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Karyawan</th>
                                                <th>Jenis</th>
                                                <th>Nama Barang</th>
                                                <th>Warna</th>
                                                <th>Jumlah</th>
                                                <th>Tanggal</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php

                                            //    include("barang_simpan.php");
                                                $no=1;
                                                $data="SELECT * FROM tb_barang_keluar";
                                                $query=mysqli_query($conn,$data);
                                                
                                                if($query){
                                                    while ($tampilkan = mysqli_fetch_array($query)){
                                                        echo"<tr>";
                                                        echo"<td>" .$no++. "</td>";
                                                        echo"<td>" .$tampilkan['id_karyawan']."</td>";
                                                        echo"<td>" .$tampilkan['id_jenis']."</td>";
                                                        echo"<td>" .$tampilkan['id_barang']."</td>";
                                                        echo"<td>" .$tampilkan['id_warna']."</td>";
                                                        echo"<td>" .$tampilkan['jml_keluar']."</td>";
                                                        echo"<td>" .$tampilkan['tanggal']."</td>";
                                                        echo"<td align='center'>";
                                            ?>
                                                        <a href="edit.php?id=<?php echo $tampilkan['id_keluar']; ?>"><button class="btn btn-warning btn-sm">EDIT</button></a>
                                                        <a href="hapus.php?id=<?php echo $tampilkan['id_keluar']; ?>"><button class="btn btn-danger btn-sm">DELETE</button></a>
                                                    <?php  
                                                    echo"</tr>";
                                                    }
                                                 }else{
                                                     echo"Terjadi kesalahan";
                                                      }
                                        ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; Your Website 2020</div>
                            <div>
                                <a href="#">Privacy Policy</a>
                                &middot;
                                <a href="#">Terms &amp; Conditions</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/datatables-demo.js"></script>
    </body>
</html>