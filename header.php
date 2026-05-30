<?php
/**
 * Aries Victoria — Global Header
 *
 * @package AriasVictoria
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="profile" href="https://gmpg.org/xfn/11">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<?php
/**
 * Accessibility: Skip link — must be first focusable element.
 * Rendered via aries_skip_link() hooked to aries_before_header.
 */
do_action( 'aries_before_header' );
?>

<div id="page" class="site" x-data>

  <?php aries_global( 'announcement-bar' ); ?>
  <?php aries_global( 'header' ); ?>
  <?php aries_global( 'mobile-menu' ); ?>
  <?php aries_global( 'cart-drawer' ); ?>
  <?php aries_global( 'search-overlay' ); ?>

  <div id="content" class="site-content">
