API Slim Framework verifica sorpresa

Installazione:

composer install

Avvio:

php -S localhost:8080 -t public

Endpoints:

GET /pezzi/esistono
GET /fornitori/tutti-pezzi
GET /fornitori/pezzi-rossi
GET /pezzi/acme
GET /fornitori/prezzo-superiore-media
GET /fornitori/prezzo-massimo/{pid}
GET /fornitori/solo-rossi
GET /fornitori/rosso-verde
GET /fornitori/rosso-o-verde
GET /pezzi/almeno-2-fornitori