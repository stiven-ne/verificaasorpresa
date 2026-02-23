<?php

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../src/db.php';

use Slim\Factory\AppFactory;

$app = AppFactory::create();

$app->addBodyParsingMiddleware();

$app->get('/pezzi/esistono', function ($request, $response) {

    $db = getConnection();

    $sql = "
    SELECT DISTINCT pnome
    FROM Pezzi
    WHERE pid IN (
        SELECT pid FROM Catalogo
    )";

    $data = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

    $response->getBody()->write(json_encode($data));

    return $response->withHeader('Content-Type', 'application/json');

});


// QUERY 2
$app->get('/fornitori/tutti-pezzi', function ($request, $response) {

$sql="
SELECT fnome
FROM Fornitori F
WHERE NOT EXISTS (
    SELECT pid
    FROM Pezzi
    WHERE NOT EXISTS (
        SELECT *
        FROM Catalogo C
        WHERE C.pid = Pezzi.pid
        AND C.fid = F.fid
    )
)";

$db=getConnection();

$data=$db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$response->getBody()->write(json_encode($data));

return $response->withHeader('Content-Type','application/json');

});


// QUERY 3
$app->get('/fornitori/pezzi-rossi', function ($request,$response){

$sql="
SELECT fnome
FROM Fornitori F
WHERE NOT EXISTS (
SELECT pid
FROM Pezzi
WHERE colore='Rosso'
AND NOT EXISTS (
SELECT *
FROM Catalogo C
WHERE C.pid=Pezzi.pid
AND C.fid=F.fid
))";

$db=getConnection();

$data=$db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$response->getBody()->write(json_encode($data));

return $response->withHeader('Content-Type','application/json');

});


// QUERY 4
$app->get('/pezzi/acme', function ($request,$response){

$sql="
SELECT pnome
FROM Pezzi P
WHERE pid IN (
SELECT pid
FROM Catalogo
JOIN Fornitori USING(fid)
WHERE fnome='Acme'
)
AND pid NOT IN (
SELECT pid
FROM Catalogo
JOIN Fornitori USING(fid)
WHERE fnome<>'Acme'
)";

$db=getConnection();

$data=$db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$response->getBody()->write(json_encode($data));

return $response->withHeader('Content-Type','application/json');

});


// QUERY 5
$app->get('/fornitori/prezzo-superiore-media', function($request,$response){

$sql="
SELECT fid
FROM Catalogo C
WHERE costo>(
SELECT AVG(costo)
FROM Catalogo
WHERE pid=C.pid
)";

$db=getConnection();

$data=$db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$response->getBody()->write(json_encode($data));

return $response->withHeader('Content-Type','application/json');

});


// QUERY 6
$app->get('/fornitori/prezzo-massimo/{pid}', function($request,$response,$args){

$pid=$args['pid'];

$sql="
SELECT fnome
FROM Fornitori
JOIN Catalogo USING(fid)
WHERE pid=:pid
AND costo=(
SELECT MAX(costo)
FROM Catalogo
WHERE pid=:pid
)";

$db=getConnection();

$stmt=$db->prepare($sql);

$stmt->execute(['pid'=>$pid]);

$data=$stmt->fetchAll(PDO::FETCH_ASSOC);

$response->getBody()->write(json_encode($data));

return $response->withHeader('Content-Type','application/json');

});


// QUERY 7
$app->get('/fornitori/solo-rossi', function($request,$response){

$sql="
SELECT fid
FROM Fornitori
WHERE NOT EXISTS(
SELECT *
FROM Catalogo
JOIN Pezzi USING(pid)
WHERE fid=Fornitori.fid
AND colore<>'Rosso'
)";

$db=getConnection();

$data=$db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$response->getBody()->write(json_encode($data));

return $response->withHeader('Content-Type','application/json');

});


// QUERY 8
$app->get('/fornitori/rosso-verde', function($request,$response){

$sql="
SELECT fid
FROM Catalogo C1
JOIN Pezzi P1 USING(pid)
WHERE colore='Rosso'
AND EXISTS(
SELECT *
FROM Catalogo C2
JOIN Pezzi P2 USING(pid)
WHERE C2.fid=C1.fid
AND colore='Verde'
)";

$db=getConnection();

$data=$db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$response->getBody()->write(json_encode($data));

return $response->withHeader('Content-Type','application/json');

});


// QUERY 9
$app->get('/fornitori/rosso-o-verde', function($request,$response){

$sql="
SELECT DISTINCT fid
FROM Catalogo
JOIN Pezzi USING(pid)
WHERE colore IN ('Rosso','Verde')
";

$db=getConnection();

$data=$db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$response->getBody()->write(json_encode($data));

return $response->withHeader('Content-Type','application/json');

});


// QUERY 10
$app->get('/pezzi/almeno-2-fornitori', function($request,$response){

$sql="
SELECT pid
FROM Catalogo
GROUP BY pid
HAVING COUNT(fid)>=2
";

$db=getConnection();

$data=$db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$response->getBody()->write(json_encode($data));

return $response->withHeader('Content-Type','application/json');

});


$app->run();