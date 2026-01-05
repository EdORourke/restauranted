<?php 

function rd_enqueue()
{
    wp_register_style('rd_google_robot', 'https://fonts.googleapis.com/css2?family=Crimson+Text:ital,wght@0,400;0,600;0,700;1,400;1,600;1,700&family=EB+Garamond:ital,wght@0,400..800;1,400..800&family=Parisienne&display=swap', [], null);
    //wp_register_style('rd_boots_icons', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css', [], null);
    wp_register_style('rd_theme', get_theme_file_uri('assets/public/index.css'), [], null);

    wp_enqueue_style('rd_google_robot');
   // wp_enqueue_style('rd_boots_icons');
    wp_enqueue_style('rd_theme');

    wp_register_script('rd_js_functions', get_theme_file_uri('assets/public/functions.js'));
    wp_enqueue_script('rd_js_functions');

 
  
    

}