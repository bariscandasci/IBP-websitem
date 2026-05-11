#!/usr/bin/env bash
set -euo pipefail

PROJECT_DIR="$(cd "$(dirname "$0")" && pwd)"
HOST="${1:-127.0.0.1}"
PORT="${2:-8090}"

echo "Project: $PROJECT_DIR"
echo "Starting PHP server on http://$HOST:$PORT"
echo "Press Ctrl+C to stop."

cd "$PROJECT_DIR"
php -S "$HOST:$PORT" -t "$PROJECT_DIR"
