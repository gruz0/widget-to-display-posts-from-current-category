# Widget to Display Posts from Current Category

[![Version](https://img.shields.io/wordpress/plugin/v/widget-to-show-posts-in-current-category?label=version)](https://wordpress.org/plugins/widget-to-show-posts-in-current-category/)
[![Tested WordPress version](https://img.shields.io/wordpress/plugin/tested/widget-to-show-posts-in-current-category)](https://wordpress.org/plugins/widget-to-show-posts-in-current-category/)
[![Code style](https://github.com/gruz0/widget-to-display-posts-from-current-category/actions/workflows/lint.yml/badge.svg?branch=master)](https://github.com/gruz0/widget-to-display-posts-from-current-category/actions/workflows/lint.yml)
[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

A WordPress widget that lists posts from the category your visitor is reading. Add it to a sidebar once, and the list changes with every category and post.

![A post page with a list of posts from the same category in the sidebar](assets/screenshots/screenshot-3.png)

## Install

1. In your WordPress dashboard, open **Plugins > Add New** and search for **Widget to Display Posts from Current Category**. You can also download it from [WordPress.org](https://wordpress.org/plugins/widget-to-show-posts-in-current-category/).
2. Install and activate the plugin.
3. Open **Appearance > Widgets** and add **Current Category Posts** to your sidebar.

Your theme needs a widget area. Block themes don't have one, so the **Widgets** page is missing there.

## Settings

| Setting | What it does | Default |
| --- | --- | --- |
| Category page widget title | The heading on category pages | From the same category |
| Single post widget title | The heading on single posts | More posts from this section |
| Number of posts to display | How many posts to list | 10 |
| Post title length | Longer titles are cut and end with "..." | 30 characters |

![Widget settings](assets/screenshots/screenshot-1.png)

## What it shows

| Page | Posts in the list |
| --- | --- |
| Category page | Posts from this category |
| Category page with subcategories | Posts from the subcategories only |
| Single post | Posts from all categories of the post, including the post itself |
| Any other page | The widget is hidden |

The oldest posts come first.

## Change how it looks

The plugin adds no styles, so the list looks like the rest of your theme. To style it, use the `category-posts` class:

```css
.category-posts li {
	margin-bottom: 0.5em;
}
```

On a single post, the post being read gets a `current-post` class on its `<li>` and `aria-current="page"` on its link, so you can highlight it, for example with `.category-posts .current-post { font-weight: bold; }`. The plugin adds no style for it by default.

To change the heading from code, use the `widget_title` filter, or `widget_single_title` for single posts only.

## Requirements

WordPress 4.6 or newer. Version 0.3 was tested with WordPress 7.2 and PHP 8.6.

## Ideas and help

Something is broken, or a feature is missing? [Open an issue](https://github.com/gruz0/widget-to-display-posts-from-current-category/issues/new) and tell me how you use the widget.

These ideas are open, and pull requests are welcome:

- [Choose the order of posts](https://github.com/gruz0/widget-to-display-posts-from-current-category/issues/3)
- [Show posts in random order](https://github.com/gruz0/widget-to-display-posts-from-current-category/issues/4)
- [Add style options](https://github.com/gruz0/widget-to-display-posts-from-current-category/issues/5)

[CONTRIBUTING.md](CONTRIBUTING.md) explains how to run the plugin on your computer with one command.

## Author

Made by [Alex Kadyrov](https://alexkadyrov.com). I also maintain [Remove Noreferrer](https://github.com/gruz0/remove-noreferrer).

If the widget is useful to you, [leave a review](https://wordpress.org/support/plugin/widget-to-show-posts-in-current-category/reviews/) or [buy me a coffee](https://buymeacoffee.com/gruz0).

## License

[MIT](LICENSE)
