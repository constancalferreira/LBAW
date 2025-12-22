Cron instructions to run auction closure command

Add the following line to your system crontab (edit with `crontab -e`):

# Run every minute (adjust frequency as needed)
* * * * * cd /home/cuca/feup/lbaw/lbaw2542 && /usr/bin/env php artisan auctions:close >> /home/cuca/feup/lbaw/lbaw2542/storage/logs/auctions_cron.log 2>&1

If you prefer to use the helper script in `scripts/run_auctions_close.sh`, add this instead:

* * * * * /home/cuca/feup/lbaw/lbaw2542/scripts/run_auctions_close.sh

Notes:
- The cron logs are written to `storage/logs/auctions_cron.log` by default.
- The artisan command is idempotent and safe to run frequently.
- If you need to debug, inspect `storage/logs/laravel.log` and the `auctions_cron.log` file.
