#!/bin/sh
set -eu
for i in $(seq 1 60); do
  if curl -fsS http://localhost:8080/health; then exit 0; fi
  sleep 5
done
exit 1
