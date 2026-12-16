CREATE DATABASE IF NOT EXISTS sai_prateek_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sai_prateek_db;

CREATE TABLE IF NOT EXISTS contact_leads (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  mobile VARCHAR(20) NOT NULL,
  service VARCHAR(80) NOT NULL DEFAULT '',
  message TEXT NOT NULL,
  consent TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX contact_leads_created_at_index (created_at),
  INDEX contact_leads_email_index (email)
) ENGINE=InnoDB;
