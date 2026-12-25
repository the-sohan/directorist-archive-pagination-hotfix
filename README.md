# Directorist Archive Pagination Hotfix

This temporary WordPress companion plugin returns HTTP 404 when a requested page is past the last page of a Directorist category, location, or tag archive served by a WordPress page. When pagination is disabled, the first page is the only valid page.

## Installation

1. Download `directorist-archive-pagination-hotfix.zip` from the [latest release](https://github.com/the-sohan/directorist-archive-pagination-hotfix/releases/latest).
2. In WordPress, go to **Plugins → Add New Plugin → Upload Plugin**.
3. Upload the ZIP and activate **Directorist Archive Pagination Hotfix** while Directorist is active.
4. If a full-page cache serves the archives, purge the affected archive URLs.

The plugin runs alongside Directorist and stores no settings. Deactivate it when your Directorist version includes the pagination fix.

The release was tested on Directorist 8.13.2 with WordPress 7.2 and PHP 8.2. The archive checks covered the last valid page, out-of-range pages, disabled pagination, and shortcodes supplied by a content filter.
