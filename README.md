# Books WordPress Plugin

A lightweight WordPress plugin that adds a "Books" custom post type, genre taxonomy, and shortcode to display top-rated books.

## Features

- **Custom Post Type**: "Books" with support for Titles.
- **Custom Taxonomy**: "Genres" for categorizing books.
- **Meta Fields**: 
  - ISBN
  - Ratings (0-10)
  - Views
  - Score (Calculated automatically: Rating * Views)
- **Shortcode**: `[top_books]` displays the top 3 books by score. Supports filtering by genre: `[top_books genre="fiction"]`.
- **Admin Notice**: Displays the count of top-rated books (rating >= 9) in the admin dashboard.

## Installation

1. Download or clone this repository.
2. Place the `books` folder into your `/wp-content/plugins/` directory.
3. Activate the plugin through the 'Plugins' menu in WordPress.

## Usage

### Shortcode
Use the following shortcode on any page or post:
```
[top_books]
```
To filter by genre slug:
```
[top_books genre="fiction"]
```

## License
MIT
