<?php
require_once __DIR__ . "/../includes/admin_auth.php";
require_once __DIR__ . "/db_con.php";

$student_id=(int)($_POST["student_id"]??0);
$action=$_POST["action"]??"";
$class_id=(int)($_POST["class_id"]??0);

if(!$student_id || !$class_id || !in_array($action,["approve","reject"],true)){
    header("Location: ../Admin/students.php");exit;
}

$stmt=$conn->prepare("SELECT user_id,payment_status FROM students WHERE id=?");
$stmt->bind_param("i",$student_id);$stmt->execute();$student=$stmt->get_result()->fetch_assoc();$stmt->close();

if(!$student){header("Location: ../Admin/students.php");exit;}

if($action==="approve"){
    /*
     * Security rule:
     * An administrator cannot activate a student unless payment_status=paid.
     */
    if($student["payment_status"]!=="paid"){
        header("Location: ../Admin/student_view.php?id=".$student_id."&error=".urlencode("Student cannot be activated until a payment is verified as paid."));
        exit;
    }

    $conn->begin_transaction();
    try{
        $stmt=$conn->prepare("UPDATE students SET class_id=?,status='active' WHERE id=?");
        $stmt->bind_param("ii",$class_id,$student_id);$stmt->execute();$stmt->close();

        $stmt=$conn->prepare("UPDATE users SET status='active' WHERE id=? AND role='student'");
        $stmt->bind_param("i",$student["user_id"]);$stmt->execute();$stmt->close();

        $conn->commit();
    }catch(Throwable $e){
        $conn->rollback();
        error_log("Student approval: ".$e->getMessage());
    }
}else{
    $stmt=$conn->prepare("UPDATE users SET status='suspended' WHERE id=? AND role='student'");
    $stmt->bind_param("i",$student["user_id"]);$stmt->execute();$stmt->close();
    $stmt=$conn->prepare("UPDATE students SET status='inactive' WHERE id=?");
    $stmt->bind_param("i",$student_id);$stmt->execute();$stmt->close();
}

header("Location: ../Admin/student_view.php?id=".$student_id);
exit;
?>
