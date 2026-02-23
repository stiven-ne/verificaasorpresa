CREATE TABLE Fornitori (
    fid INT PRIMARY KEY,
    fnome VARCHAR(100),
    indirizzo VARCHAR(255)
);

CREATE TABLE Pezzi (
    pid INT PRIMARY KEY,
    pnome VARCHAR(100),
    colore VARCHAR(50)
);

CREATE TABLE Catalogo (
    fid INT,
    pid INT,
    costo DECIMAL(10,2),
    PRIMARY KEY (fid, pid),
    FOREIGN KEY (fid) REFERENCES Fornitori(fid),
    FOREIGN KEY (pid) REFERENCES Pezzi(pid)
);

INSERT INTO Fornitori VALUES
(1,'Acme','Roma'),
(2,'Beta','Milano'),
(3,'Gamma','Torino');

INSERT INTO Pezzi VALUES
(1,'Bullone','Rosso'),
(2,'Vite','Verde'),
(3,'Dado','Rosso');

INSERT INTO Catalogo VALUES
(1,1,10),
(1,2,20),
(2,1,15),
(3,3,30);