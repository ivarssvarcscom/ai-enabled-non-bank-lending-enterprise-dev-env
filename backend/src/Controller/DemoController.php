<?php
namespace App\Controller;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
final class DemoController {
    #[Route('/', methods: ['GET'])]
    public function home(): Response {
        return new Response('<h1>Fintech development environment</h1><p>Generic infrastructure sandbox. No lending functionality.</p><a href="/health">Health check</a>');
    }
    #[Route('/health', methods: ['GET'])]
    public function health(): JsonResponse {
        try {
            $db = new \PDO('pgsql:host=postgres;dbname=demo', 'developer', 'development', [\PDO::ATTR_TIMEOUT => 2]);
            $db->query('SELECT 1');
            return new JsonResponse(['application'=>'ok','database'=>'ok']);
        } catch (\Throwable) { return new JsonResponse(['application'=>'ok','database'=>'unavailable'], 503); }
    }
}
