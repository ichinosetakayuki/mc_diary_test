<?php
require_once('connect.php');

$file = $_FILES['images'];

// Handle both single and multiple file uploads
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
$date = filter_input(INPUT_POST, 'date');
$content = filter_input(INPUT_POST, 'content');

$errors = array();

if (empty($content)) {
  $errors[] = '内容を入力してください';
}
if (empty($date)) {
  $errors[] = '日付を入力してください';
}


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
  echo '<a href="input.php">戻る</a>';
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

if($save_error) {
  echo 'ファイル保存に失敗したため、日記は登録されません。<br>';
  echo '<a href="input.php">戻る</a>';
  exit();
}

$pdo = db_conn();

try {
  $pdo->beginTransaction();
   //commit()、rollBack()とセットで複数の処理をワンセットで処理
  $sql1 = 'INSERT INTO diaries_table (id, date, content, created_at, updated_at, deleted_at) VALUES (NULL, :date, :content, now(), now(), NULL)';
  $stmt1 = $pdo->prepare($sql1);
  $stmt1->bindValue(':date', $date, PDO::PARAM_STR);
  $stmt1->bindValue(':content', $content, PDO::PARAM_STR);
  $stmt1->execute();

  $diary_id = $pdo->lastInsertId();

  foreach ($file_path as $path) {
    $sql2 = 'INSERT INTO images_table (id, diary_id, file_path, created_at, updated_at, deleted_at) VALUES (NULL, :diary_id, :file_path, now(), now(), NULL)';
    $stmt2 = $pdo->prepare($sql2);
    $stmt2->bindValue(':diary_id', $diary_id, PDO::PARAM_INT);
    $stmt2->bindValue(':file_path', $path, PDO::PARAM_STR);
    $stmt2->execute();
  }
  $pdo->commit();
} catch (PDOException $e) {
  $pdo->rollBack();
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

header('Location: read.php');
exit();

?>
