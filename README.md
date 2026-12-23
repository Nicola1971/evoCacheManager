# evoCacheManager
**A fast site for the first visitor too.** evoCacheManager creates the page cache of your Evolution CMS 1.4.x site before anyone asks for it.

**more info and instructions:** https://www.tattoocms.it/extras/plugins/evocachemanager.html

## Features
- **Create the cache when you want**: one click on the dashboard widget, and a progress bar shows the pages going into cache.
- **Create the cache on logout**: finish your work, log out, and the missing pages are cached in background. You don't wait for it.
- **Always know where you are**: the widget shows how many pages are in cache, and which ones were skipped and why.
- **Clear the cache** from the same widget.
- **You choose who sees the widget**: everyone, administrators only, one role, one user, or nobody. Hidden, the cache on logout still works.
- **Speaks 8 languages**: English, Italian, German, Spanish, French, Dutch, Russian and Ukrainian.

Install the zip with **Extras**.

Created by https://github.com/wlatt1991

Original version (1.2.1) here: https://github.com/wlatt1991/evoCacheManager

## 1.3.4
- The cache cannot be created while the site is offline, because visitors get an error 503: the widget now says so.

## 1.3.3
- Pages that cannot be cached no longer block the others, and are listed with the reason.
- The percentage only counts pages that are really in cache.

## 1.3.2
- New `Hidden` value for **Show widget for**.

## 1.3.1
- Added Dutch, French, German, Spanish and Ukrainian.

## 1.3.0
- New option: create the cache on manager logout.
- Fixed the 404 on `ajaxevocachemanager.php` when the site is installed in a subfolder (e.g. `http://localhost/mysite/`).
- The cache is now created on local https sites with a self-signed certificate too.

## 1.2.4
fix for php8.4.
## 1.2.3
Added italian language.
## 1.2.2
Added config options to limit widget visibility to administrators or manager roles.


