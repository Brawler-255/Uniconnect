<?php
$page_title = 'Timetable | UniConnect';
$page_heading = 'Timetable';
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
$classes=$conn->query("SELECT id,name FROM classes WHERE status='active' ORDER BY name");
$modules=$conn->query("SELECT id,code,name FROM modules ORDER BY code");
$lecturers=$conn->query("SELECT id,name FROM lecturers WHERE status='active' ORDER BY name");
$venue_rows=$conn->query("SELECT id,block,name,direction FROM venues ORDER BY block ASC, name ASC");
$venues_by_block=[];
$venues_by_id=[];
while($v=$venue_rows->fetch_assoc()){ $venues_by_block[$v["block"]][]=$v; $venues_by_id[$v["id"]]=$v; }

if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $class_id=(int)$_POST["class_id"]; $module_id=(int)$_POST["module_id"]; $lecturer_id=($_POST["lecturer_id"]??"")===""?null:(int)$_POST["lecturer_id"];
    $day=$_POST["day_of_week"]; $start=$_POST["start_time"]; $end=$_POST["end_time"];
    $venue_id=($_POST["venue_id"]??"")===""?null:(int)$_POST["venue_id"];
    $room=$venue_id && isset($venues_by_id[$venue_id]) ? $venues_by_id[$venue_id]["name"] : trim($_POST["room"] ?? "");
    $uid=(int)$_SESSION["user_id"];
    $stmt=$conn->prepare("INSERT INTO timetables(class_id,module_id,lecturer_id,day_of_week,start_time,end_time,room,venue_id,created_by) VALUES(?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("iiissssii",$class_id,$module_id,$lecturer_id,$day,$start,$end,$room,$venue_id,$uid);$stmt->execute();header("Location: timetable.php");exit;
}
$rows=$conn->query("SELECT t.*,c.name class_name,m.code module_code,m.name module_name,l.name lecturer_name,v.block venue_block,v.name venue_name,v.direction venue_direction FROM timetables t JOIN classes c ON c.id=t.class_id JOIN modules m ON m.id=t.module_id LEFT JOIN lecturers l ON l.id=t.lecturer_id LEFT JOIN venues v ON v.id=t.venue_id ORDER BY FIELD(t.day_of_week,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'),t.start_time");
?>
<div class="two-panels"><section class="panel"><h2>Add Timetable Entry</h2><form method="POST">
<label>Class</label><select name="class_id" required><option value="">Select</option><?php while($c=$classes->fetch_assoc()): ?><option value="<?= (int)$c["id"] ?>"><?= htmlspecialchars($c["name"]) ?></option><?php endwhile; ?></select>
<label>Module</label><select name="module_id" required><option value="">Select</option><?php while($m=$modules->fetch_assoc()): ?><option value="<?= (int)$m["id"] ?>"><?= htmlspecialchars($m["code"]." — ".$m["name"]) ?></option><?php endwhile; ?></select>
<label>Lecturer</label><select name="lecturer_id"><option value="">Not assigned</option><?php while($l=$lecturers->fetch_assoc()): ?><option value="<?= (int)$l["id"] ?>"><?= htmlspecialchars($l["name"]) ?></option><?php endwhile; ?></select>
<label>Day</label><select name="day_of_week"><?php foreach(["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"] as $d): ?><option><?= $d ?></option><?php endforeach; ?></select>
<div class="two-column"><div><label>Start</label><input type="time" name="start_time" required></div><div><label>End</label><input type="time" name="end_time" required></div></div>
<label>Venue</label>
<select name="venue_id">
<option value="">Not set / use free text below</option>
<?php foreach($venues_by_block as $block => $items): ?>
<optgroup label="<?= htmlspecialchars($block) ?>">
<?php foreach($items as $v): ?><option value="<?= (int)$v["id"] ?>"><?= htmlspecialchars($v["name"]) ?></option><?php endforeach; ?>
</optgroup>
<?php endforeach; ?>
</select>
<p class="hint">Pick from the <a href="venues.php">Venue Directory</a> so the room becomes clickable with directions. If a venue isn't listed yet, add it there first, or type a room name below as a fallback.</p>
<label>Room (fallback if no venue selected)</label><input name="room"><button class="btn primary">Add Entry</button></form></section>
<section class="panel"><h2>Timetable</h2><div class="table-wrap"><table><thead><tr><th>Day</th><th>Time</th><th>Class</th><th>Module</th><th>Lecturer</th><th>Room</th></tr></thead><tbody><?php while($t=$rows->fetch_assoc()): ?><tr><td><?= htmlspecialchars($t["day_of_week"]) ?></td><td><?= htmlspecialchars(substr($t["start_time"],0,5)." - ".substr($t["end_time"],0,5)) ?></td><td><?= htmlspecialchars($t["class_name"]) ?></td><td><?= htmlspecialchars($t["module_code"]." — ".$t["module_name"]) ?></td><td><?= htmlspecialchars($t["lecturer_name"] ?? "—") ?></td><td>
<?php if ($t["venue_id"]): ?>
<a href="#" class="venue-link" data-modal-open="venue-modal-<?= (int)$t["id"] ?>"><?= htmlspecialchars($t["venue_name"]) ?></a>
<div class="modal" id="venue-modal-<?= (int)$t["id"] ?>">
<div class="modal-content">
<div class="modal-header"><h2><?= htmlspecialchars($t["venue_name"]) ?></h2><button class="modal-close" data-modal-close>&times;</button></div>
<p><strong>Block:</strong> <?= htmlspecialchars($t["venue_block"]) ?></p>
<p style="margin-top:10px;"><strong>Direction:</strong><br><?= nl2br(htmlspecialchars($t["venue_direction"])) ?></p>
</div>
</div>
<?php else: ?>
<?= htmlspecialchars($t["room"] ?? "—") ?>
<?php endif; ?>
</td></tr><?php endwhile; ?></tbody></table></div></section></div>

</main>
</div>
<script src="../js/modal.js"></script>
<script src="../js/session_timeout.js"></script>
</body>
</html>
