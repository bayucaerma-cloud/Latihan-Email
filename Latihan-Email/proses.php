<?php
require 'functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);

   $hasil = kirimEmailKonfirmasi($email, $nama);

   if ($hasil === true) {
       echo "Pendaftaran berhasil! Silakan cek email Anda.";
   } else {
       echo $hasil; 
   }
}
?>