<?php get_header();?>
<?php get_template_part( 'template-parts/single-top' );?>
<div class="site-content container">
	<div class="row">
		<div class="<?php if( get_post_meta($post->ID, 'post_layout', true) == '3' ){ echo 'col-lg-12'; }else{ echo 'col-lg-9'; }?>">
			<div class="content-area">
				<main class="site-main">
				<?php if( wpjam_theme_get_setting('single_top_ad') ){ ?>
				<div class="autumn-single-top-a-d">
					<?php echo wpjam_theme_get_setting('single_top_ad'); ?>
				</div>
				<?php }?>
				<article class="type-post post">
				<header class="entry-header">
				<div class="entry-category"><?php the_category(' '); ?></div>
				<h1 class="entry-title"><?php the_title(); ?></h1>
				</header>
				<div class="entry-action">
					<div>
						<a class="view" href="<?php the_permalink(); ?>"><i class="iconfont icon-shijian"></i><span class="count"><?php the_time('Y-m-d') ?></span></a>
						<?php wpjam_post_like_button(get_the_ID());?>
						<a class="view" href="<?php the_permalink(); ?>"><i class="iconfont icon-liulan"></i><span class="count"><?php echo wpjam_get_post_views(get_the_ID()); ?></span></a>
						<a class="comment" href="<?php the_permalink(); ?>#comments"><i class="iconfont icon-pinglun"></i><span class="count"><?php echo get_post($post->ID)->comment_count; ?></span></a>
						<?php edit_post_link('[编辑文章]'); ?>
					</div>
					<div>
						<a class="share" href="<?php the_permalink(); ?>" data-url="<?php the_permalink(); ?>" data-title="<?php the_title(); ?>" data-thumbnail="<?php echo wpjam_get_post_thumbnail_url($post,array(150,150), $crop=1);?>" data-image="<?php echo wpjam_get_post_thumbnail_url($post,array(1130,848), $crop=1);?>">
						<i class="iconfont icon-icon_share_normal"></i>
						<span>Share</span>
						</a>
					</div>
				</div>
				<div class="entry-wrapper">
					<div class="entry-content u-clearfix">
					<?php while( have_posts() ): the_post(); ?>
						<?php the_content();?>
					<?php endwhile; ?>
					</div>
					<?php if( wpjam_theme_get_setting('single_tag') ) : ?>
					<div class="entry-tags">
						<?php the_tags('标签：', ' · ', ''); ?>
					</div>
					<?php endif; ?>
					<div class="entry-share">
						<a rel="nofollow" href="https://service.weibo.com/share/share.php?url=<?php the_permalink(); ?>&amp;type=button&amp;language=zh_cn&amp;title=<?php the_title_attribute(); ?>&amp;pic=<?php echo wpjam_get_post_thumbnail_url($post,array(840,520), $crop=1);?>&amp;searchPic=true" target="_blank"><i class="iconfont icon-weibo"></i></a>
						<a rel="nofollow" href="https://connect.qq.com/widget/shareqq/index.html?url=<?php the_permalink(); ?>&amp;title=<?php the_title_attribute(); ?>&amp;pics=<?php echo wpjam_get_post_thumbnail_url($post,array(840,520), $crop=1);?>&amp;summary=<?php echo mb_strimwidth(strip_tags(apply_filters('the_content', $post->post_content)), 0, 200,"……"); ?>" target="_blank"><i class="iconfont icon-QQ"></i></a>
						<a href="javascript:;" data-module="miPopup" data-selector="#post_qrcode" class="weixin"><i class="iconfont icon-weixin"></i></a>
						<!--a href="#" target="_blank"> <i class="iconfont icon-dashang1"></i></a-->
						<?php wpjam_post_like_button(get_the_ID());?>
					</div>
				</div>
				</article>
				<?php if( wpjam_theme_get_setting('single_bottom_ad') ){ ?>
				<div class="autumn-single-bottom-a-d">
					<?php echo wpjam_theme_get_setting('single_bottom_ad'); ?>
				</div>
				<?php }?>
				<?php if( wpjam_theme_get_setting('xintheme_author') ) : ?>
				<div class="about-author">
					<div class="author-image">
						<?php echo get_avatar( get_the_author_meta('ID'), '200' );?>	
					</div>
					<div class="author-info">
						<h4 class="author-name">
						<a href="<?php echo get_author_posts_url( get_the_author_meta( 'ID' ) ) ?>"><?php echo get_the_author() ?></a>
						</h4>
						<div class="author-bio">
							<?php if(get_the_author_meta('description')){ echo the_author_meta( 'description' );}else{ echo '我还没有学会写个人说明！'; }?>
						</div>
						<div class="author-meta">
							<a href="http://mail.qq.com/cgi-bin/qm_share?t=qm_mailme&email=<?php the_author_meta('email') ?>" target="_blank"><i class="iconfont icon-youxiang" style="font-size: 14px;"></i></a>
						</div>
					</div>
				</div>
				<?php endif; ?>
				<div class="entry-navigation">
				<?php
					$prev_post = get_previous_post();
					if(!empty($prev_post)):?>					
					<div class="nav previous">
						<img class="lazyload" data-srcset="<?php echo wpjam_get_post_thumbnail_url($prev_post, '690x400'); ?>">
						<span>上一篇</span>
						<h4 class="entry-title"><?php echo $prev_post->post_title;?></h4>
						<a class="u-permalink" href="<?php echo get_permalink($prev_post->ID);?>"></a>
					</div>
					<?php else: ?>
					<div class="nav none">
						<span>没有了，已经是最后一篇了</span>
					</div>
				<?php endif;?>
				<?php
					$next_post = get_next_post();
					if(!empty($next_post)):?>
					<div class="nav next">
						<img class="lazyload" data-srcset="<?php echo wpjam_get_post_thumbnail_url($next_post, '690x400'); ?>">
						<span>下一篇</span>
						<h4 class="entry-title"><?php echo $next_post->post_title;?></h4>
						<a class="u-permalink" href="<?php echo get_permalink($next_post->ID);?>"></a>
					</div>
					<?php else: ?>
					<div class="nav none">
						<span>没有了，已经是最新一篇了</span>
					</div>
				<?php endif;?>
				</div>

				<div class="related-post">
					<h3>相关推荐</h3>
					<div class="row">
						<?php $related_query	= wpjam_get_related_posts_query(4);
						if($related_query->have_posts()){ ?>
						<?php while( $related_query->have_posts() ) { $related_query->the_post(); ?>
						<article class="col-md-6 col-lg-4 col-xl-3 grid-item">
						<div class="post ">
							<div class="entry-media with-placeholder" style="padding-bottom: 61.904761904762%;">
								<a href="<?php the_permalink(); ?>">
								<img class="lazyloaded" data-srcset="<?php echo wpjam_get_post_thumbnail_url($post,array(420,260), $crop=1);?>" srcset="<?php echo wpjam_get_post_thumbnail_url($post,array(420,260), $crop=1);?>">
								</a>
							</div>
							<div class="entry-wrapper">
								<header class="entry-header">
								<div class="entry-category"><?php the_category(' ');?></div>
								<h2 class="entry-title"><a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a></h2>
								</header>
							</div>
							<div class="entry-action">
								<div>
									<a class="view" href="<?php the_permalink(); ?>">
										<i class="iconfont icon-shijian"></i><span class="count"><?php the_time('Y-m-d') ?></span>
									</a>
								</div>
								<div>
									<a class="share" href="<?php the_permalink(); ?>" data-url="<?php the_permalink(); ?>" data-title="<?php the_title(); ?>" data-thumbnail="<?php echo wpjam_get_post_thumbnail_url($post,array(150,150), $crop=1);?>" data-image="<?php echo wpjam_get_post_thumbnail_url($post,array(1130,848), $crop=1);?>">
										<i class="iconfont icon-icon_share_normal"></i><span>Share</span>
									</a>
								</div>
							</div>
						</div>
						</article>
						<?php } } else {?> 
							<p>暂无相关文章!</p>
						<?php } wp_reset_query(); ?>
					</div>
				</div>

				<?php comments_template( '', true ); ?>
				</main>
			</div>
		</div>
		<?php if( get_post_meta($post->ID, 'post_layout', true) == '3' ){?>
		<?php }else{ ?>
		<?php get_sidebar();?>
		<?php }?>
	</div>
</div>
<?php get_footer();?>