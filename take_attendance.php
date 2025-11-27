<?php
require_once 'db_connect.php';

$today_file = 'attendance_' . date('Y-m-d') . '.json';
$message = "";

// 1. تحميل الطلاب من قاعدة البيانات
try {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT student_id, name, group_name FROM students");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur SQL: " . $e->getMessage());
}

// 2. معالجة التسجيل عند الإرسال
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (file_exists($today_file)) {
        $message = "Attendance for today has already been taken.";
    } else {
        $attendance = [];
        foreach ($students as $student) {
            $status = $_POST['status'][$student['student_id']] ?? 'absent';
            $attendance[] = [
                'student_id' => $student['student_id'],
                'status' => $status
            ];
        }
        file_put_contents($today_file, json_encode($attendance, JSON_PRETTY_PRINT));
        $message = "Attendance saved successfully for today.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Take Attendance</title>
<style>
body { font-family: Arial; padding: 30px; background:#f0f0f0; }
.container { max-width:700px; margin:auto; background:white; padding:20px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
h2 { text-align:center; color:#b74264; }
table { width:100%; border-collapse:collapse; margin-top:20px; }
th, td { border:1px solid #ccc; padding:10px; text-align:center; }
button { margin-top:15px; padding:10px 20px; background:#b74264; color:white; border:none; border-radius:8px; cursor:pointer; }
button:hover { background:#a03858; }
.message { text-align:center; margin-top:10px; color:green; font-weight:bold; }
</style>
</head>
<body>

<div class="container">
    <h2>Take Attendance</h2>
    <?php if ($message !== "") echo "<div class='message'>$message</div>"; ?>

    <form method="post" action="">
        <table>
            <thead>
                <tr><th>Student ID</th><th>Name</th><th>Group</th><th>Present?</th></tr>
            </thead>
            <tbody>
                <?php foreach ($students as $stu): ?>
                <tr>
                    <td><?php echo htmlspecialchars($stu['student_id']); ?></td>
                    <td><?php echo htmlspecialchars($stu['name']); ?></td>
                    <td><?php echo htmlspecialchars($stu['group_name']); ?></td>
                    <td>
                        <input type="radio" name="status[<?php echo $stu['student_id']; ?>]" value="present" checked> Present
                        <input type="radio" name="status[<?php echo $stu['student_id']; ?>]" value="absent"> Absent
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <button type="submit">Submit Attendance</button>
    </form>
</div>

</body>
</html>


