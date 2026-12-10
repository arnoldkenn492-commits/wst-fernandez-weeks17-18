-- Week 18 portable normalized schema for Obsidian Desk & Tech Studio (Arnold Kenn Fernandez)
CREATE TABLE IF NOT EXISTS w18_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS w18_entries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    title VARCHAR(140) NOT NULL,
    status VARCHAR(40) NOT NULL,
    CONSTRAINT fk_w18_cat FOREIGN KEY (category_id) REFERENCES w18_categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO w18_categories (id, name) VALUES
(1, 'Mechanical Keyboards'),
(2, 'Studio Lighting'),
(3, 'Aluminum Hubs'),
(4, 'Desk Surfaces');

INSERT IGNORE INTO w18_entries (id, category_id, title, status) VALUES
(1, 1, 'Monolith 75 Matte Black Keyboard', 'In Stock'),
(2, 1, 'Slate Silent Tactile Switch Set', 'In Stock'),
(3, 2, 'Noir Asymmetric Monitor Light Bar', 'In Stock'),
(4, 2, 'Graphite Articulated Desk Task Lamp', 'Low Stock'),
(5, 3, 'CarbonDock 7-in-1 Aluminum USB-C Hub', 'In Stock'),
(6, 3, 'SlateLink Dual NVMe Enclosure', 'In Stock'),
(7, 4, 'Obsidian Felt & Leather Desk Mat', 'In Stock'),
(8, 4, 'Stealth Dual-Tier Steel Monitor Riser', 'Low Stock');
