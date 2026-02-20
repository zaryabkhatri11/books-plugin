<?php

/*
Plugin Name: Books
Description: Books is a plugin that adds books to the website.
Version: 1.0.0
Author: Zaryab
*/

if (!defined('ABSPATH')) {
    exit;
}

class  bookManager
{
    public function __construct()
    {
        add_action('init', [$this, 'register_post_type']);
        add_action('init', [$this, 'register_taxonomies']);
        add_action('add_meta_boxes', [$this, 'add_meta_boxes']);

        add_action('save_post', [$this, 'save_book_details'], 10, 2);

        add_shortcode('top_books', [$this, 'top_books_shortcode']);

        add_action('admin_notices', [$this, 'admin_notices']);
    }


    public function admin_notices()
    {
        //  wanna get count 

        $count = get_option('top_rated_books_count' . 0);
        echo '<div class="notice notice-success"><p>';
        echo " you have  " . $count . " top rated books ";
        echo "</p></div>";
    }


    public function top_books_shortcode($atts)
    {

        $atts = shortcode_atts(
            array(
                'genre' => '',
            ),
            $atts
        );

        $args = array(
            'post_type' => 'book',
            'posts_per_page' => 3,
            'meta_query' => array(
                'relation' => 'OR',
                array(
                    'key' => 'score',
                    'compare' => 'EXISTS',
                ),
                array(
                    'key' => 'score',
                    'compare' => 'NOT EXISTS',
                ),
            ),
            'orderby' => 'meta_value_num',
            'meta_key' => 'score',
            'order' => 'DESC',
        );

        if ($atts['genre']) {
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'genre',
                    'field' => 'slug',
                    'terms' => $atts['genre'],
                ),
            );
        }

        $qr = new WP_Query($args);

        $op = '<ul>';

        if ($qr->have_posts()) {
            while ($qr->have_posts()) {
                $qr->the_post();
                $rating = get_post_meta(get_the_ID(), 'rating', true);
                $style = ($rating == 10) ? "style='color:red; font-weight:bold;'" : "style='color:green; font-weight:normal;'";
                $op .= "<li $style>" . get_the_title() . " (Rating : $rating)</li>";
            }
            wp_reset_postdata();
        } else {
            $op .= "<li>No books found.</li>";
        }

        $op .= '</ul>';

        return $op;
    }


    public function register_post_type()
    {
        register_post_type('book', array(
            'label' => 'books',
            'public' => true,
            'supports' => ['title'],
        ));
    }


    public function register_taxonomies()
    {
        register_taxonomy('genre', 'book', array(
            'label' => 'Genres',
            'public' => true,
            'hierarchical' => true,
        ));
    }

    public function add_meta_boxes()
    {
        add_meta_box(
            'book_details',
            'Book Details',
            [$this, 'render_book_details_metabox'],
            'book',
            'normal',
            'high'
        );
    }

    public function render_book_details_metabox($post)
    {
        wp_nonce_field('book_details_nonce', 'book_details_nonce');
        $isbn = get_post_meta($post->ID, 'isbn', true);
        $ratings = get_post_meta($post->ID, 'rating', true);
        $views = get_post_meta($post->ID, 'views', true);
?>
        <p>
            <label for="book_isbn">ISBN</label>
            <input type="text" id="book_isbn" name="book_isbn" value="<?php echo esc_attr($isbn); ?>">
        </p>
        <p>
            <label for="book_ratings">Ratings</label>
            <input type="number" id="book_ratings" name="book_ratings" value="<?php echo esc_attr($ratings); ?>" min="0" max="10">
        </p>
        <p>
            <label for="book_views">Views</label>
            <input type="number" id="book_views" name="book_views" value="<?php echo esc_attr($views); ?>" min="0">
        </p>
<?php
    }

    public function save_book_details($post_id, $post)
    {
        if ($post->post_type != 'book') return;

        $isbn = sanitize_text_field($_POST['book_isbn']);
        $rating = intval($_POST['book_ratings']);
        $views = intval($_POST['book_views']);

        update_post_meta($post_id, 'isbn', $isbn);
        update_post_meta($post_id, 'rating', $rating);
        update_post_meta($post_id, 'views', $views);

        $score = $rating * $views;
        update_post_meta($post_id, 'score', $score);

        $this->update_top_rated_books_count();
    }


    public function update_top_rated_books_count()
    {
        $query = new WP_Query(array(
            'post_type' => 'book',
            'meta_query' =>  array(
                array(
                    'key' => 'rating',
                    'value' => 9,
                    'compare' => '>=',
                    'type' => 'NUMERIC'
                )
            ),
            'posts_per_page' => -1
        ));

        update_option('top_rated_books_count', $query->found_posts);
    }
}

new bookManager();
