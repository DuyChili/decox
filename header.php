<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title(''); ?></title>
    <?php wp_head(); ?>
</head>

<body <?php body_class() ?>>
    <?php $header = get_field('header', 'option'); ?>
    <div id="menu_mobile">
        <a href="" class="hamburger_btn d-lg-none">
            <div class="hamburger-icon">
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
            </div>
        </a>
        <ul class="menu_site">
            <?php foreach($header['menu'] ?? '' as $x): ?>
            <li><a href="<?php echo $x['page_link'] ?? ''; ?>"><?php echo $x['title'] ?? ''; ?></a></li>
            <?php endforeach; ?>
        </ul>
        <ul class="user_action fs-18">
            <li><a href="porfolio.html" class="fw-bold">Đăng nhập</a></li>
            <li><a href="" class="fw-bold">Đăng ký</a></li>
            <li><a href="" class="fw-semibold">Design & Build Planning</a></li>
        </ul>
    </div>
    <div class="overlay_menu"></div>
    <header id="header_site" class="sticky-top">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-auto">
                    <a href="<?php echo home_url('/') ?? ''; ?>" class="logo_site">
                        <img src="<?php echo $header['logo'] ?? ''; ?>" class="img-fluid" alt="">
                    </a>
                </div>
                <div class="col-auto d-block d-lg-none">
                    <div class="d-flex d-lg-none justify-content-end align-items-center">
                        <a href="" class="hamburger_btn d-lg-none">
                            <div class="hamburger-icon">
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg d-none d-lg-block">
                    <ul class="menu_site fs-18">
                        <?php foreach($header['menu'] ?? '' as $x): ?>
                        <li><a href="<?php echo $x['page_link'] ?? ''; ?>"><?php echo $x['title'] ?? ''; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="col-auto d-none d-lg-block">
                    <ul class="user_action fs-18">
                        <li><a href="porfolio.html" class="fw-bold">Đăng nhập</a></li>
                        <li><a href="" class="fw-bold">Đăng ký</a></li>
                        <li><a href="" class="fw-semibold">Design & Build Planning</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </header>