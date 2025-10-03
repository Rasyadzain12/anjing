<?php
include '../config/koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);  

$check = mysqli_query($koneksi, "SELECT * FROM tblogin WHERE username = '$username' AND passwd = '$password'");

if(mysqli_num_rows($check) >= 1){
    while ($row = mysqli_fetch_array($check)){
        session_start();    
        $_SESSION['username'] = $row['username']; 
    
?>

<script>alert("Selamat Datang <?= $row['namapetugas']; ?> Di Aplikasi SPP");
window.location.href="../index.php"</script>
<?php
}
} else {
    echo "<script>alert('$password'); 
    window.location.href='login.php'</script>";
}
?>