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
    ('root', '$2y$12$Y7TEFRJ5bHnzDaA2UO8DBOKz6pPoUjvdpg/tlVB63a0a2kRnaMflC', 1, NULL), -- password
    ('legotatsu1985', '$2y$12$ZLC9iAJT9k8TUst6Gh1C5OAxGqi07iYavXaAZCSQ5W.35J5hNcu1a', 2, 633326); -- fn2187