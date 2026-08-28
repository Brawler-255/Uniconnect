<?php
require_once __DIR__ . "/../includes/admin_auth.php";
require_once __DIR__ . "/db_con.php";

$id=(int)($_POST["feedback_id"]??0);
$status=$_POST["status"]??"pending";
$response=trim($_POST["admin_response"]??"");

$allowed=["pending","reviewing","resolved","rejected"];
if(!$id || !in_array($status,$allowed,true)){
    header("Location: ../Admin/feedback.php");exit;
}

$stmt=$conn->prepare("UPDATE feedback SET status=?,admin_response=? WHERE id=?");
$stmt->bind_param("ssi",$status,$response,$id);$stmt->execute();$stmt->close();

header("Location: ../Admin/feedback.php");exit;
?>
