#!/usr/bin/env bash
# One-time SEO data fixes. Safe to run again: every step skips work already done.
# Usage: bash scripts/seo-setup.sh          (local)
#        bash scripts/seo-setup.sh --force  (production, skips the seeder prompt)
set -euo pipefail
cd "$(dirname "$0")/.."

echo "1/4 Clean product URLs (old URLs keep working through 301 redirects)"
php artisan products:fix-slugs

echo "2/4 Remove em dashes from blog titles and descriptions"
php artisan blog:tidy-dashes

echo "3/4 Add keyword articles (existing posts are never overwritten)"
php artisan db:seed --class=SeoKeywordPostsSeeder ${1:-}

echo "4/4 Generate WebP image sizes"
php artisan images:responsive

echo "Done. Sitemap and Merchant feed refresh within 30 minutes."
