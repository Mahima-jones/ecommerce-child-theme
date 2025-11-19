<?php
get_header();
?>

<div class="announcement-bar">
    <?php the_field('announcement_text'); ?>
</div>

<div class="hero-section">
    <img src="<?php echo get_field('hero_image'); ?>" class="hero-image">
    <h2><?php the_field('hero_heading'); ?></h2>
    <p><?php the_field('hero_subheading'); ?></p>
    <a href="<?php the_field('hero_button_link'); ?>" class="hero-btn">
        <?php the_field('hero_button_text'); ?>
    </a>
</div>

<div class="brand-logos">
    <?php if(get_field('brand_icon_1')): ?>
        <img src="<?php echo get_field('brand_icon_1'); ?>" class="brand-icon">
    <?php endif; ?>
    <?php if(get_field('brand_icon_2')): ?>
        <img src="<?php echo get_field('brand_icon_2'); ?>" class="brand-icon">
    <?php endif; ?>
    <?php if(get_field('brand_icon_3')): ?>
        <img src="<?php echo get_field('brand_icon_3'); ?>" class="brand-icon">
    <?php endif; ?>
    <?php if(get_field('brand_icon_4')): ?>
        <img src="<?php echo get_field('brand_icon_4'); ?>" class="brand-icon">
    <?php endif; ?>
</div>

<div class="new-arrivals">
    <h3>New Arrivals</h3>

    <?php
    $category = get_field('new_arrivals_category');

    // FIX → if category is an array, get the first item
    if (is_array($category)) {
        $category = $category[0];
    }

    if ($category) {
        $args = [
            'post_type' => 'product',
            'posts_per_page' => 3,
            'product_cat' => $category->slug
        ];
        $products = new WP_Query($args);

        while($products->have_posts()): $products->the_post();
    ?>
        <div class="product-card">
            <?php the_post_thumbnail('medium'); ?>
            <h4><?php the_title(); ?></h4>
            <p><?php echo wc_price(get_post_meta(get_the_ID(), '_price', true)); ?></p>
        </div>
    <?php
        endwhile;
        wp_reset_postdata();
    }
    ?>
</div>

<?php
get_footer();
?>