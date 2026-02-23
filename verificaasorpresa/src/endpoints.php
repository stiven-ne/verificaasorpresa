<?php
// src/endpoints.php

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

require_once __DIR__ . '/db.php';

return function($app) {

    // Endpoint 1
    $app->get('/pezzi/esistono', function(Request $request, Response $response) {
        $db = getConnection();
        $sql = "SELECT DISTINCT pnome FROM Pezzi WHERE pid IN (SELECT pid FROM Catalogo)";
        $data = $db->query($sql)->fetchAll();
        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type', 'application/json');
    });

    // Endpoint 2
    $app->get('/fornitori/tutti-pezzi', function(Request $request, Response $response) {
        $db = getConnection();
        $sql = "SELECT fnome FROM Fornitori F WHERE NOT EXISTS (
                    SELECT pid FROM Pezzi
                    WHERE NOT EXISTS (
                        SELECT * FROM Catalogo C WHERE C.pid=Pezzi.pid AND C.fid=F.fid
                    )
                )";
        $data = $db->query($sql)->fetchAll();
        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type','application/json');
    });

    // Endpoint 3
    $app->get('/fornitori/pezzi-rossi', function(Request $request, Response $response){
        $db = getConnection();
        $sql = "SELECT fnome FROM Fornitori F
                WHERE NOT EXISTS (
                    SELECT pid FROM Pezzi WHERE colore='Rosso'
                    AND NOT EXISTS (
                        SELECT * FROM Catalogo C WHERE C.pid=Pezzi.pid AND C.fid=F.fid
                    )
                )";
        $data = $db->query($sql)->fetchAll();
        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type','application/json');
    });

    // Endpoint 4
    $app->get('/pezzi/acme', function(Request $request, Response $response){
        $db = getConnection();
        $sql = "SELECT pnome FROM Pezzi P
                WHERE pid IN (
                    SELECT pid FROM Catalogo JOIN Fornitori USING(fid) WHERE fnome='Acme'
                )
                AND pid NOT IN (
                    SELECT pid FROM Catalogo JOIN Fornitori USING(fid) WHERE fnome<>'Acme'
                )";
        $data = $db->query($sql)->fetchAll();
        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type','application/json');
    });

    // Endpoint 5
    $app->get('/fornitori/prezzo-superiore-media', function(Request $request, Response $response){
        $db = getConnection();
        $sql = "SELECT fid FROM Catalogo C
                WHERE costo > (SELECT AVG(costo) FROM Catalogo WHERE pid=C.pid)";
        $data = $db->query($sql)->fetchAll();
        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type','application/json');
    });

    // Endpoint 6
    $app->get('/fornitori/prezzo-massimo/{pid}', function(Request $request, Response $response, $args){
        $pid = $args['pid'];
        $db = getConnection();
        $sql = "SELECT fnome FROM Fornitori JOIN Catalogo USING(fid)
                WHERE pid=:pid AND costo=(SELECT MAX(costo) FROM Catalogo WHERE pid=:pid)";
        $stmt = $db->prepare($sql);
        $stmt->execute(['pid'=>$pid]);
        $data = $stmt->fetchAll();
        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type','application/json');
    });

    // Endpoint 7
    $app->get('/fornitori/solo-rossi', function(Request $request, Response $response){
        $db = getConnection();
        $sql = "SELECT fid FROM Fornitori
                WHERE NOT EXISTS (
                    SELECT * FROM Catalogo JOIN Pezzi USING(pid)
                    WHERE fid=Fornitori.fid AND colore<>'Rosso'
                )";
        $data = $db->query($sql)->fetchAll();
        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type','application/json');
    });

    // Endpoint 8
    $app->get('/fornitori/rosso-verde', function(Request $request, Response $response){
        $db = getConnection();
        $sql = "SELECT fid FROM Catalogo C1 JOIN Pezzi P1 USING(pid)
                WHERE colore='Rosso'
                AND EXISTS (
                    SELECT * FROM Catalogo C2 JOIN Pezzi P2 USING(pid)
                    WHERE C2.fid=C1.fid AND colore='Verde'
                )";
        $data = $db->query($sql)->fetchAll();
        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type','application/json');
    });

    // Endpoint 9
    $app->get('/fornitori/rosso-o-verde', function(Request $request, Response $response){
        $db = getConnection();
        $sql = "SELECT DISTINCT fid FROM Catalogo JOIN Pezzi USING(pid) WHERE colore IN ('Rosso','Verde')";
        $data = $db->query($sql)->fetchAll();
        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type','application/json');
    });

    // Endpoint 10
    $app->get('/pezzi/almeno-2-fornitori', function(Request $request, Response $response){
        $db = getConnection();
        $sql = "SELECT pid FROM Catalogo GROUP BY pid HAVING COUNT(fid)>=2";
        $data = $db->query($sql)->fetchAll();
        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type','application/json');
    });

};