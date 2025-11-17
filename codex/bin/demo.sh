#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"

echo "[codex-demo] Running Codex with mock provider"

export CODEX_MODEL_CMD="$ROOT/codex/bin/codex-model --provider mock"

if [ ! -f "$ROOT/codex/.env.local" ]; then
  "$ROOT/codex/bin/codex-init" --skip-composer
fi

./codex/bin/codex-orchestrate --stage=generate
