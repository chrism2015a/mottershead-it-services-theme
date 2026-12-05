/**
 * Customizer JavaScript
 *
 * @package Mottershead_IT_Services
 */

( function( $ ) {
    'use strict';

    // Site title and description
    wp.customize( 'blogname', function( value ) {
        value.bind( function( to ) {
            $( '.site-title a' ).text( to );
        } );
    } );

    wp.customize( 'blogdescription', function( value ) {
        value.bind( function( to ) {
            $( '.site-description' ).text( to );
        } );
    } );

    // Hero title
    wp.customize( 'hero_title', function( value ) {
        value.bind( function( to ) {
            $( '.hero-content h1' ).text( to );
        } );
    } );

    // Hero description
    wp.customize( 'hero_description', function( value ) {
        value.bind( function( to ) {
            $( '.hero-content p' ).text( to );
        } );
    } );

    // Primary color
    wp.customize( 'mottershead_primary_color', function( value ) {
        value.bind( function( to ) {
            $( ':root' ).css( '--color-primary', to );
        } );
    } );

} )( jQuery );
