#!/bin/sh
# exec "$@" lets one image run every process and makes the command PID 1, so the stop signal reaches it directly.
set -eu

for dir in \
    storage/app/private \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/testing \
    storage/framework/views \
    storage/logs \
    bootstrap/cache
do
    [ -d "$dir" ] || mkdir -p "$dir"
done

# The image inherits php-fpm's STOPSIGNAL SIGQUIT, which Horizon ignores until it is killed; it drains on SIGTERM.
if [ "$*" = "php artisan horizon" ]; then
    "$@" &
    child=$!
    trap 'kill -TERM "$child"' TERM QUIT
    status=0
    # A trapped signal interrupts wait, so wait again until Horizon itself has exited.
    while kill -0 "$child" 2>/dev/null; do
        status=0
        wait "$child" || status=$?
    done
    exit "$status"
fi

exec "$@"
