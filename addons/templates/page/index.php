<?php


//put page on theme
add_action('nicdark_page_nd','nicdark_page');
function nicdark_page() { ?>


	<!--page margin-->
	<?php if ( get_post_meta( get_the_ID(), 'nd_options_meta_box_page_margin', true ) != 1 ) { echo '<div class="nd_options_section nd_options_height_50"></div>'; } ?>

	<!--start nd_options_container-->
	<div class="nd_options_container nd_options_clearfix">

	<?php if(have_posts()) :
	    while(have_posts()) : the_post(); ?>
	        
	        <!--#post-->
	        <div class="nd_options_section" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	       		<!--automatic title-->
	        	<?php if ( get_post_meta( get_the_ID(), 'nd_options_meta_box_page_title', true ) != 1 ) { echo '<h1 class=""><strong>'.get_the_title().'</strong></h1><div class="nd_options_section nd_options_height_20"></div>'; } ?>
	        	
	            <!--start content-->
	            <?php the_content(); ?>
	            <!--end content-->

	        </div>
	        <!--#post-->

	    <?php endwhile; ?>
	<?php endif; ?>


	</div>
	<!--end container-->

	<!--page margin-->
	<?php if ( get_post_meta( get_the_ID(), 'nd_options_meta_box_page_margin', true ) != 1 ) { echo '<div class="nd_options_section nd_options_height_50"></div>'; } ?>

	
<?php }

