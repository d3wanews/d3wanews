CREATE TABLE articles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  author VARCHAR(100) NOT NULL,
  publish_date DATE NOT NULL,
  section VARCHAR(100) NOT NULL,
  content TEXT NOT NULL,
  image VARCHAR(255)
);
