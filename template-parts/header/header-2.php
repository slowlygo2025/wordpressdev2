<div class="th mngentwo">
	<div class="centernav bound">
		<div id="menutwo">
			<div class="toggler"><i class="fa fa-bars" aria-hidden="true"></i></div>

			<div class="inmenu" itemscope="itemscope" itemtype="http://schema.org/SiteNavigationElement" role="navigation">
				<?php 
					$nav_menu = wp_nav_menu(array('theme_location'=>'main', 'container'=>'', 'link_before'=>'<span itemprop="name">','link_after'=>'</span>','fallback_cb' => '', 'echo' => 0)); 
					if(empty($nav_menu))
						$nav_menu = '<ul>'.wp_list_categories(array('show_option_all'=>__('Home', 'dp'), 'title_li'=>'', 'echo'=>0)).'</ul>';
					echo $nav_menu;
				?>
			</div>
		</div>
		
		<header class="mainheader" role="banner" itemscope itemtype="http://schema.org/WPHeader">
			<div class="site-branding logox">
			<?php
			$topmenu = wp_nav_menu( array( 'theme_location' => 'top','fallback_cb' => '','echo' => '0' ) );
			$logo = get_option('logo'); 
			$lightlogo = get_option('logox');
			if($logo) { if(is_home()){ ?>
				<h1 class="logos">
					<a title="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?> - <?php echo esc_attr( get_bloginfo( 'description', 'display' ) ); ?>" itemprop="url" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img itemprop="image" src="<?php echo $logo; ?>" alt="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?> - <?php echo esc_attr( get_bloginfo( 'description', 'display' ) ); ?>"><span class="hdl"><?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?> - <?php echo esc_attr( get_bloginfo( 'description', 'display' ) ); ?></span></a>
				</h1>
				<?php } else { ?>
				<span class="logos">
					<a title="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?> - <?php echo esc_attr( get_bloginfo( 'description', 'display' ) ); ?>" itemprop="url" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img itemprop="image" src="<?php echo $logo; ?>" alt="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?> - <?php echo esc_attr( get_bloginfo( 'description', 'display' ) ); ?>"><span class="hdl"><?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?> - <?php echo esc_attr( get_bloginfo( 'description', 'display' ) ); ?></span></a>
				</span>
				<?php } } ?>
				<meta itemprop="name" content="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>" />
			</div>
		</header>

		<div class="searchx searchdesk<?php if($topmenu){echo ' topcon';}?>">
			<form action="<?php bloginfo('url'); ?>/" id="form" method="get" itemprop="potentialAction" itemscope itemtype="http://schema.org/SearchAction">
				<meta itemprop="target" content="<?php bloginfo('url'); ?>/?s={query}"/>
				<input id="s" itemprop="query-input" class="search-live" type="text" placeholder="<?php echo GOV_lang::get('search_placeholder_label');?>" name="s"/>
				<button type="submit" id="submitsearch"><i class="fas fa-search" aria-hidden="true"></i></button>
			</form>
		</div>
		<?php if(get_option('disable_surprise')!=='0'){ ?>
			<a href="<?php bloginfo('url'); ?>/random" class="surprise"><i class="far fa-star" aria-hidden="true"></i> <span><?php echo GOV_lang::get('surprise_me_label');?></span></a>
		<?php } ?>
		<span class="twoscmob"><i class="fas fa-search" aria-hidden="true"></i></span>
	</div>
</div>