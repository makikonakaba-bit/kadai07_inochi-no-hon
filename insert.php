<?php
  require_once 'functions.php';
  require_once 'stories.php';

  // 1. 送られてきた物語の番号を受け取る
  // $_POST['story_id'] を $story_id に入れる
$story_id = $_POST['story_id'];

  // 2. DB接続
  // db_conn() を使う
$pdo = db_conn();

  // 3. SQL文の準備
  // INSERT IGNORE INTO book_items(book_id, story_id, date) VALUES(:book_id, :story_id, now())
$stmt = $pdo->prepare('INSERT IGNORE INTO book_items(book_id, story_id, date) VALUES(:book_id, :story_id, now())');

  // 4. bind変数の設定（2つ）
$stmt->bindValue(':book_id', $book_id, PDO::PARAM_STR);
$stmt->bindValue(':story_id', $story_id, PDO::PARAM_STR);

  // 5. SQL実行
$status = $stmt->execute();

  // 6. 実行結果の確認
  // 成功 → index.php にもどる
  // 失敗 → エラーメッセージを表示して exit
if ($status === false) {
  $error = $stmt->errorInfo();
  exit('SQLError:' . print_r($error, true));
} else {
  header('Location: index.php');
  exit();
}

