-- Restore Holistic Remedies – Database Schema
-- Run once: mysql -u root -p < schema.sql

CREATE DATABASE IF NOT EXISTS restore_holistic CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE restore_holistic;

CREATE TABLE IF NOT EXISTS products (
  id                    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title                 VARCHAR(255)  NOT NULL,
  subtitle              VARCHAR(255)  DEFAULT NULL,
  description           TEXT          DEFAULT NULL,
  price                 DECIMAL(10,2) NOT NULL,
  image_url             TEXT          DEFAULT NULL,
  cloudinary_public_id  VARCHAR(255)  DEFAULT NULL,
  button_text           VARCHAR(100)  DEFAULT 'Learn More',
  button_link           TEXT          DEFAULT NULL,
  downloadable          TINYINT(1)    NOT NULL DEFAULT 0,
  status                ENUM('published','draft') NOT NULL DEFAULT 'draft',
  position              INT           NOT NULL DEFAULT 0,
  created_at            TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
  updated_at            TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_status_position (status, position)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample seed data
INSERT INTO products (title, subtitle, description, price, button_text, button_link, downloadable, status, position) VALUES
('Master Herbalist: The Beginner''s Class (Standard)', 'Grab a spot in my exclusive webinar! Limited spots available.', 'Join this exclusive webinar and learn the core principles of herbalism from the ground up. You will walk away with practical skills you can use immediately for your family.', 87.00, 'Claim Your Spot', 'https://example.com/webinar', 0, 'published', 1),
('Get the Herbal Blueprint', 'Learn the 7 healing tinctures every family should have — no pharmacy needed. Instant download.', 'This comprehensive digital guide walks you step-by-step through preparing seven essential healing tinctures at home using common herbs. No prior experience needed.', 9.99, 'Buy the eBook- $9.99', 'https://example.com/blueprint', 1, 'published', 2),
('Backyard Herbal Apothecary Guide', 'UPDATED & EXPANDED (23 Herbs!)', 'Discover 23 powerful medicinal herbs you can grow in your own backyard. Now updated with new recipes, expanded dosing information, and full-color herb profiles.', 5.00, 'Get My Guide', 'https://example.com/apothecary', 1, 'published', 3),
('God''s Healing Garden', 'Paperback Available for Purchase on Amazon', 'A beautifully illustrated paperback exploring God''s design for natural healing through plants and herbs. A meaningful gift for any family interested in holistic wellness.', 19.99, 'Get Your Copy Here', 'https://amazon.com', 0, 'published', 4);