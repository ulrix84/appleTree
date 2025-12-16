create table apple
(
    id         int auto_increment
        primary key,
    color      varchar(255)                   not null,
    created_at varchar(255)                   null,
    fallen_at  varchar(255)                   null,
    status     varchar(255) default 'created' not null,
    size       float                          not null
);

