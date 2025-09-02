<?php defined("ABSPATH") || die("!"); ?>

<div class='serieslist'><ul>
    <?php 
    while ($new_series->have_posts()): 
        $new_series->the_post();?>
        <li>
            <div class="imgseries">
                <a class="series" href="<?php the_permalink()?>" rel="<?php the_ID();?>"><?php echo GOV_anime::get_post_thumbnail(get_the_ID(), "medium", 80, 56);?></a>
            </div>
        <div class="leftseries">
            <h4><a class="series" href="<?php the_permalink()?>" rel="<?php the_ID();?>"><?php the_title();?></a></h4>
            <?php echo get_the_term_list(get_the_ID(), 'genres', '<span><b>' . GOV_lang::get('series_info_genres_label') . '</b>: ', ', ', '</span>'); ?>
            <span>
                <?php 
                $studio = strip_tags(get_the_term_list(get_the_ID(), 'studio', '', ', ', ''));
                if ($studio) {
                    echo $studio;
                } else {
                    echo get_post_meta(get_the_ID(), 'ero_tayang', true);
                }?>
            </span>
        </div>
        </li>
    <?php endwhile; ?>
    </ul>
</div>