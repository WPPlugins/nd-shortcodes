<?php

//START
add_shortcode('nd_options_counter', 'nd_options_shortcode_counter');
function nd_options_shortcode_counter($atts, $content = null)
{  

  $atts = shortcode_atts(
  array(
    'nd_options_class' => '',
    'nd_options_number' => '',
    'nd_options_number_color' => '',
    'nd_options_number_font_size' => '',
    'nd_options_text_align' => '',
  ), $atts);

  $str = '';

  //get variables
  $nd_options_class = $atts['nd_options_class'];
  $nd_options_number = $atts['nd_options_number'];
  $nd_options_number_color = $atts['nd_options_number_color'];
  $nd_options_number_font_size = $atts['nd_options_number_font_size'];
  $nd_options_text_align = $atts['nd_options_text_align'];


  wp_enqueue_script('nd_options_counter_plugin', plugins_url() . '/nd-shortcodes/shortcodes/custom/counter/js/counter.js');


  $str .='
  
  


  <script type="text/javascript">
    //<![CDATA[
    
    jQuery(document).ready(function() {

      //START counter
      jQuery(function ($) {
        
        // start all the timers
        $(".nd_options_counter").each(count);
        
        function count(options) {
            var $this = $(this);
            options = $.extend({}, options || {}, $this.data("countToOptions") || {});
            $this.countTo(options);
        }

      });
      //END counter

    });

    //]]>
  </script>

  ';


  
  
  $str .= '


    <h1 style="text-align:'.$nd_options_text_align.'; color:'.$nd_options_number_color.'; font-size:'.$nd_options_number_font_size.'px; " href="#" class=" nd_options_font_weight_bolder nd_options_counter '.$nd_options_class.' " data-to="'.$nd_options_number.'" data-speed="1000">'.$nd_options_number.'</h1>


  ';

   return apply_filters('uds_shortcode_out_filter', $str);
}
//END





//vc
add_action( 'vc_before_init', 'nd_options_counter' );
function nd_options_counter() {

   vc_map( array(
      "name" => __( "Counter", "nd-shortcodes" ),
      "base" => "nd_options_counter",
      'description' => __( 'Add Counter', 'nd-shortcodes' ),
      'show_settings_on_create' => true,
      "icon" => plugins_url() . "/nd-shortcodes/shortcodes/custom/thumb/counter.jpg",
      "class" => "",
      "category" => __( "ND Shortcodes", "nd-shortcodes"),
      "params" => array(
   

          
          array(
            "type" => "textfield",
            "class" => "",
            "heading" => __( "Number", "nd-shortcodes" ),
            "param_name" => "nd_options_number",
            "description" => __( "Insert number", "nd-shortcodes" )
         ),
          array(
            "type" => "colorpicker",
            "class" => "",
            "heading" => __( "Number Color", "nd-shortcodes" ),
            "param_name" => "nd_options_number_color",
            "value" => '#727475',
            "description" => __( "Choose color for the number", "nd-shortcodes" )
         ),
          array(
            "type" => "textfield",
            "class" => "",
            "heading" => __( "Number Font Size", "nd-shortcodes" ),
            "param_name" => "nd_options_number_font_size",
            "description" => __( "Insert the font size in px ( only numbers )", "nd-shortcodes" )
         ), 
          array(
         'type' => 'dropdown',
          "heading" => __( "Text Align", "nd-shortcodes" ),
          'param_name' => 'nd_options_text_align',
          'value' => array( 'Select Align' => 'left', 'Align Left' => 'left' , 'Align Right' => 'right', 'Align Center' => 'center' ),
          'description' => __( "Select the text align", "nd-shortcodes" )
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