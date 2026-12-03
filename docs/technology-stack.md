# Technology stack
Default: PHP 8.4, Symfony 7.4, FrankenPHP, PostgreSQL 17.

Optional profiles: cache (Valkey), messaging (RabbitMQ), ai (Ollama), integration (Mailpit, WireMock), observability (Grafana LGTM), identity (Keycloak), storage (SeaweedFS), frontend (plain Node.js demonstration).

Optional services are infrastructure only; no application integration is implied. Grafana receives no application telemetry until instrumentation is added. Analytics, pgvector, Vue, Xdebug and Swagger UI are deferred.
