 <?php 
 session_start();
$host= 'localhost';
$user = 'root';
$pass = '';
$dbname = 'kasirdb_';

$conn = new mysqli($host, $user, $pass, $dbname);

if (!$conn) {
    die("konaksi gagal :" . mysqli_cconnect_error());
}
mysqli_set_charset($conn, "utf8");


?>