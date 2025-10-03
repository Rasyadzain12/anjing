<?php
if(isset($_GET['page']))
{
    $page=$_GET['page'];

    switch ($page) {
        case '':
        include "pages/dashboard.php";
        break;

        case 'data_siswa':
        include "pages/siswa/data_siswa.php";
        break;

        case 'tambah_siswa':
        include "pages/siswa/tambah_siswa.php";
        break;

        case 'ubah_siswa':
            include "pages/siswa/ubah_siswa.php";
            break;

         case 'data_pembayaran':
        include "pages/pembayaran/data_pembayaran.php";
        break;

        case 'tambah_pembayaran':
        include "pages/pembayaran/tambah_pembayaran.php";
        break;

        case 'ubah_pembayaran':
            include "pages/pembayaran/ubah_pembayaran.php";
            break;
    }
}
else
{
    include "pages/dashboard.php";
}
?>