USE servis_telefonash;

ALTER TABLE users
    ADD COLUMN role ENUM('client', 'admin') NOT NULL DEFAULT 'client';
