<?php
/**
 * The template for displaying single project posts.
 * Author data is now dynamic based on the post author.
 */

get_header(); ?>

<?php // Bắt đầu vòng lặp WordPress
if ( have_posts() ) : while ( have_posts() ) : the_post(); 
    $project_info = get_field('info');
    $project_media = get_field('media');
?>

    <div id="jbreadcrumb" class="fs-18">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-11">
                    <ul>
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a></li>
                        <li><a href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>">Dự án</a></li>
                        <li><span><?php the_title(); ?></span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="single_project">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <h1 class="fs-64 fw-medium mb-4"><?php the_title(); ?></h1>
                    
                    <div class="project_meta">
                        <div class="row align-items-end">
                            <div class="col-auto">
                                <div class="author">
                                    <figure>
                                        <?php 
                                        echo get_avatar( get_the_author_meta('ID'), 40, '', 'Author Avatar', array('class' => 'img-fluid') ); 
                                        ?>
                                    </figure>
                                    <div>
                                        <div class="cl-gray300 fw-medium">Tác giả</div>
                                        <div class="name fw-medium fs-16"><?php echo get_the_author(); ?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-auto"><div class="line"></div></div>
                            <div class="col-auto">
                                <div>
                                    <div class="cl-gray300 fw-medium">CẬP NHẬT</div>
                                    <div class="post_date fw-medium fs-16"><?php echo date_i18n( 'j \t\h\á\n\g n Y', strtotime( get_the_date( 'Y-m-d' ) ) ); ?></div>
                                </div>
                            </div>

                            <div class="col-lg">
                                <ul class="social fs-18">
                                    <li><a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode( get_permalink() ); ?>" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/facebook2.svg" class="img-fluid" alt="Facebook Share"></a></li>
                                    <li><a href="mailto:?subject=<?php echo rawurlencode( get_the_title() ); ?>&body=<?php echo urlencode( get_permalink() ); ?>"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/mail.svg" class="img-fluid" alt="Email Share"></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Phần slider ảnh từ ACF (Giữ nguyên) -->
                    <div class="slider_wrapper">
                        <?php $slider_images = $project_media['slider_gallery']; ?>
                        <div class="project_slider">
                            <?php foreach ( $slider_images as $image ) : ?>
                            <div class="item">
                                <figure>
                                    <a href="<?php echo $image['url'] ?? ''; ?>" data-fancybox="project" >
                                        <img src="<?php echo $image['sizes']['large'] ?? ''; ?>" alt="<?php echo $image['alt'] ?? ''; ?>" class="img-fluid">
                                    </a>
                                    <figcaption><?php echo $image['caption'] ?? ''; ?></figcaption>
                                </figure>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="project__arrows">
                            <div class="prev_arrow"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/dropdown.svg" class="img-fluid" alt="Previous"></div>
                            <div class="next_arrow"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/dropdown.svg" class="img-fluid" alt="Next"></div>
                        </div>
                    </div>
                    
                    <div class="project_editor_content"><?php the_content(); ?></div>
                    <div class="project_content">
                        <div class="row">
                            <div class="col-lg-6">
                                <ul>
                                    <li>Dự án: <?php the_title(); ?>.</li>
                                    <li>Diện tích: <?php echo  $project_info['area'] ?? ''; ?>.</li>
                                    <li>Địa điểm: <?php echo $project_info['location'] ?? ''; ?>.</li>
                                    <li>Kiến trúc sư chủ trì: <?php echo $project_info['lead_architect'] ?? ''; ?>.</li>
                                </ul>
                            </div>
                            <div class="col-lg-6">
                                <ul>
                                    <li>Nhóm thiết kế: <?php echo $project_info['design_team'] ?? '' ; ?>.</li>
                                    <li>Hình ảnh minh họa: <?php echo $project_info['illustrator'] ?? '' ; ?>.</li>
                                    <li>Ảnh chụp: <?php echo $project_info['photographer'] ?? ''; ?>.</li>
                                </ul>
                            </div>
                        </div>
                        <?php $grid_images = $project_media['grid_gallery'];?>
                        <div class="gallery_grid">
                             <?php foreach ( $grid_images as $image ) : ?>
                            <div class="item">
                                <figure>
                                    <img src="<?php echo  $image['sizes']['large'] ?? ''; ?>" alt="<?php echo $image['alt'] ?? '' ; ?>">
                                </figure>
                            </div>
                             <?php endforeach; ?>
                        </div>
                    </div>
                    <ul class="share_post fs-18 fw-medium">
                        <li><a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode( get_permalink() ); ?>" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/share.svg" class="img-fluid" alt=""> Chia sẻ bài viết này</a></li>
                        <li><a href="#" id="copy-link-button"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/copy.svg" class="img-fluid" alt=""><span class="copy-text">Sao chép liên kết bài viết</span></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

<?php endwhile; endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function(){const copyButton=document.getElementById('copy-link-button');if(copyButton){const copyTextSpan=copyButton.querySelector('.copy-text');const originalText=copyTextSpan.textContent;copyButton.addEventListener('click',function(e){e.preventDefault();const urlToCopy=window.location.href;navigator.clipboard.writeText(urlToCopy).then(function(){copyTextSpan.textContent='Đã sao chép!';setTimeout(function(){copyTextSpan.textContent=originalText},2e3)}).catch(function(err){copyTextSpan.textContent='Lỗi khi sao chép';console.error('Could not copy text: ',err)})})}});
</script>
<?php get_footer(); ?>