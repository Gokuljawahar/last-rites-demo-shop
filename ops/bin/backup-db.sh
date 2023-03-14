#!/bin/bash
set -euo pipefail
mysqldump --single-transaction ospos | gzip > "/srv/backup/ospos-$(date +%u).sql.gz"
