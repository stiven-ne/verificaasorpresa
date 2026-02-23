<?php
function getConnection() {
    try {
        $dbPath = '/tmp/verificaasorpresa.db';
        $db = new PDO(
            "sqlite:" . $dbPath,
            null,
            null,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
        
        // Disabilita i foreign key temporaneamente per la creazione
        $db->exec("PRAGMA foreign_keys = OFF");
        
        // Crea le tabelle se non esistono
        $db->exec("
            CREATE TABLE IF NOT EXISTS Fornitori (
                fid INTEGER PRIMARY KEY,
                fnome TEXT,
                indirizzo TEXT
            );
            
            CREATE TABLE IF NOT EXISTS Pezzi (
                pid INTEGER PRIMARY KEY,
                pnome TEXT,
                colore TEXT
            );
            
            CREATE TABLE IF NOT EXISTS Catalogo (
                fid INTEGER,
                pid INTEGER,
                costo REAL,
                PRIMARY KEY (fid, pid),
                FOREIGN KEY (fid) REFERENCES Fornitori(fid),
                FOREIGN KEY (pid) REFERENCES Pezzi(pid)
            );
        ");
        
        // Riabilita i foreign key
        $db->exec("PRAGMA foreign_keys = ON");
        
        // Inserisci dati di test se non esistono
        $check = $db->query("SELECT COUNT(*) as count FROM Fornitori");
        if ($check->fetch()['count'] == 0) {
            $db->exec("
                INSERT INTO Fornitori VALUES
                (1,'Acme','Roma'),
                (2,'Beta','Milano'),
                (3,'Gamma','Torino');
                
                INSERT INTO Pezzi VALUES
                (1,'Bullone','Rosso'),
                (2,'Vite','Verde'),
                (3,'Dado','Rosso');
                
                INSERT INTO Catalogo VALUES
                (1,1,10.50),
                (1,2,5.00),
                (2,1,9.50),
                (2,3,12.00),
                (3,2,4.75),
                (3,3,11.00);
            ");
        }
        
        return $db;
    } catch (PDOException $e) {
        die("Connessione fallita: " . $e->getMessage());
    }
}