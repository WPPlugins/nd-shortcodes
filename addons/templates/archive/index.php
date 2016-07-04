<?php


//put page on theme
add_action('nicdark_archive_nd','nicdark_archive_content');
function nicdark_archive_content() { ?>


<!--start section-->
<div class="nd_options_section nd_options_bg_grey nd_options_border_bottom_1_solid_grey">

    <!--start nd_options_container-->
    <div class="nd_options_container nd_options_clearfix">

    	<div class="nd_options_grid_12">

    		<div class="nd_options_section nd_options_height_150"></div>

    		<?php if (is_category()): ?>
				<h1 class="nd_options_font_size_60 nd_options_font_size_40_all_iphone nd_options_line_height_40_all_iphone"><strong><?php _e('Category','nd-shortcodes'); ?></strong></h1>
				<div class="nd_options_section nd_options_height_10"></div>
				<h3 class="nd_options_color_grey"><?php single_cat_title(); ?></h3>
			<?php elseif (is_tag()): ?>
				<h1 class="nd_options_font_size_60 nd_options_font_size_40_all_iphone nd_options_line_height_40_all_iphone"><strong><?php _e('Tag','nd-shortcodes'); ?></strong></h1>
				<div class="nd_options_section nd_options_height_10"></div>
				<h3 class="nd_options_color_grey"><?php single_tag_title() ?></h3>
			<?php elseif (is_month()): ?>
				<h1 class="nd_options_font_size_60 nd_options_font_size_40_all_iphone nd_options_line_height_40_all_iphone"><strong><?php _e('Archive for','nd-shortcodes'); ?></strong></h1>
				<div class="nd_options_section nd_options_height_10"></div>
				<h3 class="nd_options_color_grey"><?php single_month_title(' '); ?></h3>
			<?php elseif (is_author()): ?>
				<h1 class="nd_options_font_size_60 nd_options_font_size_40_all_iphone nd_options_line_height_40_all_iphone"><strong><?php _e('Author','nd-shortcodes'); ?></strong></h1>
				<div class="nd_options_section nd_options_height_10"></div>
				<h3 class="nd_options_color_grey"><?php the_author(); ?></h3>
			<?php elseif (is_search()): ?>
				<h1 class="nd_options_font_size_60 nd_options_font_size_40_all_iphone nd_options_line_height_40_all_iphone"><strong><?php _e('Search for','nd-shortcodes'); ?></strong></h1>
				<div class="nd_options_section nd_options_height_10"></div>
				<h3 class="nd_options_color_grey">" <?php the_search_query(); ?> "</h3>
			<?php else: ?>
				<h1 class="nd_options_font_size_60 nd_options_font_size_40_all_iphone nd_options_line_height_40_all_iphone"><strong><?php _e('Archive','nd-shortcodes'); ?></strong></h1>
			<?php endif ?>

    		<div class="nd_options_section nd_options_height_20"></div>

    	</div>

    </div>
    <!--end container-->

</div>
<!--end section-->


<div class="nd_options_section nd_options_height_50"></div>


<!--start section-->
<div class="nd_options_section">

    <!--start nd_options_container-->
    <div class="nd_options_container nd_options_clearfix">

	
		<!--start all posts previews-->
    	<div class="nd_options_grid_8">
    	
    		<?php if(have_posts()) : ?>
				
				<?php while(have_posts()) : the_post(); ?>
					
					

					<!--#post-->
					<div id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

						<!--START PREVIEW-->
						<?php if (has_post_thumbnail()): ?>
							<div class="nd_options_section nd_options_image_archive">
								<?php the_post_thumbnail(); ?>
							</div>
						<?php endif ?>

						<div class="nd_options_section ">
							<div id="nd_options_bg_date_archive" class="nd_options_width_15_percentage nd_options_width_100_percentage_all_iphone nd_options_float_left nd_options_bg_orange nd_options_text_align_center">
								<div class="nd_options_section nd_options_height_30"></div>
								<h1 class="nd_options_font_size_40 nd_options_color_white"><?php the_time('j') ?></h1>
								<h4 class="nd_options_color_white"><?php the_time('M') ?></h4>
								<div class="nd_options_section nd_options_height_30"></div>
							</div>
							<div class="nd_options_width_85_percentage nd_options_width_100_percentage_all_iphone nd_options_float_left nd_options_padding_20 nd_options_box_sizing_border_box">
								<h2><a class="nd_options_color_greydark nd_options_first_font" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>

								<div class="nd_options_section nd_options_margin_top_10 nd_options_margin_bottom_10 nd_options_padding_8 nd_options_bg_grey nd_options_border_1_solid_grey nd_options_border_radius_3 nd_options_box_sizing_border_box">
									<p class="nd_options_font_size_13"><strong><?php _e('Author','nd-shortcodes'); ?> : </strong><?php the_author_posts_link(); ?><strong class="nd_options_margin_left_10"><?php _e('Comments','nd-shortcodes'); ?> : </strong> <?php comments_number(__('No Comments','nd-shortcodes'),__('One Comment','nd-shortcodes'),__( '% Comments','nd-shortcodes') );?></p>	
								</div>

								<?php the_excerpt(); ?>
							</div>
						</div>
						<!--END PREVIEW-->

					</div>
					<!--#post-->

					<div class="nd_options_section nd_options_height_50"></div>


						
				<?php endwhile; ?>
			<?php endif; ?>



			<!--START pagination-->
			<div class="nd_options_section">

				<?php

		    	the_posts_pagination( array(
					'prev_text'          => __( 'Prev', 'nd-shortcodes' ),
					'next_text'          => __( 'Next', 'nd-shortcodes' ),
					'before_page_number' => '<span class="meta-nav screen-reader-text">' . __( 'Page', 'nd-shortcodes' ) . ' </span>',
				) );

				?>

				<div class="nd_options_section nd_options_height_50"></div>
			</div>
			<!--END pagination-->


    	</div>
    	<!--end all posts previews-->

 
    	<!--sidebar-->
    	<div class="nd_options_grid_4">
    		<?php if ( ! get_sidebar( 'nd_options_sidebar' ) ) : ?><?php endif ?>
    		<div class="nd_options_section nd_options_height_50"></div>
    	</div>
    	<!--end sidebar-->

    	
	</div>
	<!--end container-->

</div>
<!--end section-->
	
<?php }

