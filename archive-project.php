<?php
/**
 * The template for displaying archive pages for the 'project' post type.
 */

get_header(); ?>

    <div class="project_page">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-11">

                    <!-- =================================================================== -->
                    <!-- TIÊU ĐỀ VÀ BỘ LỌC ĐỘNG -->
                    <!-- =================================================================== -->
                    
                    <?php
                    $current_term = get_queried_object();
                    ?>

                    <h1 class="fs-48 fw-medium mb-3">
                        <?php
                        if ( is_post_type_archive('project') ) {
                            echo 'Tất cả dự án'; 
                        } else {
                            the_archive_title(); 
                        }
                        ?>
                    </h1>
                    <div class="fs-18 fw-medium prdesc cl-gray600">
                        <?php the_archive_description(); ?>
                    </div>
                    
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
                            <select name="<?php echo esc_attr($slug); ?>" class="form-select fs-18 fw-medium project-filter-select">
                                <option value=""><?php echo esc_html($label); ?></option>
                                <?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
                                    <?php foreach ( $terms as $term ) : ?>
                                        <option value="<?php echo esc_url( get_term_link( $term ) ); ?>" <?php if ( isset($current_term->term_id) && $current_term->term_id == $term->term_id ) echo 'selected'; ?>>
                                            <?php echo esc_html( $term->name ); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        <?php endforeach; ?>
                    </div>

                    <!-- =================================================================== -->
                    <!-- DANH SÁCH DỰ ÁN DÙNG VÒNG LẶP MẶC ĐỊNH -->
                    <!-- =================================================================== -->
                    <div class="project_list">
                        <div class="row gy-lg-5 gy-3 gx-lg-4 gx-2">
                            <?php
                            if ( have_posts() ) :
                                while ( have_posts() ) :
                                    the_post();
                            ?>
                                <div class="col-lg-4 col-6">
                                    <div class="item_post">
                                        <figure>
                                            <a href="<?php the_permalink(); ?>">
                                                <?php
                                                if ( has_post_thumbnail() ) {
                                                    the_post_thumbnail( 'large', array( 'class' => 'img-fluid' ) );
                                                } else {
                                                    echo '<img src="' . get_template_directory_uri() . '/assets/images/placeholder.jpg" class="img-fluid" alt="Placeholder Image">';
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
                                echo '<p class="col-12">Không có dự án nào phù hợp.</p>';
                            endif;
                            ?>
                        </div>

                        <div class="load_more_project fs-18 text-center mt-lg-5 mt-4">
                           <?php the_posts_pagination( array(
                               'mid_size'  => 2,
                               'prev_text' => __( 'Previous', 'textdomain' ),
                               'next_text' => __( 'Next', 'textdomain' ),
                           ) ); ?>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterSelects = document.querySelectorAll('.project-filter-select');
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

<?php get_footer(); ?>