<?php $footer = get_field('footer','option'); ?>
<footer id="footer_site">
        <div class="foot_content">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5">
                        <a href="" class="logo_ft">
                            <img src="<?php echo $footer['logo'] ?? ''; ?>" class="img-fluid" alt="">
                        </a>
                        <div class="slogan fs-16">
                           <?php echo $footer['slogan'] ?? ''; ?>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="row">
                            <?php foreach($footer['menu_ft'] ?? '' as $x): ?>
                            <div class="col-lg-4 col-6">
                                <h4 class="fs-16 fw-medium"><?php echo $x['title'] ?? ''; ?></h4>
                                <ul class="fs-18">
                                    <?php foreach($x['menu_item'] ?? '' as $y): ?>
                                    <li><a href="<?php echo $y['link'] ?? ''; ?>"><?php echo $y['title_item'] ?? ''; ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="foot_end">
            <div class="container">
                <div class="row justify-content-between">
                    <div class="col-auto">
                        <div class="copyright fs-16">
                           <?php echo $footer['end']['copyright'] ?? ''; ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <ul class="social">
                            <?php foreach($footer['end']['social'] ?? '' as $z): ?>
                            <li><a href="<?php echo $z['link'] ?? ''; ?>"><img src="<?php echo $z['icon'] ?? ''; ?>" alt=""></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</body>
<?php wp_footer(); ?>
</html>