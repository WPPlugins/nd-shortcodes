<?php

//START TESTIMONIAL
add_shortcode('nd_options_testimonial', 'nd_options_shortcode_testimonial');
function nd_options_shortcode_testimonial($atts, $content = null)
{  

  $atts = shortcode_atts(
  array(
    'nd_options_class' => '',
    'nd_options_color' => '',
    'nd_options_testimonial' => '',
    'nd_options_image' => '',
    'nd_options_name' => '',
    'nd_options_role' => '',
  ), $atts);

  $str = '';

  //get variables
  $nd_options_class = $atts['nd_options_class'];
  $nd_options_color = $atts['nd_options_color'];
  $nd_options_testimonial = $atts['nd_options_testimonial'];
  $nd_options_name = $atts['nd_options_name'];
  $nd_options_role = $atts['nd_options_role'];

  //nd_options_image
  $nd_options_image_src = wp_get_attachment_image_src($atts['nd_options_image'],'thumbnail');
      
  
  $str .= '

  <!--START TESTIMONIAL-->
  <div class="nd_options_section '.$nd_options_class.'">
                                            
    <div style="background-color:'.$nd_options_color.';" class="nd_options_section nd_options_padding_40 nd_options_border_radius_3 nd_options_text_align_center">
      <p class="nd_options_color_white nd_options_margin_0_important">'.$nd_options_testimonial.'</p>
    </div> 
    <div class="nd_options_section ">
      <div style="border-top-color:'.$nd_options_color.';" class="nd_options_margin_auto nd_options_height_0 nd_options_width_0 nd_options_border_style_solid nd_options_border_color_transparent nd_options_border_width_15 nd_options_border_bottom_width_0"></div> 
    </div>
    <div class="nd_options_section nd_options_height_20 "></div>


    <div class="nd_options_section nd_options_text_align_center">
      <img width="80" class="nd_options_border_radius_100_percentage" src="'.$nd_options_image_src[0].'"> 
      <div class="nd_options_section nd_options_height_20 "></div>
      <h4 class="nd_options_margin_0_important">'.$nd_options_name.'</h4>
      <div class="nd_options_section nd_options_height_10 "></div>
      <p class="nd_options_margin_0_important">'.$nd_options_role.'</p>
    </div>  


  </div>
  <!--END TESTIMONIAL-->

   ';

   return apply_filters('uds_shortcode_out_filter', $str);
}
//END TESTIMONIAL





//vc
add_action( 'vc_before_init', 'nd_options_testimonial' );
function nd_options_testimonial() {
   vc_map( array(
      "name" => __( "Testimonial", "nd-shortcodes" ),
      "base" => "nd_options_testimonial",
      'description' => __( 'Add single Testimonial', 'nd-shortcodes' ),
      'show_settings_on_create' => true,
      "icon" => plugins_url() . "/nd-shortcodes/shortcodes/thumb/testimonial.jpg",
      "class" => "",
      "category" => __( "ND Shortcodes", "nd-shortcodes"),
      "params" => array(



          array(
            "type" => "textarea",
            "class" => "",
            "heading" => __( "Testimonial", "nd-shortcodes" ),
            "param_name" => "nd_options_testimonial",
            "description" => __( "Insert the testimonial", "nd-shortcodes" )
         ),
          array(
            "type" => "colorpicker",
            "class" => "",
            "heading" => __( "Color", "nd-shortcodes" ),
            "param_name" => "nd_options_color",
            "value" => '#000',
            "description" => __( "Choose testimonial background color", "nd-shortcodes" )
         ),
          array(
            'type' => 'attach_image',
            'heading' => __( 'Image', 'nd-shortcodes' ),
            'param_name' => 'nd_options_image',
            'description' => __( 'Select image from media library.', 'nd-shortcodes' )
         ),
         array(
            "type" => "textfield",
            "class" => "",
            "heading" => __( "Name", "nd-shortcodes" ),
            "param_name" => "nd_options_name",
            'admin_label' => true,
            "description" => __( "Insert the name", "nd-shortcodes" )
         ),
         array(
            "type" => "textfield",
            "class" => "",
            "heading" => __( "Role", "nd-shortcodes" ),
            "param_name" => "nd_options_role",
            "description" => __( "Insert the role", "nd-shortcodes" )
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