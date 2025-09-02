<?php defined("ABSPATH") || die("!"); ?>
<p>
    <label for="ts-season-widget-ftitle">Title:</label> 
    <input id="ts-season-widget-ftitle" class="widefat" name="<?php echo esc_attr($name_field_name); ?>" type="text" value="<?php echo esc_attr($name); ?>" />
</p>
<p>
    <label for="ts-season-widget-fsort">Sort by:</label>  
    <select id="ts-season-widget-fsort" class="widefat" name="<?php echo esc_attr($sort_field_name); ?>">
        <?php foreach($sort_values as $k => $v){ ?>
            <option value="<?php echo esc_attr($k); ?>"<?php if ($k == $sort) echo " selected"; ?>><?php echo esc_html($v); ?></option>
        <?php } ?>
    </select>
</p>