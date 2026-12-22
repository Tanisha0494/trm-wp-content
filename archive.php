<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package TRM_Portfolio
 */

get_header();
?>

	<main id="primary" class="site-main">

		<?php if ( have_posts() ) : ?>

			<header class="page-header">
				<p class="breadcrumb-wrap" style="margin-top:.75em"><a href="/" class="breadcrumb">Home</a> / <a href="/projects" class="breadcrumb">Projects</a> / <strong><?php single_cat_title(); ?></strong></p>
				<h1  class="entry-title"><?php single_cat_title(); ?></h1>
				<?php
				the_archive_description( '<div class="archive-description">', '</div>' );
				?>

				<nav id="project-nav" class="p-navigation">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'archive-menu',
							'menu_id'        => 'archive-menu',
						)
					);
					?>
				</nav>
		
			</header><!-- .page-header -->
			<div class="projects">
			<?php
			/* Start the Loop */
			while ( have_posts() ) :
				the_post();?>

 
				<section <?php post_class('archive-project'); ?> style="background-image:url(<?php the_post_thumbnail_url(); ?>)" data-skills="<?php the_field('skills_used') ?>">
					
					<?php    ?>
					<h2><a href="<?php the_permalink(); ?>"> <?php the_title(); ?> </a></h2>
					
				</section>

				<?php 
				
				/*
				 * Include the Post-Type-specific template for the content.
				 * If you want to override this in a child theme, then include a file
				 * called content-___.php (where ___ is the Post Type name) and that will be used instead.
				 */
				//get_template_part( 'template-parts/content', get_post_type() );

			endwhile;

			//the_posts_navigation();

		else :

			get_template_part( 'template-parts/content', 'none' );

		endif;
		?>
		</div>
	</main><!-- #main -->
<?php
get_sidebar();
get_footer();