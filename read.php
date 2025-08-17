<?php
require_once('connect.php');

$pdo = db_conn();

$sql = 'SELECT * FROM `diaries_table` LEFT OUTER JOIN (SELECT diary_id, file_path FROM `images_table` GROUP BY diary_id) AS result_table ON diaries_table.id = result_table.diary_id WHERE deleted_at IS NULL ORDER BY created_at DESC';

$stmt = $pdo->prepare($sql);

try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

$output = '';

foreach ($results as $record) {
  $escaped_date = htmlspecialchars($record['date'], ENT_QUOTES, 'UTF-8');
  $escaped_content = nl2br(htmlspecialchars($record['content'], ENT_QUOTES, 'UTF-8'));
  $output .= "
    <div class='row'>
      <div class='col1'>
        <img src='{$record["file_path"]}' class='photo'>
      </div>
      <div class='col2'>
        <div class='col2_upper'>
          <div>{$escaped_date}</div>
          <div>{$escaped_content}</div>
        </div>
        <div class='col2_lower'>
          <div><a href='detail.php?id={$record["id"]}'>詳細</a></div>
        </div>
      </div>
    </div>
  ";
}

?>

<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz"
    crossorigin="anonymous"></script> -->
  <link rel="stylesheet" href="css/style.css">
  <title>日記一覧</title>
</head>

<body>
  <header>
    <a href="input.php">新規日記入力</a>
  </header>
  <main>
    <div class="wrapper">
      <h1>日記一覧</h1>
      <div class="container">
        <?= $output ?>
      </div>
    </div>

  </main>

</body>

</html>