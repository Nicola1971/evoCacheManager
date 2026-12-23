# evoCacheManager
Plugin that creates the site cache, for Evolution CMS 1.4.x.

- **On manager logout**: the missing pages are cached in background.
- **From the dashboard**: an optional widget shows how many cacheable pages are already cached, and lets you create or clear the cache. 

Created by https://github.com/wlatt1991

Original version (1.2.1) here: https://github.com/wlatt1991/evoCacheManager

## Create the cache on logout
Set **Create the cache on manager logout** to `Yes` in the plugin configuration (default: `No`).
When a manager user logs out, the pages that are not cached yet are cached in background, one at a time. The logout does not wait for it.

- Pages already in cache are left as they are.
- Nothing happens if the site cache is disabled or the site is offline.
- It needs the PHP cURL extension, and the server must be able to open its own site URL. If it can't, a warning is written to the System Events log.

## Hide the widget
Set **Show widget for** to `Hidden` to use only the cache on logout, with no widget on the dashboard.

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


