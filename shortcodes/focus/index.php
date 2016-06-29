<?php

//START FOCUS
add_shortcode('nd_options_focus', 'nd_options_shortcode_focus');
function nd_options_shortcode_focus($atts, $content = null)
{  

  $atts = shortcode_atts(
  array(
    'nd_options_class' => '',
    'nd_options_image' => '',
    'nd_options_title' => '',
    'nd_options_subtitle' => '',
    'nd_options_link' => '',
  ), $atts);

  $str = '';

  //get variables
  $nd_options_class = $atts['nd_options_class'];
  $nd_options_title = $atts['nd_options_title'];
  $nd_options_subtitle = $atts['nd_options_subtitle'];

  //nd_options_link 
  $nd_options_link = vc_build_link( $atts['nd_options_link'] );
  $nd_options_link_url = $nd_options_link['url'];
  $nd_options_link_title = $nd_options_link['title'];
  $nd_options_link_target = $nd_options_link['target'];
  $nd_options_link_rel = $nd_options_link['rel'];

  //nd_options_image
  $nd_options_image_src = wp_get_attachment_image_src($atts['nd_options_image'],'large');
      
  
  $str .= '

  <!--START FOCUS-->
  <div class="nd_options_section nd_options_position_relative '.$nd_options_class.' ">
                                            
      <img alt="" class="nd_options_section" src="'.$nd_options_image_src[0].'">

      <div class="nd_options_bg_greydark_alpha_6 nd_options_position_absolute nd_options_left_0 nd_options_height_100_percentage nd_options_width_100_percentage nd_options_padding_30 nd_options_box_sizing_border_box">
          
          <div class="nd_options_display_table nd_options_width_100_percentage nd_options_height_100_percentage nd_options_text_align_center">
          
              <div class="nd_options_display_table_cell nd_options_vertical_align_middle">
              
                      <a rel="'.$nd_options_link_rel.'" title="'.$nd_options_link_title.'" target="'.$nd_options_link_target.'" class="nd_options_color_white" href="'.$nd_options_link_url.'"><h2 class="nd_options_margin_0_important nd_options_color_white"><strong>'.$nd_options_title.'</strong></h2></a>
                      <div class="nd_options_section nd_options_height_10"></div>
                      <h5 class="nd_options_margin_0_important nd_options_text_transform_uppercase nd_options_color_white nd_options_second_font">'.$nd_options_subtitle.'</h5>

              </div>

          </div>

      </div>

  </div>
  <!--END FOCUS-->

   ';

   return apply_filters('uds_shortcode_out_filter', $str);
}
//END FOCUS





//vc
add_action( 'vc_before_init', 'nd_options_focus' );
function nd_options_focus() {
   vc_map( array(
      "name" => __( "Focus", "nd-shortcodes" ),
      "base" => "nd_options_focus",
      'description' => __( 'Add single Focus', 'nd-shortcodes' ),
      'show_settings_on_create' => true,
      "icon" => plugins_url() . "/nd-shortcodes/shortcodes/thumb/focus.jpg",
      "class" => "",
      "category" => __( "ND Shortcodes", "nd-shortcodes"),
      "params" => array(


          array(
            'type' => 'attach_image',
            'heading' => __( 'Image', 'nd-shortcodes' ),
            'param_name' => 'nd_options_image',
            'description' => __( 'Select image from media library.', 'nd-shortcodes' )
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
            "type" => "textfield",
            "class" => "",
            "heading" => __( "Subtitle", "nd-shortcodes" ),
            "param_name" => "nd_options_subtitle",
            "description" => __( "Insert the subtitle", "nd-shortcodes" )
         ),
         array(
         'type' => 'vc_link',
          'heading' => "Link",
          'param_name' => 'nd_options_link',
          'description' => __( "Insert title link", "nd-shortcodes" )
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