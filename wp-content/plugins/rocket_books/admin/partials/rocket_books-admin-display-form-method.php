<?php

/**
 * Provide a admin area view for the plugin
 *
 * This file is used to markup the admin-facing aspects of the plugin.
 */



  if ( ! defined( 'ABSPATH' )) {
    die;
  }



 if ( isset( $_POST ) && ! empty( $_POST )) {

    //add_option('rbr_test_feild', $_POST['rbr-test-feild']);
    update_option('rbr_test_feild', sanitize_text_field($_POST['rbr-test-feild']));
 }




?>

<!-- This file should primarily consist of HTML with a little bit of PHP. -->
<div class="wrap">
<h1>Rocket Books Settings</h1>

<form method="post" action="">

<table class="form-table" >

<tbody>
   <tr>
       <th scope="row"><label for="rbr-test-feild">Test Feild</label></th>
       <td>
        <input 
            name="rbr-test-feild" 
            type="text" 
            id="rbr-test-feild" 
            value="<?php echo get_option('rbr_test_feild') ?>" 
            class="regular-text" />
        </td>
   </tr>
</tbody>
</table>

    <?php submit_button(); ?>

</form>
</div>



