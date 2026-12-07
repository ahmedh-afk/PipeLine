<?php
    if(session_status()==PHP_SESSION_NONE){ 
        session_start(); 
    }
    function loggedIn(){
        if(isset($_SESSION["user_id"])){
            return true;
        }else{
            return false;
        }
    }
?>
