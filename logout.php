<?php

session_start();      // 1. pokrene session
session_destroy();    // 2. obriše login podatke

header("Location: index.php");  // 3. vrati na početnu/login
exit;

?>