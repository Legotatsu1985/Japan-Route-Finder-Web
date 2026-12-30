-- ユーザーテーブル
create table users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    user_type_id INT NOT NULL,
    simbrief_id VARCHAR(255),
    FOREIGN KEY (user_type_id) REFERENCES user_types(id)
);

-- 仮のユーザーデータ
insert into users (username, password, user_type_id, simbrief_id) values
    ('root', 'password', 1, NULL),
    ('legotatsu1985', 'fn2187', 2, 633326);