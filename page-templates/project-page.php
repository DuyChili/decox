<?php
/*
Template Name: Projectpage
*/
get_header(); ?>


<div class="explore_form">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <h4 class="fs-20 text-center fw-medium mb-3">
                    The home of design & build solutions
                </h4>
                <form action="">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Khám phá">
                        <select name="" id="" class="form-select">
                            <option value="">Dự án</option>
                            <option value="">Dự án 1</option>
                            <option value="">Dự án 2</option>
                            <option value="">Dự án 3</option>
                        </select>
                        <select name="" id="" class="form-select">
                            <option value="">Thực hiện</option>
                            <option value="">Người 1</option>
                            <option value="">Người 2</option>
                            <option value="">Người 3</option>
                        </select>
                        <select name="" id="" class="form-select">
                            <option value="">Phong cách</option>
                            <option value="">Classic</option>
                            <option value="">Cổ điển</option>
                            <option value="">Hiện đại</option>
                            <option value="">Trẻ trung</option>
                            <option value="">Luxury</option>
                        </select>
                        <button type="submit" class="btn">
                            <img src="assets/images/upload.svg" class="img-fluid" alt="">
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $project = get_field('hero'); ?>
<div class="project_page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <h1 class="fs-48 fw-medium mb-3"><?php echo $project['title'] ?? ''; ?></h1>
                <div class="fs-18 fw-medium prdesc cl-gray600"><?php echo $project['prdesc'] ?? ''; ?></div>
                <div class="project_filter">
                    <?php
                    $taxonomies = array(
                        'project_category'   => 'Thể loại',
                        'project_designer'   => 'Nhà thiết kế',
                        'project_contractor' => 'Nhà thầu',
                        'project_region'     => 'Khu vực',
                        'project_material'   => 'Vật liệu',
                        'project_color'      => 'Màu sắc',
                    );

                    foreach ( $taxonomies as $slug => $label ) :
                        $terms = get_terms( array( 'taxonomy' => $slug, 'hide_empty' => true ) );
                    ?>
                        <select name="<?php echo esc_attr($slug); ?>" class="form-select fs-18 fw-medium">
                            <option value=""><?php echo esc_html($label); ?></option>
                            <?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
                                <?php foreach ( $terms as $term ) : ?>
                                    <option value="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    <?php endforeach; ?>
                </div>

                <div class="project_list">
                    <div class="row gy-lg-5 gy-3 gx-lg-4 gx-2">
                        <?php
                        $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
                        $args = array(
                            'post_type'      => 'project',
                            'posts_per_page' => 9,
                            'paged'          => $paged,
                        );
                        $project_query = new WP_Query( $args );

                        if ( $project_query->have_posts() ) :
                            while ( $project_query->have_posts() ) :
                                $project_query->the_post();
                        ?>
                            <div class="col-lg-4 col-6">
                                <div class="item_post">
                                    <figure>
                                        <a href="<?php the_permalink(); ?>">
                                            <?php
                                            if ( has_post_thumbnail() ) {
                                                the_post_thumbnail( 'large', array( 'class' => 'img-fluid' ) );
                                            }
                                            ?>
                                        </a>
                                        <div class="post_view">
                                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/eye.svg" class="img-fluid" alt="View icon"> 2.8k
                                        </div>
                                    </figure>
                                    <div class="post_cate">
                                        <?php
                                        $categories = get_the_terms( get_the_ID(), 'project_category' );
                                        if ( $categories && ! is_wp_error( $categories ) ) {
                                            $category_links = array();
                                            foreach ( $categories as $category ) {
                                                $category_links[] = '<a href="' . esc_url( get_term_link( $category ) ) . '">' . esc_html( $category->name ) . '</a>';
                                            }
                                            echo implode( ', ', $category_links );
                                        }
                                        ?>
                                    </div>
                                    <div class="meta_info">
                                        <div class="row">
                                            <div class="col">
                                                <h4 class="fs-18 fw-semibold post_title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                                            </div>
                                            <div class="col-auto">
                                                <div class="like_post"><a href="#"><i class="fa fa-heart-o" aria-hidden="true"></i></a></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php
                            endwhile;
                        else :
                            echo '<p class="col-12">Chưa có dự án nào được đăng.</p>';
                        endif;
                        ?>

                        <div class="load_more_project fs-18 text-center mt-lg-5 mt-4">
                             <?php
                                $next_page_link = get_next_posts_link( 'Xem thêm', $project_query->max_num_pages );
                                if ( $next_page_link ) {
                                    echo str_replace( 'class="', 'class="btn btn-black ', $next_page_link );
                                }
                                wp_reset_postdata();
                            ?>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
    const filterSelects = document.querySelectorAll('.project_filter select');
    filterSelects.forEach(function(select) {
        select.addEventListener('change', function() {
            const selectedUrl = this.value;
            if (selectedUrl) {
                window.location.href = selectedUrl;
            }
        });
    });
});
</script>
<div class="decox_partner">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="fs-48 fw-semibold title_group">Đối tác thiết kế đề xuất</h3>
                    </div>
                    <div class="col-auto">
                        <div class="partner__arrows">
                            <div class="prev_arrow">
                                <img src="assets/images/dropdown.svg" alt="">
                            </div>
                            <div class="next_arrow">
                                <img src="assets/images/dropdown.svg" alt="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="slider_partner">
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner1.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner2.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner3.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner4.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner5.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner6.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner7.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner8.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner9.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner10.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner11.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner12.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner1.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner2.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner3.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner4.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner5.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner6.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner7.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner8.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner9.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner10.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner11.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="inner">
                            <figure>
                                <a href="">
                                    <img src="assets/images/partner12.png" class="img-fluid" alt="">
                                </a>
                            </figure>
                            <div class="meta_info">
                                <h4 class="fs-16 fw-medium"><a href="">A1 Studio</a></h4>
                                <a href="" class="btn btn-fullblack">Liên hệ</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="decox_news">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="fs-48 fw-semibold title_group">Tiêu điểm</h3>
                    </div>
                    <div class="col-auto">
                        <div class="view_all">
                            <a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"
                                class="cl-blue fs-18">Xem tất cả <img
                                    src="<?php echo get_template_directory_uri(); ?>/assets/images/arrowb.svg"
                                    alt=""></a>
                        </div>
                    </div>
                </div>

                <?php
                $post_ids_to_exclude = array();
                $featured_args = array('posts_per_page' => 1, 'ignore_sticky_posts' => 1);
                $featured_query = new WP_Query($featured_args);
                if ($featured_query->have_posts()) :
                    while ($featured_query->have_posts()) : $featured_query->the_post();
                        $post_ids_to_exclude[] = get_the_ID();
                ?>
                <div class="post_featured">
                    <figure>
                        <a href="<?php the_permalink(); ?>">
                            <?php if (has_post_thumbnail()) { the_post_thumbnail('medium_large', array('class' => 'img-fluid')); } ?>
                        </a>
                    </figure>
                    <div class="meta_info">
                        <h4 class="fs-48 fw-medium"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                        <div class="post_meta">
                            <ul>
                                <li class="fw-medium">
                                    <?php echo get_avatar(get_the_author_meta('ID'), 24, '', 'Author Avatar', array('class' => 'img-fluid')); ?>
                                    <?php the_author_posts_link(); ?></li>
                                <li><?php echo get_the_date(); ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>

                <div class="highlight">
                    <div class="row">
                        <div class="col-lg-5">
                            <?php
                            $highlight_left_args = array('posts_per_page' => 1, 'post__not_in' => $post_ids_to_exclude);
                            $highlight_left_query = new WP_Query($highlight_left_args);
                            if ($highlight_left_query->have_posts()) :
                                while ($highlight_left_query->have_posts()) : $highlight_left_query->the_post();
                                    $post_ids_to_exclude[] = get_the_ID();
                            ?>
                            <div class="post_highlight">
                                <figure>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php if (has_post_thumbnail()) { the_post_thumbnail('medium_large', array('class' => 'img-fluid')); }?>
                                    </a>
                                    <div class="post_view"><i class="fa fa-heart" aria-hidden="true"></i> 300 <img
                                            src="<?php echo get_template_directory_uri(); ?>/assets/images/eye.svg"
                                            class="img-fluid" alt=""> 2.8k</div>
                                </figure>
                                <div class="meta_info">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="post_cate"><?php the_category(', '); ?></div>
                                        </div>
                                        <div class="col">
                                            <div class="time_reading">4 phút đọc</div>
                                        </div>
                                        <div class="col-auto">
                                            <div class="like_post"><a href=""><i class="fa fa-heart-o"
                                                        aria-hidden="true"></i></a></div>
                                        </div>
                                    </div>
                                    <h4 class="fs-24 fw-medium post_title"><a
                                            href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                                    <div class="desc fs-16 cl-gray400">
                                        <p><?php echo wp_trim_words( get_the_excerpt(), 20, '...' ); ?></p>
                                    </div>
                                    <div class="post_meta">
                                        <ul>
                                            <li><?php echo get_avatar(get_the_author_meta('ID'), 24, '', 'Author Avatar', array('class' => 'img-fluid')); ?>
                                                <?php the_author_posts_link(); ?></li>
                                            <li><?php echo get_the_date(); ?></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <?php
                                endwhile;
                                wp_reset_postdata();
                            endif;
                            ?>
                        </div>
                        <div class="col-lg-7">

                            <?php
                                $highlight_right_args = array('posts_per_page' => 3, 'post__not_in' => $post_ids_to_exclude);
                                $highlight_right_query = new WP_Query($highlight_right_args);
                                if ($highlight_right_query->have_posts()) :
                                    while ($highlight_right_query->have_posts()) : $highlight_right_query->the_post();
                                        $post_ids_to_exclude[] = get_the_ID();
                                ?>
                            <div class="second_highlight">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <figure>
                                            <a href="<?php the_permalink(); ?>">
                                                <?php if (has_post_thumbnail()) { the_post_thumbnail('medium_large', array('class' => 'img-fluid')); }?>
                                            </a>
                                            <div class="post_view"><i class="fa fa-heart" aria-hidden="true"></i> 300
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/eye.svg"
                                                    class="img-fluid" alt=""> 2.8k
                                            </div>
                                        </figure>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="meta_info">
                                            <div class="row">
                                                <div class="col-auto">
                                                    <div class="post_cate"><?php the_category(', '); ?></div>
                                                </div>
                                                <div class="col">
                                                    <div class="time_reading">4 phút đọc</div>
                                                </div>
                                                <div class="col-auto">
                                                    <div class="like_post"><a href=""><i class="fa fa-heart-o"
                                                                aria-hidden="true"></i></a></div>
                                                </div>
                                            </div>
                                            <h4 class="fs-18 fw-semibold post_title"><a
                                                    href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                                            <div class="post_meta">
                                                <ul>
                                                    <li><?php echo get_avatar(get_the_author_meta('ID'), 24, '', 'Author Avatar', array('class' => 'img-fluid')); ?>
                                                        <?php the_author_posts_link(); ?></li>
                                                    <li><?php echo get_the_date(); ?></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                                    endwhile;
                                    wp_reset_postdata();
                                endif;
                                ?>

                        </div>
                    </div>
                </div>
                <?php
                $project_list_args = array(
                    'post_type'      => 'project',
                    'posts_per_page' => 3,
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                );
                $project_list_query = new WP_Query($project_list_args);
                if ($project_list_query->have_posts()) :
                ?>
                <div class="row">
                    <?php
                    while ($project_list_query->have_posts()) : $project_list_query->the_post();
                    ?>
                    <div class="col-lg-4">
                        <div class="item_post">
                            <figure>
                                <a href="<?php the_permalink(); ?>">
                                    <?php if (has_post_thumbnail()) { the_post_thumbnail('medium_large', array('class' => 'img-fluid')); } else { echo '<img src="' . get_template_directory_uri() . '/assets/images/product1.jpg" class="img-fluid" alt="Placeholder">'; } ?>
                                </a>
                                <div class="post_view"><img
                                        src="<?php echo get_template_directory_uri(); ?>/assets/images/eye.svg"
                                        class="img-fluid" alt=""> 2.8k</div>
                            </figure>
                            <div class="post_cate">
                                <?php echo get_the_term_list( get_the_ID(), 'project_category', '', ', ' ); ?></div>
                            <div class="meta_info">
                                <div class="row">
                                    <div class="col">
                                        <h4 class="fs-18 fw-semibold post_title"><a
                                                href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                                    </div>
                                    <div class="col-auto">
                                        <div class="like_post"><a href=""><i class="fa fa-heart-o"
                                                    aria-hidden="true"></i></a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                    endwhile;
                    ?>
                    <?php
                endif; 
                ?>
                </div>
            </div>
        </div>
    </div>
</div>

    
    <div class="decox_planning">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-11">
                    <div class="content_center">
                        <div class="row justify-content-center">
                            <div class="col-xxl-6 col-lg-8">
                                <div class="text-center">
                                    <div class="mb-3">
                                        <span class="btn btn-black">Design & Build Planning</span>
                                    </div>
                                    <h3 class="fs-36 fw-semibold mb-3 cl-gray900">Lập kế hoạch cho ngôi nhà của bạn <br>
                                        ngay hôm nay
                                    </h3>
                                    <form action="">
                                        <div class="input-group">
                                            <input type="text" class="form-control"
                                                placeholder="Email hoặc số điện thoại của bạn">
                                            <input type="submit" class="btn btn-fullblack fs-18 fw-medium"
                                                value="Trò chuyện cùng DECOX">
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php get_footer(); ?>