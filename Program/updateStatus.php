<?php
    header("Content-Type: application/json");
    include("DBConnection.php");
    require_once("auth.php");

    if(!loggedIn()){
        echo json_encode(["success"=>false,"message"=>"Please sign in first"]);
        exit;
    }
    if($_SESSION["account_type"] == "seeker"){
        echo json_encode(["success"=>false,"message"=>"Only employers can do this"]);
        exit;
    }

    $applicationId = $_POST["application_id"] ?? "";
    $status        = $_POST["status"] ?? "";
    $employerId    = $_SESSION["user_id"];

    if(!ctype_digit($applicationId) || !in_array($status,["accepted","rejected"],true)){
        echo json_encode(["success"=>false,"message"=>"Invalid request"]);
        exit;
    }

    // Only update an application that belongs to a job posted by THIS employer.
    // NOTE: change `employer_id` to whatever your jobs table calls the owner column.
    $stmt = $conn->prepare("UPDATE application a
                            JOIN jobs j ON j.job_id = a.job_id
                            SET a.status = ?
                            WHERE a.application_id = ? AND j.employer_id = ?");
    $stmt->bind_param("sii",$status,$applicationId,$employerId);
    $stmt->execute();

    if($stmt->affected_rows < 0){
        echo json_encode(["success"=>false,"message"=>"An error occurred, try again"]);
        exit;
    }
    // affected_rows is 0 if the status was already the same, so check ownership separately
    $chk = $conn->prepare("SELECT a.application_id FROM application a
                           JOIN jobs j ON j.job_id = a.job_id
                           WHERE a.application_id = ? AND j.employer_id = ?");
    $chk->bind_param("ii",$applicationId,$employerId);
    $chk->execute();
    if($chk->get_result()->num_rows == 0){
        echo json_encode(["success"=>false,"message"=>"Application not found"]);
        exit;
    }
    echo json_encode(["success"=>true,"status"=>$status]);
?>