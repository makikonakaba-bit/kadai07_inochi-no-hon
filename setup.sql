-- phpMyAdminで左の gs_db_class を選び、「SQL」タブに貼って1回だけ実行します
-- 前の見本で book_items を作っていたら、いったん消して作りなおします
DROP TABLE IF EXISTS book_items;

CREATE TABLE book_items (
  id       INT AUTO_INCREMENT PRIMARY KEY,  -- 番号（自動で増える）
  book_id  VARCHAR(64) NOT NULL,            -- だれの本か
  story_id VARCHAR(64) NOT NULL,            -- どの物語か
  date     DATETIME NOT NULL,               -- 本に入れた日時
  UNIQUE (book_id, story_id)                -- 同じ本に、同じ物語は2回入らない
);
