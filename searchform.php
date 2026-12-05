<?php
/**
 * The template for displaying search forms
 *
 * @package Mottershead_IT_Services
 */
?>

<form class="search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <label>
        <span class="sr-only">
            <?php esc_html_e( 'Search for:', 'mottershead' ); ?>
        </span>
        <input type="search" 
               class="search-field"
               placeholder="<?php echo esc_attr__( 'Search...', 'mottershead' ); ?>"
               value="<?php echo get_search_query(); ?>"
               name="s"
               required>
    </label>
    <input type="submit" class="search-submit" value="<?php echo esc_attr__( 'Search', 'mottershead' ); ?>">
</form>
