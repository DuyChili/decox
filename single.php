<?php
/**
 * The template for displaying all single posts
 * Updated to use ACF for Description and Excerpt for Summary.
 */

get_header(); ?>

<?php 
if ( have_posts() ) : while ( have_posts() ) : the_post(); 

    // Lấy trường 'Description' từ ACF
    $post_description = get_field('post_description');
?>

    <div id="jbreadcrumb" class="fs-18">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-11">
                    <ul>
                        <li><a href="<?php echo esc_url( home_url('/') ); ?>">Trang chủ</a></li>
                        <li><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>">Tin tức</a></li>
                        <li><span><?php the_title(); ?></span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="single_post">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <h1 class="fs-64 fw-medium mb-4"><?php the_title(); ?></h1>

                    <!-- === PHẦN MÔ TẢ NGẮN (LẤY TỪ ACF FIELD 'post_description') === -->
                    <?php if ( $post_description ) : // Chỉ hiển thị nếu có dữ liệu ?>
                    <div class="desc fw-medium fs-20 mb-3">
                        <?php echo $post_description; ?>
                    </div>
                    <?php endif; ?>
                    
                    <div class="project_meta">
                        <div class="row align-items-end">
                            <div class="col-auto">
                                <div class="author">
                                    <figure><?php echo get_avatar( get_the_author_meta('ID'), 40, '', 'Author Avatar', array('class' => 'img-fluid') ); ?></figure>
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

                    <div class="post_content fs-18">
                        <?php 
                        the_content(); 
                        if ( has_excerpt() ) : 
                        ?>
                        <div class="summary">
                            <h3>Tóm tắt bài viết</h3>
                            <?php 
                            echo '<p>' . get_the_excerpt() . '</p>'; 
                            ?>
                        </div>
                        <?php endif; ?>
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