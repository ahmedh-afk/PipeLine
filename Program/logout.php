<?php
    session_start();
    $_SESSION=[];
    session_destroy();
    header("location: index.php");
    exit;
    /*
    the logout button is just a link
    */
?>