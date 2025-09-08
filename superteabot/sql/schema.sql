CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  telegram_id BIGINT NOT NULL UNIQUE,
  name VARCHAR(255),
  chat_id BIGINT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE user_filters (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  skills JSON DEFAULT NULL,
  location VARCHAR(255) DEFAULT NULL,
  min_reward DECIMAL(12,2) DEFAULT 0,
  max_reward DECIMAL(12,2) DEFAULT NULL,
  type ENUM('bounty','project','both') DEFAULT 'both',
  categories JSON DEFAULT NULL,
  urgency_only TINYINT(1) DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE listings (
  id BIGINT PRIMARY KEY,
  title VARCHAR(500) NOT NULL,
  sponsor VARCHAR(255),
  reward VARCHAR(255),
  reward_min DECIMAL(12,2) DEFAULT NULL,
  reward_max DECIMAL(12,2) DEFAULT NULL,
  deadline DATETIME DEFAULT NULL,
  url VARCHAR(1000),
  raw JSON,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  source_received_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  listing_id BIGINT NOT NULL,
  user_id INT NOT NULL,
  status ENUM('pending','sent','cancelled') DEFAULT 'pending',
  notify_after DATETIME NOT NULL,
  sent_at DATETIME DEFAULT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE INDEX idx_notify_after ON notifications(notify_after);
