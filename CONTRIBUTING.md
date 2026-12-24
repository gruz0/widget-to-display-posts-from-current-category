# Contributing

Thank you for helping. Bug reports, ideas and pull requests are all welcome.

## Report a problem

[Open an issue](https://github.com/gruz0/widget-to-display-posts-from-current-category/issues/new) and include:

- What you did, what you expected and what happened instead
- Your WordPress and PHP versions, and the name of your theme
- The error text, if there is one

## Send a pull request

1. Fork the repository and create a branch.
2. Make your change and check it on a category page and on a single post.
3. Run `make lint`.
4. Open a pull request and describe what changed and why.

For a new feature, please open an issue first, so we can agree on it before you spend time on the code.

## Run the plugin on your computer

You need [Docker](https://docs.docker.com/get-docker/).

```sh
make start
```

Open <http://localhost:8000/>, finish the WordPress installation, and activate the plugin. Your changes to the code work right away.

The widget needs a theme with a widget area, for example [Twenty Sixteen](https://wordpress.org/themes/twentysixteen/).

| Command | What it does |
| --- | --- |
| `make stop` | Stops WordPress and keeps its database |
| `make clean` | Stops WordPress and deletes its database |
| `make shell` | Opens a shell inside the WordPress container |

Debug mode is on. Errors are written to `wp-content/debug.log` inside the container.

## Check the code style

You need PHP and [Composer](https://getcomposer.org/).

```sh
make setup
make lint
```

`make setup` also adds a Git hook that checks the code style before every commit.
