<?php

//START CF7
add_shortcode('nd_options_cf7', 'nd_options_shortcode_cf7');
function nd_options_shortcode_cf7($atts, $content = null)
{  

  $atts = shortcode_atts(
  array(
    'nd_options_class' => '',
    'nd_options_label_color' => '',
    'nd_options_label_text' => '',
    'nd_options_title' => '',
    'nd_options_cf7' => '',
    'nd_options_fields_full_width' => '',
  ), $atts);

  $str = '';

  //get variables
  $nd_options_class = $atts['nd_options_class'];
  $nd_options_label_color = $atts['nd_options_label_color'];
  $nd_options_label_text = $atts['nd_options_label_text'];
  $nd_options_title = $atts['nd_options_title'];
  $nd_options_cf7 = $atts['nd_options_cf7'];
  $nd_options_fields_full_width = $atts['nd_options_fields_full_width'];


  //START if checkbox field full width
  if ( $nd_options_fields_full_width == 1 ) {

    $str .= '

    <style>

    #nd_options_shortcode_cf7_'.$atts['nd_options_cf7'].' input[type="text"],
    #nd_options_shortcode_cf7_'.$atts['nd_options_cf7'].' input[type="email"],
    #nd_options_shortcode_cf7_'.$atts['nd_options_cf7'].' input[type="url"],
    #nd_options_shortcode_cf7_'.$atts['nd_options_cf7'].' input[type="tel"],
    #nd_options_shortcode_cf7_'.$atts['nd_options_cf7'].' input[type="number"],
    #nd_options_shortcode_cf7_'.$atts['nd_options_cf7'].' input[type="date"],
    #nd_options_shortcode_cf7_'.$atts['nd_options_cf7'].' input[type="checkbox"],
    #nd_options_shortcode_cf7_'.$atts['nd_options_cf7'].' input[type="file"],
    #nd_options_shortcode_cf7_'.$atts['nd_options_cf7'].' input[type="submit"],
    #nd_options_shortcode_cf7_'.$atts['nd_options_cf7'].' textarea,
    #nd_options_shortcode_cf7_'.$atts['nd_options_cf7'].' label,
    #nd_options_shortcode_cf7_'.$atts['nd_options_cf7'].' select
    {

      width: 100%;

    }

    </style>

  ';

  }
  //END if checkbox field full width
 
  
  $str .= '

    <!--start form-->
    <div id="nd_options_shortcode_cf7_'.$atts['nd_options_cf7'].'" class="nd_options_section nd_options_border_1_solid_grey nd_options_bg_white '.$nd_options_class.'">

      <div class="nd_options_section nd_options_padding_20 nd_options_box_sizing_border_box nd_options_bg_grey nd_options_border_bottom_1_solid_grey nd_options_text_align_center">
        <h6 style="background-color:'.$nd_options_label_color.';" class="nd_options_second_font nd_options_padding_5 nd_options_border_radius_3 nd_options_color_white nd_options_display_inline_block">'.$nd_options_label_text.'</h6>
        <div class="nd_options_section nd_options_height_5"></div>
        <h1 class=""><strong>'.$nd_options_title.'</strong></h1>
      </div>
      
      <div class="nd_options_section nd_options_padding_20_50 nd_options_box_sizing_border_box">
        '.do_shortcode('[contact-form-7 id="'.$atts['nd_options_cf7'].'"]').' 
      </div>  

    </div>
    <!--end form-->

   ';

   return apply_filters('uds_shortcode_out_filter', $str);
}
//END CF7





//vc
add_action( 'vc_before_init', 'nd_options_cf7' );
function nd_options_cf7() {


  //get all cf7 forms
  $nd_options_cf7 = get_posts( 'post_type="wpcf7_contact_form"&numberposts=-1' );
  $nd_options_contact_forms = array();
  if ( $nd_options_cf7 ) {
    foreach ( $nd_options_cf7 as $nd_options_cform ) {
      $nd_options_contact_forms[ $nd_options_cform->post_title ] = $nd_options_cform->ID;
    }
  } else {
    $nd_options_contact_forms[ __( 'No contact forms found', 'nd-shortcodes' ) ] = 0;
  }
  //END get all cf7 forms


   vc_map( array(
      "name" => __( "Cf7", "nd-shortcodes" ),
      "base" => "nd_options_cf7",
      'description' => __( 'Add single cf7', 'nd-shortcodes' ),
      'show_settings_on_create' => true,
      "icon" => plugins_url() . "/nd-shortcodes/shortcodes/custom/thumb/cf7.jpg",
      "class" => "",
      "category" => __( "ND Shortcodes", "nd-shortcodes"),
      "params" => array(


        array(
            "type" => "colorpicker",
            "class" => "",
            "heading" => __( "Label Color", "nd-shortcodes" ),
            "param_name" => "nd_options_label_color",
            "value" => '#000',
            "description" => __( "Choose label color", "nd-shortcodes" )
         ),
         array(
            "type" => "textfield",
            "class" => "",
            "heading" => __( "Label Text", "nd-shortcodes" ),
            "param_name" => "nd_options_label_text",
            "description" => __( "Insert the label text", "nd-shortcodes" )
         ),
         array(
            "type" => "textfield",
            "class" => "",
            "heading" => __( "Title", "nd-shortcodes" ),
            "param_name" => "nd_options_title",
            'admin_label' => true,
            "description" => __( "Insert the title", "nd-shortcodes" )
         ), 
         array(
          'type' => 'dropdown',
          'heading' => __( 'CF7 Form', 'nicdark-shortcodes' ),
          'param_name' => 'nd_options_cf7',
          'value' => $nd_options_contact_forms,
          'save_always' => true,
          'description' => __( 'Choose your Form that you would like to show.', 'nd-shortcodes' ),
        ),
        array(
          'type' => 'checkbox',
          'heading' => __( 'Fields Full Width', 'nd-shortcodes' ),
          'param_name' => 'nd_options_fields_full_width',
          'value' => array( __( 'Yes', 'nd-shortcodes' ) => '1' ),
          'description' => __( 'Check if you want to make all contact form fields width 100%', 'nd-shortcodes' ),
        ),        
         array(
            "type" => "textfield",
            "class" => "",
            "heading" => __( "Custom class", "nd-shortcodes" ),
            "param_name" => "nd_options_class",
            "description" => __( "Insert custom class", "nd-shortcodes" )
         )

        
      )
   ) );
}
//end shortcode