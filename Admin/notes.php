<?php
$page_title = 'Notes | UniConnect';
$page_heading = 'Notes';
require_once __DIR__ . "/../includes/admin_auth.php";
require_once __DIR__ . "/../php/db_con.php";
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($page_title) ?></title>
<link rel="stylesheet" href="../Css/admin_css/admin.css">
    <?php include __DIR__ . "/../includes/pwa_head_sub.php"; ?>
</head>
<body data-timeout-seconds="90" data-logout-url="../Admin/admin_logout.php">
<div class="layout">
<?php require __DIR__ . "/../includes/admin_sidebar.php"; ?>
<main class="content">
<header class="topbar">
  <div>
    <span class="eyebrow">UNICONNECT ADMINISTRATION</span>
    <h1><?= htmlspecialchars($page_heading) ?></h1>
  </div>
  <div class="admin-user"><?= htmlspecialchars($_SESSION["admin_name"] ?? "Administrator") ?></div>
</header>

<?php
$mods=$conn->query("SELECT id,code,name FROM modules ORDER BY code");
if ($_SERVER["REQUEST_METHOD"]==="POST" && isset($_FILES["file"])) {
    $module_id=(int)$_POST["module_id"]; $title=trim($_POST["title"]);
    $file=$_FILES["file"];
    $allowed=["pdf","doc","docx"];
    $ext=strtolower(pathinfo($file["name"],PATHINFO_EXTENSION));
    if($file["error"]===UPLOAD_ERR_OK && in_array($ext,$allowed,true) && $file["size"]<=15*1024*1024) {
        $dir=__DIR__."/../uploads/notes";
        if(!is_dir($dir)) mkdir($dir,0755,true);
        $filename=bin2hex(random_bytes(16)).".".$ext;
        $relative="uploads/notes/".$filename;
        move_uploaded_file($file["tmp_name"],$dir."/".$filename);
        $size=(int)$file["size"]; $uid=(int)$_SESSION["user_id"];
        $stmt=$conn->prepare("INSERT INTO notes(module_id,uploaded_by,title,file_path,file_size) VALUES(?,?,?,?,?)");
        $stmt->bind_param("iissi",$module_id,$uid,$title,$relative,$size);$stmt->execute();
        header("Location: notes.php");exit;
    }
}
$rows=$conn->query("SELECT n.*,m.code module_code,m.name module_name,u.name uploader FROM notes n JOIN modules m ON m.id=n.module_id JOIN users u ON u.id=n.uploaded_by ORDER BY n.id DESC");
?>
<div class="two-panels"><section class="panel"><h2>Upload Notes</h2><form method="POST" enctype="multipart/form-data">
<label>Module</label><select name="module_id" required><option value="">Select</option><?php while($m=$mods->fetch_assoc()): ?><option value="<?= (int)$m["id"] ?>"><?= htmlspecialchars($m["code"]." — ".$m["name"]) ?></option><?php endwhile; ?></select>
<label>Title</label><input name="title" required><label>File</label><input type="file" name="file" accept=".pdf,.doc,.docx" required>
<button class="btn primary">Upload Notes</button><p class="hint">PDF/DOC/DOCX, maximum 15 MB.</p></form></section>
<section class="panel"><h2>Notes Library</h2><div class="table-wrap"><table><thead><tr><th>Title</th><th>Module</th><th>Uploader</th><th>Size</th></tr></thead><tbody><?php while($n=$rows->fetch_assoc()): ?><tr><td><?= htmlspecialchars($n["title"]) ?></td><td><?= htmlspecialchars($n["module_code"]) ?></td><td><?= htmlspecialchars($n["uploader"]) ?></td><td><?= number_format($n["file_size"]/1024,1) ?> KB</td></tr><?php endwhile; ?></tbody></table></div></section></div>

</main>
</div>
<script src="../js/session_timeout.js"></script>
</body>
</html>
