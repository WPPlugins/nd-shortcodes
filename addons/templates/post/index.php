<?php


//put post on theme
add_action('nicdark_single_nd','nicdark_single');
function nicdark_single() { ?>


<?php include "style-1/index.php"; ?>


<?php 
    
$nd_options_meta_box_post_header_img = get_post_meta( get_the_ID(), 'nd_options_meta_box_post_header_img', true );
$nd_options_meta_box_post_header_img_title = get_post_meta( get_the_ID(), 'nd_options_meta_box_post_header_img_title', true );
$nd_options_meta_box_post_header_img_position = get_post_meta( get_the_ID(), 'nd_options_meta_box_post_header_img_position', true );

if ( $nd_options_meta_box_post_header_img != '' ) { ?>  


    <div class="nd_options_section nd_options_background_size_cover <?php echo $nd_options_meta_box_post_header_img_position ?>" style="background-image:url(<?php echo $nd_options_meta_box_post_header_img; ?>);">

        <div class="nd_options_section nd_options_bg_greydark_alpha_gradient_2">

            <!--start nd_options_container-->
            <div class="nd_options_container nd_options_clearfix">


                <div class="nd_options_section nd_options_height_200"></div>

                <div class="grid grid_12">

                    <strong class="nd_options_color_white nd_options_font_size_60 nd_options_first_font"><?php echo $nd_options_meta_box_post_header_img_title; ?></strong>
                    <div class="nd_options_section nd_options_height_20"></div>

                </div>

            </div>
            <!--end container-->

        </div>

    </div>

<?php } ?>


<!--post margin-->
<?php if ( get_post_meta( get_the_ID(), 'nd_options_meta_box_post_margin', true ) != 1 ) { echo '<div class="nd_options_section nd_options_height_50"></div>'; } ?>


<!--start nd_options_container-->
<div class="nd_options_container nd_options_clearfix">

<?php if(have_posts()) :
    while(have_posts()) : the_post(); ?>
        
        <!--#post-->
        <div class="nd_options_section" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

            <!--automatic title-->
            <?php if ( get_post_meta( get_the_ID(), 'nd_options_meta_box_post_title', true ) != 1 ) { echo '<h1 class=""><strong>'.get_the_title().'</strong></h1><div class="nd_options_section nd_options_height_20"></div>'; } ?>

            <!--start content-->
            <?php the_content(); ?>
            <!--end content-->

        </div>
        <!--#post-->


        <div class="nd_options_section">

             
            <?php $args = array(
                'before'           => '<!--link pagination--><div id="nd_options_link_pages" class="nd_options_section"><p class="nd_options_margin_top_20 nd_options_first_font nd_options_color_greydark">',
                'after'            => '</p></div><!--end link pagination-->',
                'link_before'      => '',
                'link_after'       => '',
                'next_or_number'   => 'number',
                'nextpagelink'     => __('Next page', 'nd-shortcodes'),
                'previouspagelink' => __('Previous page', 'nd-shortcodes'),
                'pagelink'         => '%',
                'echo'             => 1
            ); ?>
            <?php wp_link_pages( $args ); ?>

        
            <?php if(has_tag()) { ?>  
                <!--tag-->
                <div id="nd_options_tags_list" class="nd_options_section">
                     <?php the_tags( 'Tags : &nbsp&nbsp','',''); ?>
                </div>
                <!--END tag-->
            <?php } ?>
            

            <?php comments_template(); ?>
            

        </div>



    
    <?php endwhile; ?>
<?php endif; ?>


</div>
<!--end container-->


<!--post margin-->
<?php if ( get_post_meta( get_the_ID(), 'nd_options_meta_box_post_margin', true ) != 1 ) { echo '<div class="nd_options_section nd_options_height_50"></div>'; } ?>

	
<?php }