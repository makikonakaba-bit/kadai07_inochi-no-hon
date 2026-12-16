<?php
// 【AIに作ってもらった部分】しずく（kadai05）から送られてきた物語を受け取る
// 物語の文章はデータベースに入れず、このブラウザを使っているあいだだけ預かる
session_start();

// 「見本にもどす」を押したとき
if (isset($_POST['reset'])) {
  unset($_SESSION['book']);
  header('Location: index.php');
  exit();
}

$data = json_decode($_POST['book'] ?? '', true);
if (!is_array($data) || !is_string($data['book_id'] ?? null) || $data['book_id'] === ''
    || !is_array($data['stories'] ?? null) || !is_array($data['notes'] ?? null)) {
  exit('物語を受け取れませんでした。しずくの画面から、もう一度送ってください。');
}

$stories = [];
foreach ($data['stories'] as $one) {
  $id = (string)($one['id'] ?? '');
  if ($id === '') continue;
  $stories[$id] = [
    'day'   => (string)($one['day'] ?? ''),
    'title' => (string)($one['title'] ?? ''),
    'body'  => (string)($one['body'] ?? ''),
  ];
}
$notes = [];
foreach ($data['notes'] as $one) {
  $notes[(string)($one['title'] ?? '')] = (string)($one['body'] ?? '');
}

session_regenerate_id(true);
$_SESSION['book'] = [
  'book_id' => substr(hash('sha256', $data['book_id']), 0, 32),   // 番号をそのままは残さない
  'name'    => (string)($data['name'] ?? ''),
  'notes'   => $notes,
  'stories' => $stories,
];
header('Location: index.php');
exit();
