<?php

//recover font family and color
$nd_options_customizer_font_family_h = get_option( 'nd_options_customizer_font_family_h', 'Montserrat:400,700' );
$nd_options_font_family_h_array = explode(":", $nd_options_customizer_font_family_h);
$nd_options_font_family_h = str_replace("+"," ",$nd_options_font_family_h_array[0]);
$nd_options_customizer_font_color_h = get_option( 'nd_options_customizer_font_color_h', '#727475' );

//post color
$nd_options_id = get_the_ID(); 
$nd_options_meta_box_post_color = get_post_meta( $nd_options_id, 'nd_options_meta_box_post_color', true );
if ( $nd_options_meta_box_post_color == '' ) { $nd_options_meta_box_post_color = '#000'; }

?>

<!--START  for post-->
<style type="text/css">

    /*SINGLE POST tag link pages and comment*/
    #nd_options_tags_list { margin-top: 20px;  }
    #nd_options_tags_list a { padding: 8px; border: 1px solid #f1f1f1; font-size: 13px; line-height: 13px; display: inline-block; margin: 5px 10px; margin-left: 0px; border-radius: 3px;  }

    #nd_options_link_pages{ letter-spacing: 10px; }

    .nd_options_comments_ul { margin:0px; padding: 0px; list-style: none; }
    .nd_options_comments_ul li { margin:10px 0px; float: left; width: 100%; }
    .nd_options_comments_ul li .children { margin:0px; padding: 10px 40px; list-style: none; }
    .nd_options_comments_ul li .reply a.comment-reply-link { color: #fff; margin-top: 10px; display: inline-block; line-height: 8px; border-radius: 3px; padding: 8px; font-size: 13px; text-transform: uppercase; }
    .nd_options_comments_ul li .comment-author .fn, .nd_options_comments_ul li .comment-author .fn a { font-weight: bold; font-style: normal; }
    .nd_options_comments_ul li .comment-author img { border-radius: 100%; }
    .nd_options_comments_ul li .comment-author { display: table; }
    .nd_options_comments_ul li .comment-author .fn { display: table-cell; vertical-align: middle; padding: 0px 10px; }
    .nd_options_comments_ul li .comment-author .says { display: table-cell; vertical-align: middle; }
    .nd_options_comments_ul li .comment-author img { display: inline; vertical-align: middle; }

    #nd_options_comments_form h3.comment-reply-title, #respond.comment-respond h3.comment-reply-title { font-weight: bolder; margin-bottom: 10px; }
    #respond.comment-respond h3.comment-reply-title { margin-top: 20px; }
    #nd_options_comments_form label, #nd_options_comments_form input[type='text'], #nd_options_comments_form textarea { float: left; width: 100%; }
    #nd_options_comments_form input[type='submit'] { border: 0px; color: #fff; border-radius: 3px; margin-top: 10px; }
    #nd_options_comments_form p { margin: 10px 0px; float: left; width: 100%; }

    #commentform.comment-form label, #commentform.comment-form input[type='text'], #commentform.comment-form textarea { float: left; width: 100%; }
    #commentform.comment-form input[type='submit'] { border: 0px; color: #fff; border-radius: 3px; margin-top: 10px; }
    #commentform.comment-form p { margin: 10px 0px; float: left; width: 100%; }


    /*font and color*/
    #nd_options_tags_list { color: <?php echo $nd_options_customizer_font_color_h;  ?>;  }
    #nd_options_tags_list { font-family: '<?php echo $nd_options_font_family_h; ?>', sans-serif;  }
    
    #nd_options_link_pages a{ font-family: '<?php echo $nd_options_font_family_h; ?>', sans-serif; }
    
    .nd_options_comments_ul li .comment-author .fn, .nd_options_comments_ul li .comment-author .fn a { color: <?php echo $nd_options_customizer_font_color_h;  ?>; }
    .nd_options_comments_ul li .comment-author .fn, .nd_options_comments_ul li .comment-author .fn a { font-family: '<?php echo $nd_options_font_family_h; ?>', sans-serif; }
    .nd_options_comments_ul li .reply a.comment-reply-link { background-color: <?php echo $nd_options_meta_box_post_color; ?>; }
    #nd_options_comments_form input[type='submit'] { background-color: <?php echo $nd_options_meta_box_post_color; ?>; }
    #commentform.comment-form input[type='submit'] { background-color: <?php echo $nd_options_meta_box_post_color; ?>; }


</style>
<!--END css for post-->