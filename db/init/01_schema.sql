-- Схема базы данных «Геологический музей» (четыре сущности, подраздел 1.4)

CREATE TABLE exhibits (
    id           integer GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    title        varchar(200) NOT NULL,
    type         varchar(20)  NOT NULL
                 CHECK (type IN ('mineral', 'rock', 'fossil', 'meteorite')),
    description  text         NOT NULL,
    age_period   varchar(200),
    find_place   varchar(200),
    hall         varchar(100),
    -- пути к файлам задаются от корня сайта (каталог public), например uploads/models/amethyst.stl
    model_path   varchar(255),
    model_format varchar(3)
                 CHECK (model_format IN ('fbx', 'obj', 'stl', 'glb')),
    model_credit varchar(300),
    is_featured  boolean      NOT NULL DEFAULT false,
    created_at   timestamptz  NOT NULL DEFAULT now(),
    -- модель и её формат задаются вместе
    CHECK ((model_path IS NULL) = (model_format IS NULL))
);

-- Фотографии экспоната: у одного экспоната несколько фото, они листаются каруселью
CREATE TABLE exhibit_photos (
    id         integer GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    exhibit_id integer      NOT NULL REFERENCES exhibits (id) ON DELETE CASCADE,
    path       varchar(255) NOT NULL,
    caption    varchar(200),
    credit     varchar(300),
    sort_order integer      NOT NULL DEFAULT 0
);
CREATE INDEX exhibit_photos_exhibit_idx ON exhibit_photos (exhibit_id, sort_order);

CREATE TABLE ticket_types (
    id          integer GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name        varchar(100)  NOT NULL,
    price       numeric(8, 2) NOT NULL CHECK (price >= 0),
    description text,
    sort_order  integer       NOT NULL DEFAULT 0
);

CREATE TABLE news (
    id           integer GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    title        varchar(200) NOT NULL,
    body         text         NOT NULL,
    kind         varchar(10)  NOT NULL DEFAULT 'news'
                 CHECK (kind IN ('news', 'event')),
    published_at date         NOT NULL DEFAULT current_date
);

CREATE TABLE admins (
    id            integer GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    login         varchar(50)  NOT NULL UNIQUE,
    -- хеш от password_hash(), столбец длиной 255 по рекомендации документации PHP
    password_hash varchar(255) NOT NULL
);
