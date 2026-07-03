CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE النقابيين (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE المنظمات (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE الفعاليات (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE users_النقابيين (
  user_id INT NOT NULL,
  النقابيين_id INT NOT NULL,
  PRIMARY KEY (user_id, النقابيين_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (النقابيين_id) REFERENCES النقابيين(id)
);

CREATE TABLE users_المنظمات (
  user_id INT NOT NULL,
  المنظمات_id INT NOT NULL,
  PRIMARY KEY (user_id, المنظمات_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (المنظمات_id) REFERENCES المنظمات(id)
);

CREATE TABLE users_الفعاليات (
  user_id INT NOT NULL,
  الفعاليات_id INT NOT NULL,
  PRIMARY KEY (user_id, الفعاليات_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (الفعاليات_id) REFERENCES الفعاليات(id)
);

INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO النقابيين (name, description) VALUES
('نقابي 1', 'وصف نقابي 1'),
('نقابي 2', 'وصف نقابي 2');

INSERT INTO المنظمات (name, description) VALUES
('منظمة 1', 'وصف منظمة 1'),
('منظمة 2', 'وصف منظمة 2');

INSERT INTO الفعاليات (name, description) VALUES
('فعالية 1', 'وصف فعالية 1'),
('فعالية 2', 'وصف فعالية 2');