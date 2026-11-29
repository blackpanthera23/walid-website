#!/usr/bin/env bash
# Throwaway clean WordPress on http://localhost:8095 to test release zips before a live upload.
# Installs Astra, ACF and Rank Math from wordpress.org, then the walid-cpts and walid-child zips from dist/,
# runs the content importer, and prints the HTTP status of the main pages.
# Usage: bin/clean-install-test.sh dist/walid-child-1.0.0.zip dist/walid-cpts-0.3.0.zip
# Remove afterwards: bin/clean-install-test.sh --down
set -euo pipefail
NET=walid-clean; DB=walid-clean-db; WP=walid-clean-wp
if [ "${1:-}" = "--down" ]; then
	docker rm -f "$WP" "$DB" >/dev/null 2>&1 || true
	docker network rm "$NET" >/dev/null 2>&1 || true
	echo "removed"; exit 0
fi
THEME_ZIP=$(cd "$(dirname "$1")" && pwd)/$(basename "$1")
PLUGIN_ZIP=$(cd "$(dirname "$2")" && pwd)/$(basename "$2")
docker network create "$NET" >/dev/null 2>&1 || true
docker run -d --name "$DB" --network "$NET" -e MARIADB_DATABASE=wp -e MARIADB_USER=wp -e MARIADB_PASSWORD=wp -e MARIADB_RANDOM_ROOT_PASSWORD=1 mariadb:10.11 >/dev/null
docker run -d --name "$WP" --network "$NET" -p 8095:80 -e WORDPRESS_DB_HOST="$DB" -e WORDPRESS_DB_USER=wp -e WORDPRESS_DB_PASSWORD=wp -e WORDPRESS_DB_NAME=wp -e WORDPRESS_DEBUG=1 wordpress:php8.2-apache >/dev/null
CLI() { docker run --rm --network "$NET" --volumes-from "$WP" -v /tmp:/zips -e WORDPRESS_DB_HOST="$DB" -e WORDPRESS_DB_USER=wp -e WORDPRESS_DB_PASSWORD=wp -e WORDPRESS_DB_NAME=wp --user 33:33 wordpress:cli "$@"; }
cp "$THEME_ZIP" /tmp/walid-theme-test.zip; cp "$PLUGIN_ZIP" /tmp/walid-plugin-test.zip
for i in $(seq 1 40); do CLI wp db check >/dev/null 2>&1 && break; sleep 3; done
CLI wp core install --url=http://localhost:8095 --title="Walid clean test" --admin_user=admin --admin_password=admin --admin_email=test@example.com --skip-email
CLI wp theme install astra
CLI wp plugin install advanced-custom-fields seo-by-rank-math --activate
CLI wp plugin install /zips/walid-plugin-test.zip --activate
CLI wp theme install /zips/walid-theme-test.zip --activate
CLI wp rewrite structure '/%postname%/' --hard
CLI wp walid import
for t in "About|page-governance.php|about" "Contact|page-contact.php|contact" "International patients|page-international.php|international-patients"; do
	IFS='|' read -r title tpl slug <<<"$t"
	id=$(CLI wp post create --post_type=page --post_status=publish --post_title="$title" --post_name="$slug" --porcelain)
	CLI wp post meta update "$id" _wp_page_template "$tpl" >/dev/null
done
home=$(CLI wp post create --post_type=page --post_status=publish --post_title=Home --porcelain)
CLI wp option update show_on_front page >/dev/null; CLI wp option update page_on_front "$home" >/dev/null
CLI wp rewrite flush --hard >/dev/null
for u in / /about/ /contact/ /international-patients/ /services/ /doctors/ /doctors/dr-walid/ /branches/ampang/ /procedures/xanthelasma-treatment/; do
	code=$(curl -s -o /tmp/walid-clean-page.html -w '%{http_code}' "http://localhost:8095$u")
	msgs=$(grep -c -iE '<b>(Warning|Notice|Deprecated|Fatal error)</b>|critical error' /tmp/walid-clean-page.html || true)
	echo "$u $code php-msgs=$msgs"
done
