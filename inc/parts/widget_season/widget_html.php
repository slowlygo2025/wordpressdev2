<?php defined('ABSPATH') || die("!"); ?>
<div class='mseason'>
    <ul class='season'>
    <?php foreach ($tax_terms as $tax_term) {
        echo '<li><a href="' . esc_attr(get_term_link($tax_term, $taxonomy)) . '" title="' . sprintf(__("View all series in %s"), $tax_term->name) . '" ' . '>' . $tax_term->name . ' <span>' . $tax_term->count . '</span></a></li>';
    } ?>
	</ul>
</div>
<div class='clear'></div>