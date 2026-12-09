<?php
session_start();
session_unset();    // hapus semua isi session
session_destroy();  // hancurkan session
header('Location: login.php?msg=logout');
exit;