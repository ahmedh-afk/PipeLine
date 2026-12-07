<?php
    header("Content-Type: application/json");
    include("DBConnection.php");
    require_once("auth.php");

    if(!loggedIn()){
        echo json_encode(["applied"=>false]);
        exit;
    }
    $jobId  = $_GET["job_id"] ?? "";
    $userId = $_SESSION["user_id"];
    if(!ctype_digit($jobId)){
        echo json_encode(["applied"=>false]);
        exit;
    }

    $stmt = $conn->prepare("SELECT status FROM application WHERE job_id = ? AND seeker_id = ?");
    $stmt->bind_param("ii",$jobId,$userId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if($row){
        echo json_encode(["applied"=>true,"status"=>$row["status"]]);
    } else {
        echo json_encode(["applied"=>false]);
    }
?>