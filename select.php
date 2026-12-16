<?php
  require_once 'functions.php';
  require_once 'stories.php';

  // 1. DB接続
$pdo = db_conn();

  // 2. SQL実行
  // SELECT * FROM book_items WHERE book_id = :book_id ORDER BY id
  $stmt = $pdo->prepare('SELECT * FROM book_items WHERE book_id = :book_id ORDER BY id');
  $stmt->bindValue(':book_id', $book_id, PDO::PARAM_STR);
  $status = $stmt->execute();

  // 3. エラー処理
  if ($status === false) {
    $error = $stmt->errorInfo();
    exit('SQLError:' . print_r($error, true));
  }

?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width">
  <title>イノチの本 <?= h($name) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="no-print">
    <a href="index.php">← 物語をえらぶ</a>
    <button onclick="window.print()">PDFにする</button>
  </header>
  <main>
    <div class="cover">
      <div class="brand">
        <img src="img/logo.png" alt="イノチAIのロゴ">
        <span>イノチAI</span>
      </div>
      <p>Book of Life</p>
      <p class="name"><?= h($name) ?></p>
    </div>

    <h2 class="chapter">人生の物語</h2>
    <?php
      // 4. ループ処理で、選んだ物語を1つずつ表示
         $count = 0;
   while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $story = $stories[$row['story_id']];
        echo '<section>';
        echo '<p class="day">' . h($story['day']) . '</p>';
        echo '<h3>' . h($story['title']) . '</h3>';
        echo '<p>' . nl2br(h($story['body'])) . '</p>';
               echo '</section>';
        $count++;
      }

      if ($count === 0) {
        echo '<p class="note">まだ物語がえらばれていません。</p>';
      }
    ?>
    <h2 class="chapter">エンディングノート</h2>
    <?php foreach ($notes as $title => $body) { ?>
      <section>
        <h3><?= h($title) ?></h3>
        <p><?= nl2br(h($body)) ?></p>
      </section>
    <?php } ?>
  </main>
</body>
</html>
