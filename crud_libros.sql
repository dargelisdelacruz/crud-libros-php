
CREATE DATABASE crud_libros
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;


USE crud_libros;


CREATE TABLE libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    autor VARCHAR(150) NOT NULL,
    anio INT NOT NULL,
    genero VARCHAR(100) NOT NULL,
    editorial VARCHAR(150) NOT NULL,
    status TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO libros (titulo, autor, anio, genero, editorial, status) VALUES
('Enriquillo', 'Manuel de Jesús Galván', 1882, 'Novela histórica', 'Editora Nacional', 1),
('La Mañosa', 'Juan Bosch', 1936, 'Novela', 'Editora Alfa y Omega', 1),
('Hay un País en el Mundo', 'Pedro Mir', 1949, 'Poesía', 'Editora Taller', 1);