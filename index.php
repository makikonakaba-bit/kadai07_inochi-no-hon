<?php
  require_once 'functions.php';
  require_once 'stories.php';

  $in_book = [];   // 本に入っている物語の番号を入れる箱（最初は空）

  // ★あとで書く：もう本に入っている物語の番号を調べて、$in_book に入れる
$pdo = db_conn();       //データベースにつなぐ
$stmt = $pdo->prepare('SELECT story_id FROM book_items WHERE book_id = :book_id');
$stmt->bindValue(':book_id', $book_id, PDO::PARAM_STR);
$stmt->execute();
$in_book = $stmt->fetchAll(PDO::FETCH_COLUMN);

?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width">
  <title>人生の物語をえらぶ</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
    <div class="brand">
      <img src="img/logo.png" alt="イノチAIのロゴ">
      <span>イノチAI</span>
    </div>
    <h1>人生の物語をえらぶ</h1>
    <a href="select.php">エンディングノートをひらく</a>
  </header>
  <main>
    <p>エンディングノートに残したい物語を、えらんでください。</p>

    <!-- ステップ1：ここに、物語とボタンを並べる -->
 <?php foreach ($stories as $id => $story): ?>
     <article>
        <p class="day"><?= h($story['day']) ?></p>
        <h2><?= h($story['title']) ?></h2>
        <p><?= h($story['body']) ?></p>

        <?php if (in_array($id, $in_book)): ?>
          <p class="done">残しました</p>
        <?php else: ?>
          <form action="insert.php" method="post">
            <input type="hidden" name="story_id" value="<?= h($id) ?>">
            <button type="submit">残す</button>
          </form>
        <?php endif; ?>
      </article>
    <?php endforeach; ?>


    <p class="note">架空の人物、田中雪子さんの物語です。</p>
  </main>
</body>
</html>
