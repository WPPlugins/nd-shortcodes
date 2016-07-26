<?php

//START
add_shortcode('nd_options_countdown', 'nd_options_shortcode_countdown');
function nd_options_shortcode_countdown($atts, $content = null)
{  

  $atts = shortcode_atts(
  array(
    'nd_options_class' => '',
    'nd_options_date' => '',
    'nd_options_width' => '',
    'nd_options_number_color' => '',
    'nd_options_display_years' => '',
    'nd_options_years_color' => '',
    'nd_options_years_bg_color' => '',
    'nd_options_display_days' => '',
    'nd_options_days_color' => '',
    'nd_options_days_bg_color' => '',
    'nd_options_display_hours' => '',
    'nd_options_hours_color' => '',
    'nd_options_hours_bg_color' => '',
    'nd_options_display_minutes' => '',
    'nd_options_minutes_color' => '',
    'nd_options_minutes_bg_color' => '',
    'nd_options_display_seconds' => '',
    'nd_options_seconds_color' => '',
    'nd_options_seconds_bg_color' => '',
  ), $atts);

  $str = '';

  //get variables
  $nd_options_class = $atts['nd_options_class'];
  $nd_options_date = $atts['nd_options_date'];
  $nd_options_width = $atts['nd_options_width'];
  $nd_options_number_color = $atts['nd_options_number_color'];
  $nd_options_display_years = $atts['nd_options_display_years'];
  $nd_options_years_color = $atts['nd_options_years_color'];
  $nd_options_years_bg_color = $atts['nd_options_years_bg_color'];
  $nd_options_display_days = $atts['nd_options_display_days'];
  $nd_options_days_color = $atts['nd_options_days_color'];
  $nd_options_days_bg_color = $atts['nd_options_days_bg_color'];
  $nd_options_display_hours = $atts['nd_options_display_hours'];
  $nd_options_hours_color = $atts['nd_options_hours_color'];
  $nd_options_hours_bg_color = $atts['nd_options_hours_bg_color'];
  $nd_options_display_minutes = $atts['nd_options_display_minutes'];
  $nd_options_minutes_color = $atts['nd_options_minutes_color'];
  $nd_options_minutes_bg_color = $atts['nd_options_minutes_bg_color'];
  $nd_options_display_seconds = $atts['nd_options_display_seconds'];
  $nd_options_seconds_color = $atts['nd_options_seconds_color'];
  $nd_options_seconds_bg_color = $atts['nd_options_seconds_bg_color'];

  //display
  if ( $nd_options_display_years != 'yes' ) { $nd_options_display_years = 'nd_options_display_none'; }
  if ( $nd_options_display_days != 'yes' ) { $nd_options_display_days = 'nd_options_display_none'; }
  if ( $nd_options_display_hours != 'yes' ) { $nd_options_display_hours = 'nd_options_display_none'; }
  if ( $nd_options_display_minutes != 'yes' ) { $nd_options_display_minutes = 'nd_options_display_none'; }
  if ( $nd_options_display_seconds != 'yes' ) { $nd_options_display_seconds = 'nd_options_display_none'; }

  //translate
  $nd_options_text_years = __('YEARS','nd-shortcodes');
  $nd_options_text_days = __('DAYS','nd-shortcodes');
  $nd_options_text_hours = __('HOURS','nd-shortcodes');
  $nd_options_text_minutes = __('MINUTES','nd-shortcodes');
  $nd_options_text_seconds = __('SECONDS','nd-shortcodes');

  //add script
  wp_enqueue_script('nd_options_countdown_plugin', plugins_url() . '/nd-shortcodes/shortcodes/custom/countdown/js/countdown.js');


  $str .='
  
  


  <script type="text/javascript">
    //<![CDATA[
    
    jQuery(document).ready(function() {

      //START counter
      jQuery(function ($) {
        
        //variables
        var nd_options_end_date = "'.$nd_options_date.'";
        var nd_options_width = "'.$nd_options_width.'";
        
        //insert the class nd_options_display_none in the var if you wnat to hide the visualization
        var nd_options_display_years = "'.$nd_options_display_years.'";
        var nd_options_display_days = "'.$nd_options_display_days.'";
        var nd_options_display_hours = "'.$nd_options_display_hours.'";
        var nd_options_display_minutes = "'.$nd_options_display_minutes.'";
        var nd_options_display_seconds = "'.$nd_options_display_seconds.'";

        //call
        $(".nd_options_countdown").countdown({
          date: nd_options_end_date,
          render: function(data) {
            $(this.el).html("<div class=\" '.$nd_options_class.' nd_options_section nd_options_text_align_center \"><!--***START 1***--><div class=\" nd_options_width_100_percentage_iphone_port "+ nd_options_width +" "+ nd_options_display_years +"  \"><h1 style=\" color: '.$nd_options_number_color.' \" class=\" nd_options_margin_0_important nd_options_font_size_40 nd_options_padding_20_0 \">"+ this.leadingZeros(data.years, 2) +"</h1><h5 style=\" color: '.$nd_options_years_color.'; background-color: '.$nd_options_years_bg_color.' \" class=\" nd_options_margin_0_important nd_options_display_inline_block nd_options_padding_5 nd_options_border_radius_3 \" >'.$nd_options_text_years.'</h5></div><!--***START 2***--><div class=\" nd_options_width_100_percentage_iphone_port "+ nd_options_width +" "+ nd_options_display_days +"  \"><h1 style=\" color: '.$nd_options_number_color.' \" class=\" nd_options_margin_0_important nd_options_font_size_40 nd_options_padding_20_0 \">"+ this.leadingZeros(data.days, 3) +"</h1><h5 style=\" color: '.$nd_options_days_color.'; background-color: '.$nd_options_days_bg_color.' \" class=\" nd_options_margin_0_important nd_options_display_inline_block nd_options_padding_5 nd_options_border_radius_3 \" >'.$nd_options_text_days.'</h5></div><!--***START 3***--><div class=\" nd_options_width_100_percentage_iphone_port "+ nd_options_width +" "+ nd_options_display_hours +"  \"><h1 style=\" color: '.$nd_options_number_color.' \" class=\" nd_options_margin_0_important nd_options_font_size_40 nd_options_padding_20_0 \">"+ this.leadingZeros(data.hours, 2) +"</h1><h5 style=\" color: '.$nd_options_hours_color.'; background-color: '.$nd_options_hours_bg_color.' \" class=\" nd_options_margin_0_important nd_options_display_inline_block nd_options_padding_5 nd_options_border_radius_3 \" >'.$nd_options_text_hours.'</h5></div><!--***START 4***--><div class=\" nd_options_width_100_percentage_iphone_port "+ nd_options_width +" "+ nd_options_display_minutes +"  \"><h1 style=\" color: '.$nd_options_number_color.' \" class=\" nd_options_margin_0_important nd_options_font_size_40 nd_options_padding_20_0 \">"+ this.leadingZeros(data.min, 2) +"</h1><h5 style=\" color: '.$nd_options_minutes_color.'; background-color: '.$nd_options_minutes_bg_color.' \" class=\" nd_options_margin_0_important nd_options_display_inline_block nd_options_padding_5 nd_options_border_radius_3 \" >'.$nd_options_text_minutes.'</h5></div><!--***START 5***--><div class=\" nd_options_width_100_percentage_iphone_port "+ nd_options_width +"  "+ nd_options_display_seconds +"  \"><h1 style=\" color: '.$nd_options_number_color.' \" class=\" nd_options_margin_0_important nd_options_font_size_40 nd_options_padding_20_0 \">"+ this.leadingZeros(data.sec, 2) +"</h1><h5 style=\" color: '.$nd_options_seconds_color.'; background-color: '.$nd_options_seconds_bg_color.' \" class=\" nd_options_margin_0_important nd_options_display_inline_block nd_options_padding_5 nd_options_border_radius_3 \" >'.$nd_options_text_seconds.'</h5></div></div>");
          }
        });

      });
      //END counter

    });

    //]]>
  </script>

  ';


  $str .= '<div class="nd_options_countdown"></div>';

   return apply_filters('uds_shortcode_out_filter', $str);
}
//END





//vc
add_action( 'vc_before_init', 'nd_options_countdown' );
function nd_options_countdown() {

   vc_map( array(
      "name" => __( "Countdown", "nd-shortcodes" ),
      "base" => "nd_options_countdown",
      'description' => __( 'Add Countdown', 'nd-shortcodes' ),
      'show_settings_on_create' => true,
      "icon" => plugins_url() . "/nd-shortcodes/shortcodes/custom/thumb/countdown.jpg",
      "class" => "",
      "category" => __( "ND Shortcodes", "nd-shortcodes"),
      "params" => array(
   
        array(
            "type" => "textfield",
            "class" => "",
            "heading" => __( "Date", "nd-shortcodes" ),
            "param_name" => "nd_options_date",
            "description" => __( "Insert date in this format: June 06, 2017", "nd-shortcodes" )
         ),
        array(
         'type' => 'dropdown',
          "heading" => __( "Width", "nd-shortcodes" ),
          'param_name' => 'nd_options_width',
          'value' => array( __( 'Select Width', 'nd-shortcodes' ) => 'nd_options_width_100_percentage nd_options_float_left', __( '20 %', 'nd-shortcodes' ) => 'nd_options_width_20_percentage nd_options_float_left', __( '25 %', 'nd-shortcodes' ) => 'nd_options_width_25_percentage nd_options_float_left', __( '33 %', 'nd-shortcodes' ) => 'nd_options_width_33_percentage nd_options_float_left', __( '50 %', 'nd-shortcodes' ) => 'nd_options_width_50_percentage nd_options_float_left', __( '100 %', 'nd-shortcodes' ) => 'nd_options_width_100_percentage nd_options_float_left' ),
          'description' => __( "Select the width for counter grid", "nd-shortcodes" )
         ),
        array(
            "type" => "colorpicker",
            "class" => "",
            "heading" => __( "Number Color", "nd-shortcodes" ),
            "param_name" => "nd_options_number_color",
            "description" => __( "Choose number text color", "nd-shortcodes" )         
        ),


        //years
        array(
          'type' => 'checkbox',
          'heading' => __( 'Display Years', 'nd-shortcodes' ),
          'param_name' => 'nd_options_display_years',
          'value' => array( __( 'Yes', 'nd-shortcodes' ) => 'yes' ),
          'description' => __( 'Check if you want to display years', 'nd-shortcodes' ),
        ), 
        array(
            "type" => "colorpicker",
            "class" => "",
            "heading" => __( "Years Text Color", "nd-shortcodes" ),
            "param_name" => "nd_options_years_color",
            "description" => __( "Choose text color for years", "nd-shortcodes" ),
            'dependency' => array( 'element' => 'nd_options_display_years', 'value' => array( 'yes' ) )         
        ),
        array(
            "type" => "colorpicker",
            "class" => "",
            "heading" => __( "Years Bg Color", "nd-shortcodes" ),
            "param_name" => "nd_options_years_bg_color",
            "description" => __( "Choose bg color for years", "nd-shortcodes" ),
            'dependency' => array( 'element' => 'nd_options_display_years', 'value' => array( 'yes' ) )         
        ),




        //days
        array(
          'type' => 'checkbox',
          'heading' => __( 'Display Days', 'nd-shortcodes' ),
          'param_name' => 'nd_options_display_days',
          'value' => array( __( 'Yes', 'nd-shortcodes' ) => 'yes' ),
          'description' => __( 'Check if you want to display days', 'nd-shortcodes' ),
        ), 
        array(
            "type" => "colorpicker",
            "class" => "",
            "heading" => __( "Days Text Color", "nd-shortcodes" ),
            "param_name" => "nd_options_days_color",
            "description" => __( "Choose text color for days", "nd-shortcodes" ),
            'dependency' => array( 'element' => 'nd_options_display_days', 'value' => array( 'yes' ) )         
        ),
        array(
            "type" => "colorpicker",
            "class" => "",
            "heading" => __( "Days Bg Color", "nd-shortcodes" ),
            "param_name" => "nd_options_days_bg_color",
            "description" => __( "Choose bg color for days", "nd-shortcodes" ),
            'dependency' => array( 'element' => 'nd_options_display_days', 'value' => array( 'yes' ) )         
        ),



        //hours
        array(
          'type' => 'checkbox',
          'heading' => __( 'Display Hours', 'nd-shortcodes' ),
          'param_name' => 'nd_options_display_hours',
          'value' => array( __( 'Yes', 'nd-shortcodes' ) => 'yes' ),
          'description' => __( 'Check if you want to display hours', 'nd-shortcodes' ),
        ), 
        array(
            "type" => "colorpicker",
            "class" => "",
            "heading" => __( "Hours Text Color", "nd-shortcodes" ),
            "param_name" => "nd_options_hours_color",
            "description" => __( "Choose text color for hours", "nd-shortcodes" ),
            'dependency' => array( 'element' => 'nd_options_display_hours', 'value' => array( 'yes' ) )         
        ),
        array(
            "type" => "colorpicker",
            "class" => "",
            "heading" => __( "Hours Bg Color", "nd-shortcodes" ),
            "param_name" => "nd_options_hours_bg_color",
            "description" => __( "Choose bg color for hours", "nd-shortcodes" ),
            'dependency' => array( 'element' => 'nd_options_display_hours', 'value' => array( 'yes' ) )         
        ),



        //minutes
        array(
          'type' => 'checkbox',
          'heading' => __( 'Display Minutes', 'nd-shortcodes' ),
          'param_name' => 'nd_options_display_minutes',
          'value' => array( __( 'Yes', 'nd-shortcodes' ) => 'yes' ),
          'description' => __( 'Check if you want to display minutes', 'nd-shortcodes' ),
        ), 
        array(
            "type" => "colorpicker",
            "class" => "",
            "heading" => __( "Minutes Text Color", "nd-shortcodes" ),
            "param_name" => "nd_options_minutes_color",
            "description" => __( "Choose text color for minutes", "nd-shortcodes" ),
            'dependency' => array( 'element' => 'nd_options_display_minutes', 'value' => array( 'yes' ) )         
        ),
        array(
            "type" => "colorpicker",
            "class" => "",
            "heading" => __( "Minutes Bg Color", "nd-shortcodes" ),
            "param_name" => "nd_options_minutes_bg_color",
            "description" => __( "Choose bg color for minutes", "nd-shortcodes" ),
            'dependency' => array( 'element' => 'nd_options_display_minutes', 'value' => array( 'yes' ) )         
        ),


        //seconds
        array(
          'type' => 'checkbox',
          'heading' => __( 'Display Seconds', 'nd-shortcodes' ),
          'param_name' => 'nd_options_display_seconds',
          'value' => array( __( 'Yes', 'nd-shortcodes' ) => 'yes' ),
          'description' => __( 'Check if you want to display seconds', 'nd-shortcodes' ),
        ), 
        array(
            "type" => "colorpicker",
            "class" => "",
            "heading" => __( "Seconds Text Color", "nd-shortcodes" ),
            "param_name" => "nd_options_seconds_color",
            "description" => __( "Choose text color for seconds", "nd-shortcodes" ),
            'dependency' => array( 'element' => 'nd_options_display_seconds', 'value' => array( 'yes' ) )         
        ),
        array(
            "type" => "colorpicker",
            "class" => "",
            "heading" => __( "Seconds Bg Color", "nd-shortcodes" ),
            "param_name" => "nd_options_seconds_bg_color",
            "description" => __( "Choose bg color for seconds", "nd-shortcodes" ),
            'dependency' => array( 'element' => 'nd_options_display_seconds', 'value' => array( 'yes' ) )         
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