<?php


//put post on theme
add_action('nicdark_comments_nd','nicdark_comments');
function nicdark_comments() { ?>


<?php if ( have_comments() ) : ?>

    <!--START comment-->
    <div id="nd_options_comments" class="nd_options_section nd_options_margin_top_50">

        <h3 class=""><strong><?php comments_number(__('No Comments','nd-shortcodes'),__('One Comment','nd-shortcodes'),__( '% Comments','nd-shortcodes') );?></strong></h3>
        
        <div class="nd_options_section nd_options_height_10"></div>
    
        <ul class="nd_options_comments_ul">
            <?php wp_list_comments(); ?>
        </ul>

        <!--start navigation comment-->
        <div class="navigation">
            <div class="alignleft"><?php previous_comments_link() ?></div>
            <div class="alignright"><?php next_comments_link() ?></div>
        </div>
        <!--end navigation comment-->

        <?php if ( comments_open() ) : ?>
            
            <!--START comment form-->
            <div id="nd_options_comments_form" class="nd_options_section nd_options_margin_top_20">
                <?php comment_form(); ?>
            </div>
            <!--END comment form-->

        <?php endif; ?>


    </div>
    <!--END comment-->

<?php else : ?>
    
    
    <?php if ( comments_open() ) : ?>

        <!--START comment form-->
        <div id="nd_options_comments_form" class="nd_options_section nd_options_margin_top_20">
            <?php comment_form(); ?>
        </div>
        <!--END comment form-->

    <?php endif;


endif; ?>

	
<?php }

