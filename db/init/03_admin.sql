-- Администратор для входа в раздел управления (демонстрационная учётная запись).
-- Логин: admin, пароль: Museum2026! . Хранится только хеш пароля (bcrypt), созданный как password_hash().
-- В рабочем проекте пароль нужно сменить сразу после первого входа.
INSERT INTO admins (login, password_hash) VALUES
('admin', '$2y$12$DhRaPXOvjdkpoeBY8lUI9u7dpF3/jIWZ4jb/EM/gjjhLmnYLqMRMS');
