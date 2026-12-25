CREATE DATABASE IF NOT EXISTS discover_egypt;
USE discover_egypt;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    category_id INT NOT NULL,
    status ENUM('published','draft') DEFAULT 'published',
    image VARCHAR(255),
    gallery TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

INSERT INTO categories (name) VALUES
('Ancient Sites'),
('Nature and Beaches');

INSERT INTO posts (title, content, category_id, image, gallery, status) VALUES
('Pyramids of Giza', 'Discover the amazing Pyramids of Giza, the last surviving wonder of the ancient world.', 1, 'images/pyramids.jpg', 'images/giza.jpg, images/cairo.jpg', 'published'),
('Karnak Temple', 'Explore the historic Karnak Temple in Luxor, with its giant columns and ancient halls.', 1, 'images/temple.jpg', 'images/luxor.jpg, images/qena.jpg', 'published'),
('Dendera Temple', 'Visit the beautiful temple of Hathor in Dendera, famous for its painted ceilings.', 1, 'images/dendera.jpg', 'images/qena.jpg', 'published'),
('Abydos Temple', 'See the temple of Seti I in Abydos, one of the most complete temples in Egypt.', 1, 'images/sohag.jpg', 'images/sohag.jpg, images/minya.jpg', 'published'),
('Qaitbay Citadel', 'Walk around the Citadel of Qaitbay in Alexandria, built on the sea at the old lighthouse site.', 1, 'images/alexandria.jpg', 'images/alexandria.jpg, images/beheira.jpg', 'published'),
('Khan el-Khalili', 'Shop and take photos in the old bazaar of Khan el-Khalili in Islamic Cairo.', 1, 'images/cairo.jpg', 'images/cairo.jpg, images/giza.jpg', 'published'),
('Ras Mohammed', 'Discover the beautiful coral reefs of Ras Mohammed in South Sinai.', 2, 'images/reef.jpg', 'images/south-sinai.jpg', 'published'),
('White Desert', 'Explore the unique white rock formations of the White Desert near Farafra.', 2, 'images/desert.jpg', 'images/new-valley.jpg', 'published'),
('Siwa Oasis', 'Relax in the calm palm gardens and salt lakes of Siwa Oasis in the Western Desert.', 2, 'images/siwa.jpg', 'images/matrouh.jpg', 'published'),
('Hurghada', 'Spend the day at the marina and the beaches of Hurghada on the Red Sea.', 2, 'images/red-sea.jpg', 'images/south-sinai.jpg', 'published');
