-- Crear la base de datos
CREATE DATABASE Salones;
drop database Salones;
USE Salones;

-- Tabla principal de salones
CREATE TABLE salon (
    id_salon INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    telefono CHAR(20) NOT NULL,
    direccion VARCHAR(200) NOT NULL,
    descripcion TEXT NOT NULL,
    latitud DECIMAL(10,8) NOT NULL,
    longitud DECIMAL(11,8) NOT NULL,
    estado TINYINT(1) NOT NULL DEFAULT 1
);

-- Tabla de fotos
CREATE TABLE foto (
    id_foto INT AUTO_INCREMENT PRIMARY KEY,
    id_salon INT NOT NULL,
    url_foto VARCHAR(255) NOT NULL,
    FOREIGN KEY (id_salon) REFERENCES salon(id_salon) ON DELETE CASCADE
);

-- Tabla de calificaciones
CREATE TABLE calificacion (
    id_calificacion INT AUTO_INCREMENT PRIMARY KEY,
    id_salon INT NOT NULL,
    nombreUsuario VARCHAR(100) NOT NULL,
    comentario TEXT NOT NULL,
    estrellas INT CHECK(estrellas BETWEEN 1 AND 5),
    fechaRegistro DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_salon) REFERENCES salon(id_salon) ON DELETE CASCADE
);

-- Tabla de administradores
CREATE TABLE administrador (
    id_adm INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    clave VARCHAR(255) NOT NULL
);

INSERT INTO salon (id_salon, nombre, telefono, direccion, descripcion, latitud, longitud, estado)
VALUES
(1, 'Hakuna Matata', '70693245', 'Av. Cívica n 55, El Alto', 'Un espacio temático lleno de aventuras, con juegos interactivos.', -16.51912540, -68.15691520, 1),

(2, 'Zootopia', '75845848', 'Zn. Cosmos 79, C. Pachuni, El Alto', 'Salón inspirado en el mundo de Zootopia y con decoración colorida.', -16.53114870, -68.21845940, 1),

(3, 'Merlín', '65567153', 'Zn. Elizardo, C. Alejandro Perez', 'Un salón mágico que transporta a los niños a un mundo de fantasía con efectos especiales', -16.53447560, -68.18448040, 1),

(4, 'Estrellita', '78451296', 'Carr. Ladislao Cabrera en la c. 137', 'La mejor opción para celebraciones y fiestas infantiles inolvidables.', -16.52630760, -68.18097140, 1),

(5, 'El jardin de mis sueños', '70134384', 'Plan 96 Calle Roma N, 14, El Alto', 'Un espacio mágico lleno de juegos y risas, el mejor lugar para su cumpleaños.', -16.52314580, -68.21219430, 1),

(6, 'Rayito de luz', '70165558', 'FQHQ+MG8, El Alto', 'Salón temático y vibrante; el escenario perfecto para crear su aventura soñada.', -16.52083170, -68.21116360, 1),

(7, 'Rinconcito feliz', '61246696', 'FRHW+6M3, C. 14-A C. Satélite', '¡Es un lugar mágico y lleno de alegría! Este salón infantil es un espacio vibrante y colorido, ideal para que los niños celebren fiestas y cumpleaños.', -16.52197600, -68.15333350, 1),

(8, 'El Edén de los niños', '79138036', 'Rondonia El alto', 'Un mundo de fantasía a escala, lleno de colores vivos y juegos. El escenario perfecto para cumpleaños alegres e inolvidables', -16.49439454, -68.21066323, 1),

(9, 'dulce encanto', '77781023', 'Calle D, El Alto', 'Fábrica de sonrisas y sueños. El lugar ideal en El Alto para que los niños vivan fiestas épicas llenas de juegos y color', -16.53292500, -68.19137900, 1),

(10, 'Pequeño Gigante', '71261237', 'C. 6, El Alto', 'El salón donde los niños se sienten gigantes. Un espacio divertido y colorido en El Alto, perfecto para fiestas épicas', -16.53661910, -68.18770600, 1);


/*
INSERT INTO salon (nombre, telefono, direccion, descripcion, latitud, longitud) VALUES
('Hakuna Matata', '70693245', 'Av. Cívica n 55, El Alto','Un espacio temático lleno de aventuras, con juegos interactivos.',-16.5191254, -68.1569152),

('Zootopia', '75845848', 'Zn. Cosmos 79, C. Pachuni, El Alto','Salón inspirado en el mundo de Zootopia y con decoración colorida.', 
 -16.5311487, -68.2184594),

('Merlín', '65567153', 'Zn. Elizardo, C. Alejandro Perez','Un salón mágico que transporta a los niños a un mundo de fantasía con efectos especiales',-16.5344756, -68.1844804);
*/
INSERT INTO foto (id_foto, id_salon, url_foto)
VALUES
(1, 1, 'salon1.jpg'),
(2, 2, 'salon2.jpg'),
(3, 3, 'salon3.jpg'),
(4, 4, 'salon4.jpg'),
(5, 5, 'salon5.jpg'),
(6, 6, 'salon6.jpg'),
(7, 7, 'salon7.png'),
(8, 8, 'salon8.jpg'),
(9, 9, 'salon9.jpg'),
(10, 10, 'salon10.jpg');
select * from foto;
-- UPDATE foto SET url_foto = 'salon.jpg' WHERE id_salon=3;

-- UPDATE salon SET descripcion = 'Un espacio temático lleno de aventuras, con juegos interactivos.' WHERE id_salon=1;
-- update salon set descripcion= 'Salón inspirado en el mundo de Zootopia y con decoración colorida.' WHERE id_salon=2;
-- update salon set descripcion= 'Un salón mágico que transporta a los niños a un mundo de fantasía con efectos especiales' WHERE id_salon=3;
select * from calificacion;