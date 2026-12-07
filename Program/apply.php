<?php
    header("Content-Type: application/json");
    include("DBConnection.php");
    require_once("auth.php");

    if(!loggedIn()){
        echo json_encode(["success"=>false,"message"=>"Please sign in first"]);
        exit;
    }
    if($_SESSION["account_type"] != "seeker"){
        echo json_encode(["success"=>false,"message"=>"Only job seekers can apply"]);
        exit;
    }
    if($_SERVER["REQUEST_METHOD"] != "POST"){
        echo json_encode(["success"=>false,"message"=>"Invalid request"]);
        exit;
    }

    $jobId  = $_POST["job_id"] ?? "";
    $userId = $_SESSION["user_id"];

    if(!ctype_digit($jobId)){
        echo json_encode(["success"=>false,"message"=>"Invalid job"]);
        exit;
    }

    // 1) the job must exist
    $stmt = $conn->prepare("SELECT job_id FROM jobs WHERE job_id = ?");
    $stmt->bind_param("i",$jobId);
    $stmt->execute();
    if($stmt->get_result()->num_rows == 0){
        echo json_encode(["success"=>false,"message"=>"This job is no longer available"]);
        exit;
    }

    // 2) use the CV the seeker already uploaded through upload_cv.php
    $stmt = $conn->prepare("SELECT cv_path FROM users WHERE user_id = ?");
    $stmt->bind_param("i",$userId);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if(empty($user["cv_path"])){
        echo json_encode(["success"=>false,"message"=>"Please upload your CV before applying"]);
        exit;
    }

    // 3) already applied? then just report the current status
    $stmt = $conn->prepare("SELECT status FROM application WHERE job_id = ? AND seeker_id = ?");
    $stmt->bind_param("ii",$jobId,$userId);
    $stmt->execute();
    $existing = $stmt->get_result()->fetch_assoc();
    if($existing){
        echo json_encode(["success"=>true,"status"=>$existing["status"],"message"=>"You already applied"]);
        exit;
    }

    // 4) create the application (status defaults to 'pending')
    $stmt = $conn->prepare("INSERT INTO application (job_id, seeker_id, resume_path) VALUES (?, ?, ?)");
    $stmt->bind_param("iis",$jobId,$userId,$user["cv_path"]);
    if(!$stmt->execute()){
        echo json_encode(["success"=>false,"message"=>"An error occurred, try again"]);
        exit;
    }
    echo json_encode(["success"=>true,"status"=>"pending","message"=>"Applied successfully"]);
?>
