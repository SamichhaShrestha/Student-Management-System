

CREATE TABLE IF NOT EXISTS users (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(200) NOT NULL,
    course VARCHAR(250) NOT NULL,
    profile_picture VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'user'
);

INSERT INTO users (full_name, email, password, phone, course, profile_picture, role) VALUES (
    'Admin User',
    'admin@example.com',
    '$2y$10$examplehashforadminpassword', 
    '0000000000',
    'Administration',
    'admin.jpg',
    'admin'
);
