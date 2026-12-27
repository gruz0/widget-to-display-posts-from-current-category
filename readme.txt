=== Widget to Display Posts from Current Category ===
Contributors: gruz0, rwky
Tags: post, widget, category, related, same
Requires at least: 4.6
Tested up to: 7.2
Stable tag: 0.3
License: MIT
License URI: https://github.com/gruz0/widget-to-display-posts-from-current-category/blob/master/LICENSE

Displays posts from the current category in the sidebar.

== Description ==

This plugin allows you to display posts from the current category in the sidebar.

= Docs & Support =

You can find more detailed information about plugin on [GitHub](https://github.com/gruz0/widget-to-display-posts-from-current-category).

== Installation ==

1. Download the plugin from wordpress.org
2. Upload it to your site (if you've installed it through WordPress Admin Dashboard skip this step)
3. Activate the plugin through "Plugins" menu in WordPress
4. Go To "Appearance" -> "Widgets" -> Add the new widget "Current Category Posts"
5. Save & Enjoy!

== Screenshots ==
1. Widget settings
2. Category page widget
3. Single post widget

== Donations ==

[Buy Me a Coffee](https://buymeacoffee.com/gruz0)

== Changelog ==

= Unreleased =
* Fixed: on category pages with subcategories, the widget now also lists posts filed only in the parent category. This can change which posts appear on existing sites.

= 0.3 =
* Tested with WordPress 7.2 and PHP 8.6
* Fixed: long post titles could be cut in the middle of an HTML tag or a special character
* Fixed: the page could show data of the wrong post after the widget
* Fixed: PHP warnings for a widget without saved settings
* Escape the widget title on single posts and the post titles in links
* Updated the author link

= 0.2 =
* Previous release
