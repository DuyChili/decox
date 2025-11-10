<?php
/*
Template Name: Newspage
*/
get_header(); ?>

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
                <div class="j_paging mt-4">
                    <div class="wp-pagenavi" role="navigation">
                        <a class="prevpostslink" rel="prev" href="#">
                            <img src="assets/images/first.svg" class="img-fluid" alt="">
                        </a>
                        <span aria-current="page" class="current">1</span>
                        <a class="page larger" title="Page 2" href="#">2</a>
                        <a class="page larger" title="Page 3" href="#">3</a>
                        <a class="page larger" title="Page 4" href="#">4</a>
                        <a class="page larger" title="Page 5" href="#">5</a>
                        <a class="page larger" title="Page 6" href="#">6</a>
                        <a class="nextpostslink" rel="next" href="#">
                            <img src="assets/images/last.svg" class="img-fluid" alt="">
                        </a>
                    </div>
                </div>


                <!-- === KẾT THÚC KHỐI CODE ĐÃ SỬA LẠI === -->
            </div>
        </div>
    </div>
</div>


<div class="decox_design">
    <div class="container">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="fs-48 fw-semibold title_group">Studio và nhà thiết kế</h3>
            </div>
            <div class="col-auto">
                <div class="design__arrows">
                    <div class="prev_arrow">
                        <img src="assets/images/dropdown.svg" alt="">
                    </div>
                    <div class="next_arrow">
                        <img src="assets/images/dropdown.svg" alt="">
                    </div>
                </div>
            </div>
        </div>
        <div class="slider_design">
            <div class="item">
                <figure>
                    <a href="">
                        <img src="assets/images/studio1.jpg" class="img-fluid" alt="">
                    </a>
                </figure>
                <div class="meta_info">
                    <h4 class="fs-24 fw-medium"><a href="">Podcast về kiến trúc hiện đại ứng dụng trong cuộc sống
                            (Phần 1)</a></h4>
                    <div class="row justify-content-end">
                        <div class="col-auto">
                            <div class="action">
                                <a href="" class=""><img src="assets/images/arrow.svg" class="img-fluid" alt=""></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <figure>
                    <a href="">
                        <img src="assets/images/studio2.jpg" class="img-fluid" alt="">
                    </a>
                </figure>
                <div class="meta_info">
                    <h4 class="fs-24 fw-medium"><a href="">Podcast về kiến trúc hiện đại ứng dụng trong cuộc sống
                            (Phần 1)</a></h4>
                    <div class="row justify-content-end">
                        <div class="col-auto">
                            <div class="action">
                                <a href="" class=""><img src="assets/images/arrow.svg" class="img-fluid" alt=""></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <figure>
                    <a href="">
                        <img src="assets/images/studio3.jpg" class="img-fluid" alt="">
                    </a>
                </figure>
                <div class="meta_info">
                    <h4 class="fs-24 fw-medium"><a href="">Podcast về kiến trúc hiện đại ứng dụng trong cuộc sống
                            (Phần 1)</a></h4>
                    <div class="row justify-content-end">
                        <div class="col-auto">
                            <div class="action">
                                <a href="" class=""><img src="assets/images/arrow.svg" class="img-fluid" alt=""></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <figure>
                    <a href="">
                        <img src="assets/images/studio4.jpg" class="img-fluid" alt="">
                    </a>
                </figure>
                <div class="meta_info">
                    <h4 class="fs-24 fw-medium"><a href="">Podcast về kiến trúc hiện đại ứng dụng trong cuộc sống
                            (Phần 1)</a></h4>
                    <div class="row justify-content-end">
                        <div class="col-auto">
                            <div class="action">
                                <a href="" class=""><img src="assets/images/arrow.svg" class="img-fluid" alt=""></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <figure>
                    <a href="">
                        <img src="assets/images/studio5.jpg" class="img-fluid" alt="">
                    </a>
                </figure>
                <div class="meta_info">
                    <h4 class="fs-24 fw-medium"><a href="">Podcast về kiến trúc hiện đại ứng dụng trong cuộc sống
                            (Phần 1)</a></h4>
                    <div class="row justify-content-end">
                        <div class="col-auto">
                            <div class="action">
                                <a href="" class=""><img src="assets/images/arrow.svg" class="img-fluid" alt=""></i></a>
                            </div>
                        </div>
                    </div>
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

<div class="decox_events">
    <div class="container">
        <h3 class="fs-48 fw-semibold text-center title_group">Events</h3>
        <div class="slider_events">
            <div class="item">
                <figure>
                    <a href="">
                        <img src="assets/images/event1.jpg" class="img-fluid" alt="">
                    </a>
                </figure>
                <div class="meta_info">
                    <div class="row">
                        <div class="col">
                            <h4 class="fs-20 fw-semibold post_title"><a href="">Quán cà phê của Sam</a></h4>
                            <div class="fs-18 fw-bold address">
                                68, Nguyễn Thiện Thuật, phường Đa Kao, Thành phố Hồ Chí Minh
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="post_date">
                                <div class="fs-16">
                                    Thứ ba <br>
                                    14:00
                                </div>
                                <span class="fs-18">24/12</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <figure>
                    <a href="">
                        <img src="assets/images/event2.jpg" class="img-fluid" alt="">
                    </a>
                </figure>
                <div class="meta_info">
                    <div class="row">
                        <div class="col">
                            <h4 class="fs-20 fw-semibold post_title"><a href="">Quán cà phê của Sam</a></h4>
                            <div class="fs-18 fw-bold address">
                                68, Nguyễn Thiện Thuật, phường Đa Kao, Thành phố Hồ Chí Minh
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="post_date">
                                <div class="fs-16">
                                    Thứ ba <br>
                                    14:00
                                </div>
                                <span class="fs-18">24/12</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <figure>
                    <a href="">
                        <img src="assets/images/event3.jpg?v=2" class="img-fluid" alt="">
                    </a>
                </figure>
                <div class="meta_info">
                    <div class="row">
                        <div class="col">
                            <h4 class="fs-20 fw-semibold post_title"><a href="">Quán cà phê của Sam</a></h4>
                            <div class="fs-18 fw-bold address">
                                68, Nguyễn Thiện Thuật, phường Đa Kao, Thành phố Hồ Chí Minh
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="post_date">
                                <div class="fs-16">
                                    Thứ ba <br>
                                    14:00
                                </div>
                                <span class="fs-18">24/12</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <figure>
                    <a href="">
                        <img src="assets/images/event1.jpg" class="img-fluid" alt="">
                    </a>
                </figure>
                <div class="meta_info">
                    <div class="row">
                        <div class="col">
                            <h4 class="fs-20 fw-semibold post_title"><a href="">Quán cà phê của Sam</a></h4>
                            <div class="fs-18 fw-bold address">
                                68, Nguyễn Thiện Thuật, phường Đa Kao, Thành phố Hồ Chí Minh
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="post_date">
                                <div class="fs-16">
                                    Thứ ba <br>
                                    14:00
                                </div>
                                <span class="fs-18">24/12</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <figure>
                    <a href="">
                        <img src="assets/images/event2.jpg" class="img-fluid" alt="">
                    </a>
                </figure>
                <div class="meta_info">
                    <div class="row">
                        <div class="col">
                            <h4 class="fs-20 fw-semibold post_title"><a href="">Quán cà phê của Sam</a></h4>
                            <div class="fs-18 fw-bold address">
                                68, Nguyễn Thiện Thuật, phường Đa Kao, Thành phố Hồ Chí Minh
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="post_date">
                                <div class="fs-16">
                                    Thứ ba <br>
                                    14:00
                                </div>
                                <span class="fs-18">24/12</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <figure>
                    <a href="">
                        <img src="assets/images/event3.jpg?v=2" class="img-fluid" alt="">
                    </a>
                </figure>
                <div class="meta_info">
                    <div class="row">
                        <div class="col">
                            <h4 class="fs-20 fw-semibold post_title"><a href="">Quán cà phê của Sam</a></h4>
                            <div class="fs-18 fw-bold address">
                                68, Nguyễn Thiện Thuật, phường Đa Kao, Thành phố Hồ Chí Minh
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="post_date">
                                <div class="fs-16">
                                    Thứ ba <br>
                                    14:00
                                </div>
                                <span class="fs-18">24/12</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="event__arrows">
            <div class="prev_arrow">
                <img src="assets/images/dropdown.svg" alt="">
            </div>
            <div class="next_arrow">
                <img src="assets/images/dropdown.svg" alt="">
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>