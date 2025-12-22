#!/usr/bin/env bash
# Run the auction close command and log output
cd "$(dirname "$0")/.." || exit 1
TIMESTAMP=$(date '+%Y-%m-%d %H:%M:%S')
/usr/bin/env php artisan auctions:close >> storage/logs/auctions_cron.log 2>&1
echo "[$TIMESTAMP] auctions:close run" >> storage/logs/auctions_cron.log
