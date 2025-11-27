<?php
require_once 'db_connect.php';

$student_id = $name = $group = "";
$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = trim($_POST["student_id"] ?? "");
    $name = trim($_POST["name"] ?? "");
    $group = trim($_POST["group"] ?? "");

    if ($student_id === "" || !ctype_digit($student_id)) {
        $errors[] = "Student ID doit être numérique et non vide.";
    }
    if ($name === "" || !preg_match("/^[A-Za-z ]+$/", $name)) {
        $errors[] = "Le nom doit contenir uniquement des lettres et espaces.";
    }
    if ($group === "" || !preg_match("/^[A-Za-z0-9]+$/", $group)) {
        $errors[] = "Le groupe doit contenir uniquement lettres ou chiffres.";
    }

    if (empty($errors)) {
        try {
            $pdo = getDBConnection();
            $stmt = $pdo->prepare("INSERT INTO students (student_id, name, group_name) VALUES (?, ?, ?)");
            $stmt->execute([$student_id, $name, $group]);
            $success = "✅ Étudiant ajouté avec succès !";
            $student_id = $name = $group = "";
        } catch (PDOException $e) {
            $errors[] = "Erreur SQL: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ajouter Étudiant</title>
<style>
body { font-family: Arial; background: #f0f0f0; padding: 30px; }
.container { max-width: 500px; margin:auto; background:white; padding:20px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
h2 { text-align:center; color:#b74264; }
label { display:block; margin-top:15px; font-weight:bold; }
input[type=text] { width:100%; padding:8px; margin-top:5px; border-radius:5px; border:1px solid #ccc; }
button { margin-top:20px; width:100%; padding:10px; background:#b74264; color:white; border:none; border-radius:8px; font-size:1em; cursor:pointer; }
button:hover { background:#a03858; }
.error { color:red; margin-top:10px; }
.success { color:green; text-align:center; font-weight:bold; margin-top:10px; }
</style>
</head>
<body>

<div class="container">
    <h2>Ajouter Étudiant</h2>

    <?php if (!empty($errors)) : ?>
        <div class="error">
            <?php foreach($errors as $err) echo "• $err<br>"; ?>
        </div>
    <?php endif; ?>

    <?php if ($success !== "") : ?>
        <div class="success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <label for="student_id">Student ID :</label>
        <input type="text" name="student_id" id="student_id" value="<?php echo htmlspecialchars($student_id); ?>">

        <label for="name">Nom :</label>
        <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($name); ?>">

        <label for="group">Groupe :</label>
        <input type="text" name="group" id="group" value="<?php echo htmlspecialchars($group); ?>">

        <button type="submit">Ajouter Étudiant</button>
    </form>
</div>

</body>
</html>
