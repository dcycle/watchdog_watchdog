#!/bin/bash
#
# Run from within the Drupal container. Make sure the admin pages altered by
# this module load, both with and without an intercepted error.
#
set -e

BASE=http://webserver
COOKIES=$(mktemp)
MESSAGE="Mock error for page tests"

# Fetch a page, failing on an HTTP error or if expected text is missing.
check_page() {
  echo "Checking that $1 contains '$2'"
  OUTPUT=$(curl -sSfL -b "$COOKIES" -c "$COOKIES" "$BASE$1")
  if [[ "$OUTPUT" != *"$2"* ]]; then
    >&2 echo "Error: $1 does not contain '$2'"
    exit 1
  fi
}

drush ev 'watchdog_watchdog()->reset();'
LOGIN=$(drush -l "$BASE" uli)
curl -sSfL -o /dev/null -b "$COOKIES" -c "$COOKIES" "$LOGIN"

check_page /admin/config/development/logging "Watchdog Watchdog has not intercepted any errors"
check_page /admin/reports/status "No error has been intercepted"

drush ev "\Drupal::logger('watchdog_watchdog')->error('$MESSAGE');"

check_page /admin/config/development/logging "$MESSAGE"
check_page /admin/reports/status "$MESSAGE"

drush ev 'watchdog_watchdog()->reset();'
rm "$COOKIES"
echo "Admin pages load as expected."
