# AI-Enabled Non-Bank Lending Enterprise Development Environment

An open-source, enterprise-oriented local development environment for exploring the technological foundations of modern AI-enabled non-bank lending platforms.

Designed for fintech entrepreneurs, CTOs and in-house development teams exploring the establishment, modernisation or expansion of non-bank lending businesses. The environment combines application development, local AI inference, data persistence, messaging, identity management, integration testing and observability in a modular Docker Compose setup.

**Scope:** infrastructure and generic technology examples only. This is an initial development sandbox, not a lending application, production deployment or regulatory compliance solution. Optional services are available for independent experimentation; they are not yet integrated into a unified application.

## Included technologies

| Technology | Configured version / image tag | Purpose | Compose profile |
| --- | --- | --- | --- |
| PHP | 8.4 | Backend runtime | Default |
| Symfony | 7.4.* | Application framework | Default |
| FrankenPHP / Caddy | `1-php8.4` | Application server | Default |
| Composer | 2 | PHP dependency management | Default |
| PostgreSQL | `17-alpine` | Relational database | Default |
| Valkey | `8-alpine` | Cache and key-value storage | `cache` |
| RabbitMQ | `4-management` | Asynchronous messaging | `messaging` |
| Ollama | `latest` (configurable) | Local AI inference | `ai` |
| SeaweedFS | `latest` | S3-compatible object storage | `storage` |
| Keycloak | `26.4` | Identity and access management | `identity` |
| Node.js | `22-alpine` | Generic frontend sandbox | `frontend` |
| Mailpit | `latest` (configurable) | Email testing | `integration` |
| WireMock | `3.13.1` | External API simulation | `integration` |
| Grafana LGTM | `latest` (configurable) | Local observability stack | `observability` |
| Docker Compose | v2 required | Local service orchestration | All |
| GitHub Actions | Included workflow | Initial CI smoke testing | N/A |

Versions are taken from the initial configuration, not a claim that they are the latest releases. Floating tags and the absence of a committed Composer lockfile mean builds are not yet fully reproducible.

## Repository structure

```text
ai-enabled-non-bank-lending-enterprise-dev-env/
├── .github/workflows/ci.yml
├── .dockerignore
├── .env.example
├── .gitignore
├── compose.yaml
├── Dockerfile
├── backend/
│   ├── bin/console
│   ├── composer.json
│   ├── config/
│   │   ├── bundles.php
│   │   ├── packages/framework.yaml
│   │   ├── routes.yaml
│   │   └── services.yaml
│   ├── public/index.php
│   ├── src/
│   │   ├── Controller/DemoController.php
│   │   └── Kernel.php
│   └── tests/README.md
├── docker/
│   ├── caddy/Caddyfile
│   ├── php/start.sh
│   ├── postgres/README.md
│   ├── valkey/README.md
│   ├── rabbitmq/README.md
│   ├── seaweedfs/README.md
│   ├── keycloak/README.md
│   ├── ollama/README.md
│   ├── wiremock/mappings/demo.json
│   └── observability/README.md
├── frontend/
│   ├── package.json
│   └── server.mjs
├── examples/
│   ├── database/README.md
│   ├── messaging/README.md
│   ├── storage/README.md
│   ├── authentication/README.md
│   ├── ai/README.md
│   └── integration/README.md
├── scripts/
│   ├── setup.sh
│   ├── setup.ps1
│   └── smoke-test.sh
├── docs/
│   ├── getting-started.md
│   ├── technology-stack.md
│   ├── architecture.md
│   ├── troubleshooting.md
│   └── commercial-services.md
├── LICENSE
├── THIRD-PARTY-NOTICES.md
├── SECURITY.md
├── CONTRIBUTING.md
├── CHANGELOG.md
└── README.md
```

The root name above is the intended public repository name. The existing Compose file uses the project name `fintech-dev-environment`.

## Installation on Windows

### Prerequisites

- Windows with Docker Desktop configured for Linux containers (WSL 2 backend recommended).
- Git if cloning the repository.
- Internet access for the initial image, Composer dependency and optional AI model downloads.
- Available disk space and memory appropriate to the selected profiles. Start with the minimal setup on resource-constrained machines.

Review Docker Desktop licensing requirements for your organisation.

### 1. Prepare the repository

Clone using the repository URL shown by your Git hosting service, or extract the distribution archive. Open PowerShell in the repository root (the directory containing `compose.yaml`).

```powershell
docker version
docker compose version
docker compose config --quiet
```

Optionally create a local environment file to override the configurable image tags:

```powershell
Copy-Item .env.example .env
```

### 2. Start the minimal environment

```powershell
docker compose up -d --build
```

Alternatively, use the included PowerShell script:

```powershell
.\scripts\setup.ps1
```

If script execution is restricted, use the direct Docker Compose command above instead.

### 3. Verify startup

```powershell
docker compose ps
docker compose logs -f php
```

The PHP startup script installs Composer dependencies before starting FrankenPHP. Allow time for the initial download. Press Ctrl+C to exit the log viewer without stopping the containers.

Open <http://localhost:8080> and check <http://localhost:8080/health>.

```powershell
Invoke-RestMethod http://localhost:8080/health
docker compose exec postgres psql -U developer -d demo -c "SELECT 1;"
```

The expected health response is `{"application":"ok","database":"ok"}`. An unavailable database returns HTTP 503. The health endpoint checks the application and database only, not optional services.

## Docker environment configurator

PHP and PostgreSQL are always included when starting the environment with `up` and no explicit service names. Optional services are activated through Compose profiles.

### Individual profiles

| Profile | Services | Startup command |
| --- | --- | --- |
| Default | PHP, PostgreSQL | `docker compose up -d --build` |
| `cache` | Valkey | `docker compose --profile cache up -d` |
| `messaging` | RabbitMQ | `docker compose --profile messaging up -d` |
| `ai` | Ollama | `docker compose --profile ai up -d` |
| `storage` | SeaweedFS | `docker compose --profile storage up -d` |
| `identity` | Keycloak | `docker compose --profile identity up -d` |
| `frontend` | Node.js | `docker compose --profile frontend up -d` |
| `integration` | Mailpit, WireMock | `docker compose --profile integration up -d` |
| `observability` | Grafana LGTM | `docker compose --profile observability up -d` |

### Example configurations

**Backend and asynchronous processing**

```powershell
docker compose --profile cache --profile messaging up -d --build
```

**AI experimentation**

```powershell
docker compose --profile ai --profile observability up -d --build
```

**Identity, storage and integration testing**

```powershell
docker compose --profile identity --profile storage --profile integration up -d --build
```

**Full enterprise-oriented development environment**

```powershell
docker compose --profile cache --profile messaging --profile ai --profile storage --profile identity --profile frontend --profile integration --profile observability up -d --build
```

Equivalent shorthand to enable all profiles:

```powershell
docker compose --profile "*" up -d --build
```

### Inspect and manage the environment

```powershell
# List available profiles
docker compose config --profiles

# Validate configuration with every profile enabled
docker compose --profile "*" config --quiet

# Inspect all containers and logs
docker compose --profile "*" ps
docker compose --profile "*" logs --tail 100

# Monitor resource consumption
docker stats

# Rebuild backend
docker compose build php
docker compose up -d php

# Stop all services, preserving named volumes
docker compose --profile "*" down
```

Starting a different profile does not automatically stop previously started optional containers. To switch cleanly, run the all-profile `down` command first, then start the desired configuration. Container-local state not stored in named volumes may be lost when containers are removed.

**Destructive reset:** the following removes named volumes, including PostgreSQL data, RabbitMQ data, downloaded Ollama models, object storage and installed vendor dependencies.

```powershell
docker compose --profile "*" down -v
```

### Local AI example

```powershell
docker compose --profile ai up -d
docker compose exec ollama ollama pull qwen2.5:1.5b
docker compose exec ollama ollama run qwen2.5:1.5b "Explain asynchronous messaging in one sentence."
```

Or call the local API from PowerShell:

```powershell
$body = @{
    model = 'qwen2.5:1.5b'
    prompt = 'Explain Docker Compose in one sentence.'
    stream = $false
} | ConvertTo-Json
Invoke-RestMethod -Uri http://localhost:11434/api/generate -Method Post -ContentType 'application/json' -Body $body
```

The model is an illustrative choice, not bundled with the repository. Review its licence and hardware requirements before downloading. The Compose configuration does not request GPU passthrough. Local inference does not require a paid external AI API subscription. No lending-specific prompts or AI agents are provided.

## Local service endpoints

| Service | Host endpoint | Internal Compose address | Profile |
| --- | --- | --- | --- |
| Symfony application | <http://localhost:8080> | `http://php:80` | Default |
| Health check | <http://localhost:8080/health> | `http://php:80/health` | Default |
| PostgreSQL | Not published | `postgres:5432` | Default |
| Valkey | Not published | `valkey:6379` | `cache` |
| RabbitMQ management | <http://localhost:15672> | `http://rabbitmq:15672` | `messaging` |
| RabbitMQ AMQP | Not published | `rabbitmq:5672` | `messaging` |
| Ollama API | <http://localhost:11434> | `http://ollama:11434` | `ai` |
| SeaweedFS S3 | <http://localhost:8333> | `http://seaweedfs:8333` | `storage` |
| Keycloak | <http://localhost:8082> | `http://keycloak:8080` | `identity` |
| Frontend | <http://localhost:5173> | `http://frontend:5173` | `frontend` |
| Mailpit web UI | <http://localhost:8025> | `http://mailpit:8025` | `integration` |
| Mailpit SMTP | Not published | `mailpit:1025` | `integration` |
| WireMock demo | <http://localhost:8081/demo> | `http://wiremock:8080/demo` | `integration` |
| Grafana | <http://localhost:3000> | `http://observability:3000` | `observability` |

Optional endpoints require their profiles to be active and services to be ready. Internal addresses are intended for containers on the Compose network. Published ports are bound to `127.0.0.1`. PostgreSQL, Valkey, AMQP and SMTP are not exposed directly to the host by this configuration.

## Default development credentials

| Service | Username | Password | Additional information |
| --- | --- | --- | --- |
| PostgreSQL | `developer` | `development` | Database: `demo` |
| RabbitMQ | `developer` | `development` | Management UI and AMQP |
| Keycloak | `developer` | `development` | Bootstrap administrator, development mode |

PostgreSQL connection string (inside the Compose network):

```text
postgresql://developer:development@postgres:5432/demo
```

These credentials are intentionally public and must never be reused in production. Changing PostgreSQL or RabbitMQ initialisation variables does not necessarily change credentials in existing persistent volumes. The generic PHP health controller also contains the default database credentials; update it if changing them. Keycloak runs in development mode without a configured application realm or persistent named volume.

## Intellectual property protection

The public repository provides generic technological infrastructure and examples. It does not distribute proprietary lending know-how, including:

- Loan origination, servicing, collections or other lending business workflows.
- Lending domain models, database schemas or proprietary API contracts.
- Creditworthiness assessment, underwriting, pricing or decision algorithms.
- Financial calculations, repayment schedules or accounting implementation.
- Lending-specific AI agents, prompts or orchestration policies.
- Commercial external provider integrations or production deployment architecture.
- Regulatory implementation, customer information or confidential business data.

The commercial lending platform and its implementation remain separate from this public repository. Contributions should remain generic, use synthetic data and avoid confidential material, secrets and proprietary code. See [commercial services](docs/commercial-services.md) for the separate commercial scope.

## Security, licensing and release status

This environment is for local development only. Do not expose it to the internet or use real personal or financial data. Localhost binding is not a substitute for production security controls. The repository includes an Apache 2.0 [licence](LICENSE); third-party software, container images and AI models have their own terms. See [third-party notices](THIRD-PARTY-NOTICES.md) and [security guidance](SECURITY.md).

Initial alpha candidate: full Docker runtime testing, optional service integration testing, dependency locking, image pinning and third-party licence/security review remain outstanding. The included CI workflow and smoke-test script are starting points, not evidence of completed validation.

## Further documentation

- [Getting started](docs/getting-started.md)
- [Technology stack](docs/technology-stack.md)
- [Architecture](docs/architecture.md)
- [Troubleshooting](docs/troubleshooting.md)
- [Commercial services](docs/commercial-services.md)
- [Contributing](CONTRIBUTING.md)
- [Changelog](CHANGELOG.md)
