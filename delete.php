<?php
require_once('connect.php');

$id = filter_input(INPUT_GET, 'id');

$pdo = db_conn();

$sql = 'SELECT file_path FROM images_table WHERE diary_id = :id';

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);

try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

$delete_image_paths = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
// →(FETCH_COLUMN,0)：特定のカラムに指定した一次元配列を取得

// 写真の物理的な削除処理
if (!empty($delete_image_paths)) {
  foreach ($delete_image_paths as $path) {
    $delete_dir = '/Applications/XAMPP/xamppfiles/htdocs/gs/mc_diary_test/' . $path;
    if (unlink($delete_dir)) {
      echo $path . 'を削除しました。';
    } else {
      echo 'ファイルが見つかりません。<br>';
      echo '<a href="detail.php?id=' . $id . '></a>';
      exit();
    }
  }
}

$sql = 'DELETE FROM diaries_table WHERE id = :id';

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);

try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

header('Location:read.php');
exit();
