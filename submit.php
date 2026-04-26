<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$fullName = trim($_POST['full_name'] ?? '');
$familyMembers = trim($_POST['family_members'] ?? '');
$transport = trim($_POST['transport'] ?? '');
$alcohol = $_POST['alcohol_preferences'] ?? [];
$notes = trim($_POST['notes'] ?? '');

if ($fullName === '' || $transport === '') {
    exit('Пожалуйста, заполните обязательные поля. <a href="index.php">Назад</a>');
}

$alcoholJson = json_encode(array_values($alcohol), JSON_UNESCAPED_UNICODE);

$sql = 'INSERT INTO invitations (full_name, family_members, transport, alcohol_preferences, notes)
        VALUES (:full_name, :family_members, :transport, :alcohol_preferences, :notes)';
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':full_name' => $fullName,
    ':family_members' => $familyMembers,
    ':transport' => $transport,
    ':alcohol_preferences' => $alcoholJson,
    ':notes' => $notes,
]);
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Спасибо за ответ</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="vine vine-left" aria-hidden="true"></div>
  <div class="vine vine-right" aria-hidden="true"></div>

  <main class="card success">
    <h1>Спасибо!</h1>
    <p>Ваш ответ сохранен. Будем рады видеть вас на празднике 🎉</p>
    <a class="back-link" href="index.php">Вернуться к форме</a>
  </main>
</body>
</html>
