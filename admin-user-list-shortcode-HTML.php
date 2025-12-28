<?php
/*
Template Name: User List
*/
if (!defined('ABSPATH')) exit;

get_header();

echo do_shortcode('[admin_user_list]');

get_footer(); 