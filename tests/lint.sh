#!/bin/sh
cd "$(dirname "$0")/.." || exit 1
find . -name "*.php" -not -path "./plugin-update-checker/*" -print0 | xargs -0 -n1 php -l
