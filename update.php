<?php
require_once('connect.php');

// 日付、内容部分の処理
$date = filter_input(INPUT_POST, 'date');
$content = filter_input(INPUT_POST, 'content');
$diary_id = filter_input(INPUT_POST, 'diary_id');

$errors = array(); // このあと出てくるエラーを配列にまとめる。

if (empty($content)) {
  $errors[] = '内容を入力してください';
}
if (empty($date)) {
  $errors[] = '日付を入力してください';
}

$delete_images = $_POST['delete_images'] ?? [];
// →削除する写真のキー(id)とfile_pathの連想配列
$delete_image_ids = array_map('intval', array_keys($delete_images));
// →配列のキーだけを取り出して、整数にした配列を作る
$delete_image_paths = array_values($delete_images);
// 配列からvalue(file_path)だけを取り出した配列


// 写真の物理的な削除処理
if (!empty($delete_image_paths)) {
  foreach ($delete_image_paths as $path) {
    $delete_dir = '/Applications/XAMPP/xamppfiles/htdocs/gs/mc_diary_test/' . $path;
    if (unlink($delete_dir)) {
      echo $path . 'を削除しました。';
    } else {
      $errors[] = 'ファイルが見つかりません。';
    }
  }
}


// 新規ファイルの処理
$file = $_FILES['images'];

if (is_array($file['name'])) {
  $filename = $file['name'];
  $tmp_path = $file['tmp_name'];
  $file_err = $file['error'];
  $filesize = $file['size'];
} else {
  $filename = array($file['name']);
  $tmp_path = array($file['tmp_name']);
  $file_err = array($file['error']);
  $filesize = array($file['size']);
}
$upload_dir = '/Applications/XAMPP/xamppfiles/htdocs/gs/mc_diary_test/images/';

$save_filename = array();
$file_path = array();

// ファイルのバリデーション
$allow_ext = array('jpg', 'jpeg', 'png');
for ($i = 0; $i < count($filename); $i++) {
  if (empty($filename[$i])) continue; //ファイル未選択はスキップ

  $file_ext = pathinfo($filename[$i], PATHINFO_EXTENSION); //拡張子を取り出す
  // ファイルサイズが1MB未満か
  if ($filesize[$i] > 1048576 || $file_err[$i] == 2) {
    $errors[] = $filename[$i] .  ':ファイルサイズは1MB未満にしてください。';
  }
  // 拡張子は画像形式か？
  if (!in_array(strtolower($file_ext), $allow_ext)) {
    $errors[] = $filename[$i] . ':画像ファイルを添付してください。';
  };
}

// エラーがあれば終了
if (!empty($errors)) {
  foreach ($errors as $err) {
    echo $err . '<br>';
  }
  echo '<a href="edit.php">戻る</a>';
  exit();
}

// ファイル保存処理
$save_error = false;
for ($i = 0; $i < count($filename); $i++) {
  if (empty($filename[$i])) continue;

  // ファイル名の最後の部分を正規表現で日本語を取り除く
  $safe_name = preg_replace('/[^A-Za-z0-9_\-\.]/', '', basename($filename[$i]));
  // 日付と$iを加えて、ユニークな名前にする
  $save_filename[$i] = date('YmdHis') . '_' . $i . '_' . $safe_name;
  $path = $upload_dir . $save_filename[$i]; // 絶対パス
  $web_path = 'images/' . $save_filename[$i]; // 相対パス（DB保存用）
  // ファイルがあるかどうか
  if (is_uploaded_file($tmp_path[$i])) {
    if (move_uploaded_file($tmp_path[$i], $path)) {
      echo $filename[$i] . 'を' . $upload_dir . 'アップしました。<br>';
      $file_path[] = $web_path; // 成功したファイルのみ相対パスを追加
    } else {
      echo $filename[$i] . ':ファイルが保存できませんでした。<br>';
      $save_error = true;
    }
  } else {
    echo $filename[$i] . ':ファイルが選択されていません。<br>';
    $save_error = true;
  }
}

if ($save_error) {
  echo 'ファイル保存に失敗したため、日記は登録されません。<br>';
  echo '<a href="edit.php">戻る</a>';
  exit();
}

$pdo = db_conn();

try {
  $pdo->beginTransaction();
  $sql1 = 'UPDATE diaries_table SET date = :date, content = :content, updated_at = now() WHERE id = :id';
  $stmt1 = $pdo->prepare($sql1);
  $stmt1->bindValue(':id', $diary_id, PDO::PARAM_INT);
  $stmt1->bindValue(':date', $date, PDO::PARAM_STR);
  $stmt1->bindValue(':content', $content, PDO::PARAM_STR);
  $stmt1->execute();

  if (!empty($delete_image_ids)) {

    foreach ($delete_image_ids as $delete_image_id) {
      $sql2 = 'DELETE FROM images_table WHERE id = :id';
      $stmt2 = $pdo->prepare($sql2);
      $stmt2->bindValue(':id', $delete_image_id, PDO::PARAM_INT);
      $stmt2->execute();
    }
  }

  foreach ($file_path as $path) {
    $sql3 = 'INSERT INTO images_table (id, diary_id, file_path, created_at, updated_at, deleted_at) VALUES (NULL, :diary_id, :file_path, now(), now(), NULL) ';
    $stmt3 = $pdo->prepare($sql3);
    $stmt3->bindValue(':diary_id', $diary_id, PDO::PARAM_INT);
    $stmt3->bindValue(':file_path', $path, PDO::PARAM_STR);
    $stmt3->execute();
  }

  $pdo->commit();
} catch (PDOException $e) {
  $pdo->rollBack();
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

header('Location: detail.php?id=' . $diary_id);
exit();
