    <?php
    $server= "localhost";
    $user= "root";
    $pass="";
    $databases= "pweb_akademik";
    $conn =mysqli_connect ($server, $user, $pass, $databases);
    IF (!$conn){
        die("<script>alert('gagal koneksi')</script>");}
        
    ?>