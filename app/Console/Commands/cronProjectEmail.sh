#!/bin/bash

# Set log file path
LOGFILE=/tmp/cronProjectEmail.log
echo "Starting" > $LOGFILE

# Change to Laravel root
cd /home2/allinsid/pms.allinsidemarket.eu || exit

# Run Laravel command with correct PHP binary
/usr/local/bin/ea-php82 artisan check:project-alerts >> $LOGFILE 2>&1