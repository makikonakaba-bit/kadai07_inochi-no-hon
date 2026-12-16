<?php
// エスケープ関数（XSS対策）：講義と同じ
function h($string) {
  return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// DB接続関数：3つのファイルで使うので、1か所にまとめた
function db_conn() {
  require 'config.php';
  try {
    return new PDO("mysql:dbname=$db_name;charset=utf8mb4;host=$db_host", $db_user, $db_pass);
  } catch (PDOException $e) {
    exit('DBに接続できませんでした。config.php を確かめてください。');
  }
}
