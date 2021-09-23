
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
<?php wp_head(); ?>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Vendors CSS -->
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/vendors/bootstrap.min.css" type="text/css">
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/vendors/swiper.min.css" type="text/css">
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/vendors/bootstrap-select.min.css" type="text/css">
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/vendors/mCustomScrollbar.css" type="text/css">
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/vendors/magnify.css" type="text/css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<!-- Fonts -->
<!-- <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet"> -->
<!-- Custom CSS -->
<link href="<?php echo get_template_directory_uri(); ?>/assets/css/custom.min.css" rel="stylesheet" type="text/css">

<style>
        .testimonail-slider {
            padding: 0 40px;
            margin-bottom: 100px;
        }


        .testimonail-slider .swiper-button-prev {
            left: 0;
            right: auto;
            height: 100%;
            top: 0;
            background-color: #e9e9e7;
            width: 40px;
            background-image: url(/agrozWp/wp-content/themes/agroz/assets/svg/arrow-next.svg);
        }

        .testimonail-slider .swiper-button-next {
            right: 0;
            left: auto;
            height: 100%;
            top: 0;
            background-color: #e9e9e7;
            width: 40px;
            background-image: url(/agrozWp/wp-content/themes/agroz/assets/svg/arrow-prev.svg);
        }

        .testimonial {
            margin: 0 40px 40px;
        }

        .testimonial .testimonial-content {
            padding: 35px 25px 35px 50px;
            margin-bottom: 35px;
            background: #fff;
            border: 1px solid #f0f0f0;
            position: relative;
            min-height: 250px;
        }

        .testimonial .testimonial-content:after {
            content: "";
            display: inline-block;
            width: 20px;
            height: 20px;
            background: #fff;
            position: absolute;
            bottom: -10px;
            left: 22px;
            transform: rotate(45deg);
        }

        .testimonial-content .testimonial-icon {
            width: 50px;
            height: 45px;
            background: #f15626;
            position: absolute;
            top: 37px;
            left: -19px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .testimonial-content .testimonial-icon:before {
            content: "";
            border-bottom: 16px solid #f15626;
            border-left: 18px solid transparent;
            position: absolute;
            top: -16px;
            left: 1px;
        }

        .testimonial-content .testimonial-icon img {
            width: 22px
        }

        .testimonial .description {
            font-size: 15px;
            font-style: italic;
            color: #8a8a8a;
            line-height: 23px;
            margin: 0;
        }

        .testimonial .title {
            display: block;
            font-size: 18px;
            font-weight: 700;
            color: #525252;
            text-transform: capitalize;
            letter-spacing: 1px;
            margin: 0 0 5px 0;
        }

        .testimonial .post {
            display: block;
            font-size: 14px;
            color: #f15626;
        }

        .where-buy-card {
            margin-bottom: 6em;
            margin-right: 1.625em;
        }

        .js-happiness .swiper-button-next, .js-happiness .swiper-button-prev {
            background-color: #f5e8c5;
        }
        .happness-body {
            position: relative;
            overflow: hidden;
            background-color: #fff4d9;
            padding: 6em 0 10em 0;
        }
        .happiness-salad-card .salad-wrapper .salad-img {
            height: 28em;
            display: flex;
            align-items: center;
            justify-content: center;
            width: auto;
        }

        .happiness-header .sec-head {
            background: #49b749;
            color: #fff;
        }
        .veggie--icon {
            position: absolute;
        }

        .v-icon1 {
            top: -40px;
            left: 0;
        }

        .v-icon2 {
            top: -40px;
            left: 26em;
        }

        .v-icon3 {
            top: -40px;
            right: 36em;
        }

        .v-icon4 {
            top: -40px;
            right: 0;
        }

        .v-icon5 {
            bottom: -40px;
            right: 0;
        }

        .v-icon6 {
            bottom: -40px;
            right: 36em;
        }

        .v-icon7 {
            bottom: -40px;
            left: 35em;
        }

        .v-icon8 {
            bottom: -80px;
            left: 15em;
        }

        .v-icon9 {
            bottom: 150px;
            left: 0;
        }

        .banner-sponser-list .banner-sponser-item {
            width: auto;
        }

        .news-select-wrap {
            width: 100%;
            margin: 0;
        }
        .where-buy-card {
            margin-bottom: 6em;
            margin-right: 1.625em;
        }
        @media (max-width: 1199px) {
            .veggie--icon {
                display: none;
            }
        }
        @media (max-width: 767px) {
            
            .products-section:after {
                display: none;
            }
            .testimonial {
                margin: 0 22px;
            }

            .testimonail-slider {
                padding: 0 25px;
            }

            .testimonial .testimonial-content {
                padding: 35px 15px 35px 40px;
                min-height: auto;
            }

            .testimonail-slider .swiper-button-prev,
            .testimonail-slider .swiper-button-next {
                width: 25px;
            }
        }
    </style>
</head>

<body>
<?php 
    wp_body_open();
    get_template_part( 'template-parts/header/site-header' ); 
?>
