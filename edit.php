<?php
require_once('connect.php');

$id = $_GET['id'];

if (empty($id)) {
  echo 'データがありません';
  exit();
}

$pdo = db_conn();

$sql = 'SELECT * FROM diaries_table WHERE id = :id';

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);

try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

$result = $stmt->fetch(PDO::FETCH_ASSOC);

$sql = 'SELECT id, file_path FROM `images_table` WHERE diary_id = :id';

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);

try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

$images = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz"
    crossorigin="anonymous"></script>
  <title>日記編集画面</title>
</head>

<body>
  <header>
    <a href="detail.php?id=<?= $id ?>">詳細画面に戻る</a>
  </header>
  <div class="container">
    <h1>Diary test</h1>
    <form action="update.php" method="post" enctype="multipart/form-data">
      <div class="mb-3">
        <label for="date" class="form-label">日　付</label>
        <input class="form-control" type="date" name="date" id="date" value="<?= $result['date'] ?>">
      </div>
      <div class="mb-3">
        <label for="content" class="form-label">内　容</label>
        <textarea class="form-control" name="content" id="content" rows="5" id="content"><?= $result['content'] ?></textarea>
      </div>
      <input type="hidden" name="diary_id" value="<?= $id ?>">

      <div style="display:flex; gap:10px;">
        <?php foreach ($images as $i => $image) : ?>
          <div class="existing-img mb-3">
            <img src="<?= htmlspecialchars($image['file_path']) ?>" alt="既存画像" style="max-width:150px;">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="delete_images[<?= (int)$image['id'] ?>]" value="<?= $image['file_path'] ?>" id="del<?= $i ?>">
              <label class="form-check-label" for="del<?= $i ?>">削除する</label>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- 新規追加 -->
      <div class="mb-3">
        <label for="formFileMultiple" class="form-label">
          <新しい画像を追加>
        </label>
        <input type="hidden" name="MAX_FILE_SIZE" value="1048576">
        <input class="form-control" type="file" name="images[]" accept="image/*" id="formFileMultiple" multiple>
      </div>
      <button type="submit" class="btn btn-primary">送信</button>
    </form>
  </div>


</body>

</html>