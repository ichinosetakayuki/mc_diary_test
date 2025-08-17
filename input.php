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
  <title>dairy test</title>
</head>

<body>
  <header>
    <a href="read.php">日記一覧</a>
  </header>
  <div class="container">
    <h1>Diary test</h1>
    <form action="upload.php" method="post" enctype="multipart/form-data">
      <div class="mb-3">
        <label for="date" class="form-label">日　付</label>
        <input class="form-control" type="date" name="date" id="date">
      </div>
      <div class="mb-3">
        <label for="content" class="form-label">内　容</label>
        <textarea class="form-control" name="content" id="content" rows="5" id="content"></textarea>

      </div>
      <div class="mb-3">
        <label for="formFileMultiple" class="form-label">ファイル選択</label>
        <input type="hidden" name="MAX_FILE_SIZE" value="1048576">
        <input class="form-control" type="file" name="images[]" accept="image/*" id="formFileMultiple" multiple>
      </div>

      <button type="submit" class="btn btn-primary">送信</button>
    </form>
  </div>


</body>

</html>