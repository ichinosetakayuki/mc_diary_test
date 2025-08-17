<?php
require_once('connect.php');

$pdo = db_conn();


$id = $_GET['id'];

if (empty($id)) {
  echo 'データがありません';
  exit();
}

$sql = 'SELECT * FROM `diaries_table` WHERE id = :id AND deleted_at IS NULL';


$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);

try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

$result = $stmt->fetch(PDO::FETCH_ASSOC);

$sql = 'SELECT file_path FROM `images_table` WHERE diary_id = :id';

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);

try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

$images = $stmt->fetchAll(PDO::FETCH_ASSOC);

$img_output = '';

foreach ($images as $image) {
  $img_output .= "
  <div class='img_box'><img src='{$image["file_path"]}'></div>
  ";
}

?>

<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/detail.css">
  <title>詳細画面</title>
</head>

<body>
  <header>
    <a href="read.php">一覧に戻る</a>
  </header>
  <main>
    <h1>日記詳細</h1>
    <div class="date_box">
      <p><?= htmlspecialchars($result['date'], ENT_QUOTES, 'UTF-8') ?></p>
      <div class="date_box_right">
        <p><a href="edit.php?id=<?= $id ?>">編集</a></p>
        <p><a href="delete.php?id=<?= $id ?>" onclick="return confirm('本当にこの日記を削除しますか？')">削除</a></p>
      </div>
    </div>
    <div class="content_box">
      <p><?= nl2br(htmlspecialchars($result['content'], ENT_QUOTES, 'UTF-8')) ?></p>
    </div>
    <div class="img_container">
      <?= $img_output ?>
    </div>
  </main>

</body>

</html>