<?php

/**
 * Provide a admin area view for the plugin
 *
 * This file is used to markup the admin-facing aspects of the plugin.
 *
 * @link       https://booskills.com/bisma
 * @since      1.0.0
 *
 * @package    Rocket_books
 * @subpackage Rocket_books/admin/partials
 */

?>


<div class="wrap">

    <h1><?php echo get_admin_page_title(); ?></h1>
<?php  settings_errors(); ?>
<form method="post" action="options.php ">
<!--     // DISPLAY SECTIONS--->
    
    <?php  
        
       // Security 
       settings_fields('rbr-settings-page-optoins-group');


       // Display section
       do_settings_sections('rbr-settings-page');

    ?>



    <?php submit_button(); ?>

</form>
</div>



