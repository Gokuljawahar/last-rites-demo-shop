#!/bin/bash
find /srv/shop/writable/logs -name 'log-*.log' -mtime +30 -delete
