CREATE DATABASE IF NOT EXISTS wpoets_task CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE wpoets_task;

DROP TABLE IF EXISTS slides;
DROP TABLE IF EXISTS categories;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    icon VARCHAR(60) DEFAULT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE slides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    image VARCHAR(255) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO categories (name, icon, sort_order) VALUES
('Web Design',   'fa-pen-ruler',   1),
('Development',  'fa-code',        2),
('Marketing',    'fa-bullhorn',    3),
('Branding',     'fa-palette',     4);

INSERT INTO slides (category_id, title, description, image, sort_order) VALUES
(1, 'Pixel-perfect UI',      'Layouts crafted to match design systems with attention to spacing and rhythm.', 'https://picsum.photos/id/1015/800/800', 1),
(1, 'Responsive layouts',    'Fluid grids and breakpoints that feel right on every device.',                  'https://picsum.photos/id/1025/800/800', 2),
(1, 'Design systems',        'Reusable components and tokens so the product scales without losing voice.',    'https://picsum.photos/id/1035/800/800', 3),

(2, 'PHP & MySQL',           'Server-side work with clean schemas and prepared statements.',                   'https://picsum.photos/id/1043/800/800', 1),
(2, 'JavaScript & jQuery',   'Interactive front-ends with progressive enhancement in mind.',                   'https://picsum.photos/id/1050/800/800', 2),
(2, 'REST APIs',             'Predictable endpoints with proper status codes and validation.',                 'https://picsum.photos/id/1062/800/800', 3),

(3, 'SEO',                   'On-page fundamentals: metadata, structure, performance, accessibility.',         'https://picsum.photos/id/1074/800/800', 1),
(3, 'Content strategy',      'Editorial planning that connects search intent with brand voice.',               'https://picsum.photos/id/1080/800/800', 2),

(4, 'Logo & identity',       'Marks and systems that travel well across surfaces.',                            'https://picsum.photos/id/177/800/800',  1),
(4, 'Brand guidelines',      'Documentation teams actually use - tone, colour, typography, dos and donts.',     'https://picsum.photos/id/180/800/800',  2),
(4, 'Print collateral',      'Decks, brochures and stationery aligned to the digital story.',                  'https://picsum.photos/id/190/800/800',  3);
