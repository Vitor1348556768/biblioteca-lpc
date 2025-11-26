CREATE DATABASE IF NOT EXISTS biblioteca CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE biblioteca;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS livros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    autor VARCHAR(255) NOT NULL,
    categoria_id INT NOT NULL,
    descricao TEXT,
    ano INT,
    idioma VARCHAR(50),
    capa_url VARCHAR(255),
    arquivo_pdf VARCHAR(255),
    arquivo_txt VARCHAR(255),
    conteudo_html MEDIUMTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

CREATE TABLE IF NOT EXISTS favoritos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    livro_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_fav (user_id, livro_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (livro_id) REFERENCES livros(id) ON DELETE CASCADE
);

INSERT INTO categorias (nome) VALUES
('Romance'),
('Ficção Científica'),
('Fantasia'),
('Terror'),
('Tecnologia'),
('História'),
('Filosofia / Autoajuda'),
('Poesia');

INSERT INTO livros (titulo, autor, categoria_id, ano, idioma) VALUES
('Dom Casmurro', 'Machado de Assis', 1, 1899, 'Português'),
('Memórias Póstumas de Brás Cubas', 'Machado de Assis', 1, 1881, 'Português'),
('O Primo Basílio', 'Eça de Queirós', 1, 1878, 'Português'),
('Senhora', 'José de Alencar', 1, 1875, 'Português'),
('Iracema', 'José de Alencar', 1, 1865, 'Português'),
('A Máquina do Tempo', 'H. G. Wells', 2, 1895, 'Inglês'),
('A Guerra dos Mundos', 'H. G. Wells', 2, 1898, 'Inglês'),
('Frankenstein', 'Mary Shelley', 2, 1818, 'Inglês'),
('Vinte Mil Léguas Submarinas', 'Júlio Verne', 2, 1870, 'Francês'),
('Da Terra à Lua', 'Júlio Verne', 2, 1865, 'Francês'),
('Alice no País das Maravilhas', 'Lewis Carroll', 3, 1865, 'Inglês'),
('O Maravilhoso Mágico de Oz', 'L. Frank Baum', 3, 1900, 'Inglês'),
('As Aventuras de Pinóquio', 'Carlo Collodi', 3, 1883, 'Italiano'),
('Peter Pan', 'J. M. Barrie', 3, 1911, 'Inglês'),
('As Viagens de Gulliver', 'Jonathan Swift', 3, 1726, 'Inglês'),
('Drácula', 'Bram Stoker', 4, 1897, 'Inglês'),
('O Médico e o Monstro', 'Robert Louis Stevenson', 4, 1886, 'Inglês'),
('Contos de Imaginação e Mistério', 'Edgar Allan Poe', 4, 1908, 'Inglês'),
('O Chamado de Cthulhu', 'H. P. Lovecraft', 4, 1928, 'Inglês'),
('O Rei de Amarelo', 'Robert W. Chambers', 4, 1895, 'Inglês'),
('Think Python', 'Allen B. Downey', 5, 2012, 'Inglês'),
('Dive Into Python 3', 'Mark Pilgrim', 5, 2009, 'Inglês'),
('Pro Git', 'Scott Chacon e Ben Straub', 5, 2014, 'Inglês'),
('Eloquent JavaScript', 'Marijn Haverbeke', 5, 2018, 'Inglês'),
('Automate the Boring Stuff with Python', 'Al Sweigart', 5, 2015, 'Inglês'),
('A Arte da Guerra', 'Sun Tzu', 6, -500, 'Chinês'),
('Comentários sobre a Guerra Gálica', 'Júlio César', 6, -50, 'Latim'),
('A República', 'Platão', 6, -380, 'Grego'),
('O Príncipe', 'Nicolau Maquiavel', 6, 1532, 'Italiano'),
('Discursos sobre a Primeira Década de Tito Lívio', 'Nicolau Maquiavel', 6, 1531, 'Italiano'),
('Assim Falou Zaratustra', 'Friedrich Nietzsche', 7, 1883, 'Alemão'),
('Meditações', 'Marco Aurélio', 7, 180, 'Grego'),
('Walden', 'Henry David Thoreau', 7, 1854, 'Inglês'),
('Ética', 'Baruch Spinoza', 7, 1677, 'Latim'),
('Além do Bem e do Mal', 'Friedrich Nietzsche', 7, 1886, 'Alemão'),
('Os Lusíadas', 'Luís de Camões', 8, 1572, 'Português'),
('Leaves of Grass', 'Walt Whitman', 8, 1855, 'Inglês'),
('The Raven and Other Poems', 'Edgar Allan Poe', 8, 1845, 'Inglês'),
('Sonnets from the Portuguese', 'Elizabeth Barrett Browning', 8, 1850, 'Inglês'),
('Rubáiyát', 'Omar Khayyám', 8, 1859, 'Persa/Traduções');
