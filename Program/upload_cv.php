<?php
    header("Content-Type: application/json");
    include("DBConnection.php");
    require("auth.php");
    if(!loggedIn()){
        echo json_encode(["success"=>false,"message"=>"Please Sign In"]);
        exit;
    }if($_SESSION["account_type"] != "seeker"){
        echo json_encode(["success"=>false,"message"=>"Only job seekers can upload a CV"]);
        exit;
    }if($_SERVER["REQUEST_METHOD"]=="POST"){
        $userId=$_SESSION["user_id"];
        
        if($_FILES["cv_file"]["error"]==4){
            echo json_encode(["success"=>false,"message"=>"Choose A CV To upload"]);
            exit;
        } 
        elseif($_FILES["cv_file"]["error"]!=0){
            echo json_encode(["success"=>false,"message"=>"Upload Failed"]);
            exit;
        } 
        $extension=strtolower(pathinfo($_FILES["cv_file"]["name"],PATHINFO_EXTENSION));
        $allowed=["pdf","doc","docx"];
        if(!in_array($extension,$allowed)){
            echo json_encode(["success"=>false,"message"=>"File Type Must be pdf,doc,or docx"]);
            exit;
        }
        
        $newName = $_SESSION["user_id"]."_".time().".".$extension ;
        
        if(!move_uploaded_file($_FILES["cv_file"]["tmp_name"],
                            "uploadedCvs/".$newName)){
                echo json_encode(["success"=>false,"message"=>"an error occured, try again"]);
                exit;
        }
        $insrtStmnt = $conn->prepare("UPDATE users SET
                                    cv_path=? WHERE user_id=?");
        $insrtStmnt->bind_param("si",$newName,$userId);
        $insrtStmnt->execute();
        echo json_encode(["success"=>true,"message"=>"Cv Uploaded Successfully"]);
    }
?>