
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    category_id INT NOT NULL,
    status ENUM('published', 'draft') NOT NULL DEFAULT 'published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

INSERT INTO categories (name) VALUES
('Historical Places'),
('Coastal Destinations');

INSERT INTO posts (title, content, category_id, status) VALUES
('The Pyramids of Giza', 'The Pyramids of Giza are among the most famous monuments in the world. They were built thousands of years ago as royal tombs and remain an important symbol of ancient Egyptian civilization.', 1, 'published'),
('The Egyptian Museum', 'The Egyptian Museum in Cairo displays a large collection of ancient Egyptian objects. Visitors can learn about the history, art, and daily life of ancient Egypt.', 1, 'published'),
('Sharm El Sheikh', 'Sharm El Sheikh is a resort city on the Red Sea. It is known for its beaches, clear water, coral reefs, and opportunities to enjoy the sea.', 2, 'published'),
('Hurghada', 'Hurghada is a popular Red Sea destination. Visitors come to enjoy its beaches, warm weather, and marine life.', 2, 'published');
