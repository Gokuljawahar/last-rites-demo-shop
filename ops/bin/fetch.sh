#!/bin/bash
# Usage: fetch.sh <area> <name>. Logs in as the service account and prints the response.
set -euo pipefail
JAR=$(mktemp)
trap 'rm -f "$JAR"' EXIT
curl -fsS -c "$JAR" -d "username=$SHOP_USER" -d "password=$SHOP_PASS" "$SHOP_URL/login" > /dev/null
curl -fsS -b "$JAR" "$SHOP_URL/$1/$2"
