<?php get_header(); ?>
<div class="container">
    <main class="content">
        <?php
        if (have_posts()) :
            while (have_posts()) : the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="background: white; padding: 2.5rem; margin-bottom: 2rem; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                    <header>
                        <h2 style="margin-top: 0;"><a href="<?php the_permalink(); ?>" style="color: var(--primary-green); text-decoration: none;"><?php the_title(); ?></a></h2>
                    </header>
                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>
                </article>
                <?php
            endwhile;
        else :
            echo '<p>Brak wpisów do wyświetlenia.</p>';
        endif;
        ?>
    </main>
</div>
<?php get_footer(); ?>
