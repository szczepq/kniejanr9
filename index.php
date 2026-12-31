<?php get_header(); ?>
<div class="container" style="padding-top: 3rem; padding-bottom: 3rem;">
    <div style="display: grid; grid-template-columns: 2.5fr 1fr; gap: 3rem;">
        <main class="content">
            <?php
            if (have_posts()) :
                while (have_posts()) : the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="background: white; padding: 2.5rem; margin-bottom: 2rem; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                        <header>
                            <h2 style="margin-top: 0;"><a href="<?php the_permalink(); ?>" style="color: #1b2813; text-decoration: none; font-family: Playfair Display, serif;"><?php the_title(); ?></a></h2>
                            <p style="font-size: 0.85rem; color: #c5a059; font-weight: 600; margin-bottom: 1rem;"><?php echo get_the_date(); ?> | Autor: <?php the_author(); ?></p>
                        </header>
                        <div class="entry-content">
                            <?php the_content(); ?>
                        </div>
                    </article>
                    <?php
                endwhile;
                
                the_posts_pagination(array(
                    'mid_size' => 2,
                    'prev_text' => __('&laquo; Poprzednia', 'kneia'),
                    'next_text' => __('Następna &raquo;', 'kneia'),
                ));
            else :
                echo '<div style="background: white; padding: 2.5rem; border-radius: 8px;"><p>Brak wpisów do wyświetlenia.</p></div>';
            endif;
            ?>
        </main>
        
        <aside class="sidebar" style="margin-top: 0;">
            <?php dynamic_sidebar('sidebar-1'); ?>
        </aside>
    </div>
</div>
<?php get_footer(); ?>
