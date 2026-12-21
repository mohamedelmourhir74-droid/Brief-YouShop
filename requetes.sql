CREATE DATABASE shopmanager CHARACTER SET utf8mb4;
use shopmanager;


CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(225) UNIQUE NOT NULL,
    description VARCHAR(250)
);

CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(225) UNIQUE NOT NULL,
    description VARCHAR(250),
    quantite INT NOT NULL,
    prix DECIMAL(10,2),
    image VARCHAR(1000),
    categorie_id INT NOT NULL,
    CONSTRAINT chk_quantite_positif CHECK (quantite >= 0),
    CONSTRAINT chk_prix_positif CHECK (prix > 0),
    FOREIGN KEY (categorie_id) REFERENCES categories(id)
);

CREATE TABLE tags (
    INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(225) UNIQUE NOT NULL,
);

CREATE TABLE associe (
    produit_id INT NOT NULL,
    tag_id INT NOT NULL,
    FOREIGN KEY (produit_id) REFERENCES produits(id),
    FOREIGN KEY (tag_id) REFERENCES tags(id)
);

ALTER TABLE associe
ADD CONSTRAINT unique_produit_tag UNIQUE (produit_id, tag_id);

-- insertion des donneés 

INSERT INTO categories (id, nom, description) VALUES
(1, 'Informatique', 'Ordinateurs et accessoires'),
(2, 'Téléphonie', 'Smartphones et accessoires'),
(3, 'Électroménager', 'Appareils pour la maison');


INSERT INTO produits (id, nom, description, quantite, prix, image, categorie_id) VALUES
(1, 'Ordinateur portable', 'PC 15 pouces, 8 Go de RAM, SSD 256 Go', 10, 5499.00, 'images/pc-portable.jpg', 1),
(2, 'Smartphone', 'Écran 6,5 pouces, 128 Go', 25, 2199.00, 'images/smartphone.jpg', 2),
(3, 'Mixeur', 'Mixeur 600 W avec bol en verre', 0, 349.50, 'images/mixeur.jpg', 3);


INSERT INTO tags (id, nom) VALUES
(1, 'Nouveau'),
(2, 'Promotion'),
(3, 'Populaire');


INSERT INTO associe (produit_id, tag_id) VALUES
(1, 1),
(2, 3),
(3, 2);


