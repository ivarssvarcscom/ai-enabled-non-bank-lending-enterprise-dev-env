# Getting started
Run `docker compose up -d --build` from the root. Use `docker compose logs -f php` to inspect startup. Run `sh scripts/smoke-test.sh` on a shell with curl. Optional profiles are selected before `up`, e.g. `docker compose --profile ai up -d`. To download a local model: `docker compose exec ollama ollama pull qwen2.5:1.5b`. Review model terms before use.
