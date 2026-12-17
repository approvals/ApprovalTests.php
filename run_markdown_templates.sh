#!/usr/bin/env bash
set -euo pipefail

# ---------------------------------------------------
# Update code examples
# ---------------------------------------------------
# For info on mdsnippets, see https://github.com/SimonCropp/MarkdownSnippets
# It copies the code between begin-snippet/end-snippet comments in tests into the .md files
# that reference them (snippet: name), and updates the table of contents. Config: mdsnippets.json.

# mise.toml pins the MarkdownSnippets.Tool version (task markdown_templates), and mise installs it.
# It needs the dotnet SDK: https://dotnet.microsoft.com/download

if ! command -v mise > /dev/null ; then
  echo "[error] 'mise' is required but not found on PATH. Install Mise: https://mise.jdx.dev/"
  exit 127
fi

mise task run markdown_templates
