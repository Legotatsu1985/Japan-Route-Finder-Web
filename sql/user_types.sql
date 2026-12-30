-- ユーザータイプマスタ
create table user_types (
    id INT NOT NULL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    privilege_level INT NOT NULL
);

insert into user_types (id, name, privilege_level) values
    (1, 'Admin', 100),
    (2, 'User', 10),
    (3, 'Guest', 1);