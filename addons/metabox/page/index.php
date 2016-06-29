<?php


//START create metabox function
add_action( 'add_meta_boxes', 'nd_options_metabox_pages' );
function nd_options_metabox_pages() {
    add_meta_box( 'nd-options-meta-box-page-id', 'ND Options Page', 'nd_options_metabox_page', 'page', 'normal', 'high' );
}
//END create metabox function


//START adding all metabox
function nd_options_metabox_page()
{


    //include required js
    wp_enqueue_script('iris');

    //values
    global $post;
    $nd_options_values = get_post_custom( $post->ID );

    $nd_options_meta_box_page_color = get_post_meta( get_the_ID(), 'nd_options_meta_box_page_color', true );
    $nd_options_meta_box_page_title = get_post_meta( get_the_ID(), 'nd_options_meta_box_page_title', true ); 
    $nd_options_meta_box_page_margin = get_post_meta( get_the_ID(), 'nd_options_meta_box_page_margin', true ); 

    ?>




    <!--******************************COLOR******************************-->
    <p><strong>Color</strong></p>
    <p><input id="nd_options_colorpicker" type="text" name="nd_options_meta_box_page_color" id="nd_options_meta_box_page_color" value="<?php echo $nd_options_meta_box_page_color; ?>" /></p>
    <p class="description">This color will be used as the background of the button "read more" in the archive page.</p>

    <script type="text/javascript">
      //<![CDATA[
      
      jQuery(document).ready(function($){
          $('#nd_options_colorpicker').iris();
      });

      //]]>
    </script>



   	<!--******************************TITLE******************************-->
    <p><strong>Title</strong></p>
   	<p><input id="nd_options_meta_box_page_title" type="checkbox" <?php if( $nd_options_meta_box_page_title == 1 ) { echo 'checked="checked"'; }  ?> name="nd_options_meta_box_page_title" value="0"/></p>
   	<p class="description">Check if you want to hide the title page.</p>



   	<!--******************************MARGIN TOP/BOTTOM******************************-->
    <p><strong>Margin Top / Bottom</strong></p>
   	<p><input id="nd_options_meta_box_page_margin" type="checkbox" <?php if( $nd_options_meta_box_page_margin == 1 ) { echo 'checked="checked"'; }  ?> name="nd_options_meta_box_page_margin" value="0"/></p>
   	<p class="description">Check if you want to remove the automatic page margin on top and bottom of the page.</p>

    <?php    
}
//END adding all metabox



//START create save metabox
add_action( 'save_post', 'nd_options_meta_box_page_save' );
function nd_options_meta_box_page_save( $post_id )
{

	//save color
    if( isset( $_POST['nd_options_meta_box_page_color'] ) )
        update_post_meta( $post_id, 'nd_options_meta_box_page_color', wp_kses( $_POST['nd_options_meta_box_page_color'], $allowed ) );

    
    //save title
    if( isset( $_POST['nd_options_meta_box_page_title'] ) ){ update_post_meta( $post_id, 'nd_options_meta_box_page_title', 1 );
    }else{ update_post_meta( $post_id, 'nd_options_meta_box_page_title', 0 ); }


    //save margin
    if( isset( $_POST['nd_options_meta_box_page_margin'] ) ){ update_post_meta( $post_id, 'nd_options_meta_box_page_margin', 1 );
    }else{ update_post_meta( $post_id, 'nd_options_meta_box_page_margin', 0 ); }
         
}
//END create save metabox
