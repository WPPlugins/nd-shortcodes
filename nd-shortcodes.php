<?php
/*
Plugin Name:       ND Shortcodes
Description:       The plugin adds some useful components to the Visual Composer Plugin that can be integrated very easily with your own theme.
Version:           2.6
Plugin URI:        http://www.cleanthemes.net/
Author:            Nicdark
Author URI:        http://www.cleanthemes.net/
License:           GPLv2 or later
*/




//START add custom css and js
function nd_options_scripts() {
  
  //basic css plugin
  wp_enqueue_style( 'nd_options_style', plugins_url() . '/nd-shortcodes/css/style.css', array(), false, false );
  
}
add_action( 'wp_enqueue_scripts', 'nd_options_scripts' );
//END add custom css and js




//START notices
function nd_options_notices() {
    ?>
    <div class="notice notice-error is-dismissible">
        <p>ND Shortcodes: For the proper functioning of the plugin is required the activation of <a target="_blank" href="http://codecanyon.net/item/visual-composer-page-builder-for-wordpress/242431?ref=nicdark">Visual Composer</a> plugin.</p>
    </div>
    <?php
}

//END notices



//START check if visual Composer is present
if( function_exists('vc_map')){

  //include all shortcodes
  foreach ( glob ( plugin_dir_path( __FILE__ ) . "shortcodes/*/index.php" ) as $file ){
    include_once $file;
  }
  

}else{

  add_action( 'admin_notices', 'nd_options_notices' );

}
//END check if visual Composer is present



//include all addons
foreach ( glob ( plugin_dir_path( __FILE__ ) . "addons/*/index.php" ) as $file ){
  include_once $file;
}


//enable svg media uploader
function nd_options_enable_svg_media_upload( $nd_options_mimes = array() ) {
  $nd_options_mimes['svg']  = 'image/svg+xml';
  $nd_options_mimes['svgz'] = 'image/svg+xml';
  return $nd_options_mimes;
}
add_filter( 'upload_mimes', 'nd_options_enable_svg_media_upload' );


//enable shortcode in the widget text
add_filter('widget_text', 'do_shortcode');


