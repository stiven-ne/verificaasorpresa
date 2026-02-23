<?php
use PHPUnit\Framework\TestCase;
use Slim\Factory\AppFactory;
use Slim\Psr7\Factory\ServerRequestFactory;

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/endpoints.php';

class EndpointsTest extends TestCase
{
    protected $app;

    protected function setUp(): void
    {
        $this->app = AppFactory::create();
        $this->app->addBodyParsingMiddleware();
        // Includo gli endpoint dal file separato
        (require __DIR__ . '/../src/endpoints.php')($this->app);
    }

    // Funzione helper per fare una GET
    private function get($uri)
    {
        $request = (new ServerRequestFactory())->createServerRequest('GET', $uri);
        $response = $this->app->handle($request);
        $body = (string)$response->getBody();
        return ['status' => $response->getStatusCode(), 'body' => $body];
    }

    public function testPezziEsistono()
    {
        $res = $this->get('/pezzi/esistono');
        $this->assertEquals(200, $res['status']);
        $data = json_decode($res['body'], true);
        $this->assertIsArray($data);
    }

    public function testFornitoriTuttiPezzi()
    {
        $res = $this->get('/fornitori/tutti-pezzi');
        $this->assertEquals(200, $res['status']);
        $data = json_decode($res['body'], true);
        $this->assertIsArray($data);
    }

    public function testFornitoriPezziRossi()
    {
        $res = $this->get('/fornitori/pezzi-rossi');
        $this->assertEquals(200, $res['status']);
    }

    public function testPezziAcme()
    {
        $res = $this->get('/pezzi/acme');
        $this->assertEquals(200, $res['status']);
    }

    public function testPrezzoSuperioreMedia()
    {
        $res = $this->get('/fornitori/prezzo-superiore-media');
        $this->assertEquals(200, $res['status']);
    }

    public function testPrezzoMassimo()
    {
        $res = $this->get('/fornitori/prezzo-massimo/1'); // esempio pid=1
        $this->assertEquals(200, $res['status']);
    }

    public function testSoloRossi()
    {
        $res = $this->get('/fornitori/solo-rossi');
        $this->assertEquals(200, $res['status']);
    }

    public function testRossoVerde()
    {
        $res = $this->get('/fornitori/rosso-verde');
        $this->assertEquals(200, $res['status']);
    }

    public function testRossoOVerde()
    {
        $res = $this->get('/fornitori/rosso-o-verde');
        $this->assertEquals(200, $res['status']);
    }

    public function testAlmeno2Fornitori()
    {
        $res = $this->get('/pezzi/almeno-2-fornitori');
        $this->assertEquals(200, $res['status']);
        $data = json_decode($res['body'], true);
        $this->assertIsArray($data);
    }
}