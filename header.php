<?php
/**
 * Header
 *
 * @package kaokakao
 */
?>

<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<header class="header">
        <a href="/" class="header-logo fade-up">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.svg" alt="logo" class="header-logo-image">
        </a>
        <nav class="header-nav">
            <?php if( have_rows('repeater_menu', 'options') ): ?>
                <?php while( have_rows('repeater_menu', 'options') ): the_row(); ?>
                    <a href="<?php the_sub_field('repeater_menu_link', 'options');?>" class="header-link link black fade-up">
                        <?php the_sub_field('repeater_menu_title', 'options');?>
                    </a>
                <?php endwhile; ?>
            <?php endif; ?>
        </nav>
        <div class="header-dropdown fade-up">
            <p class="header-dropdown__title link black">
                <?php the_field('preview_tel', 'options');?>
            </p>
            <div class="header-dropdown__modal">
                <div class="header-dropdown__list">

                    <?php if( have_rows('repeater_tel', 'options') ): ?>
                        <?php while( have_rows('repeater_tel', 'options') ): the_row(); ?>
                            <?php
                                $phone_raw = get_sub_field('repeater_tel_phone');
                                $phone_tel = preg_replace('/[^\d+]/', '', (string) $phone_raw);
                            ?>
                            <div class="header-dropdown__item">
                                <p class="header-dropdown__item title heading-h6 gray">
                                    <?php the_sub_field('repeater_tel_title', 'options');?>
                                </p>
                                <a href="tel:<?php echo esc_attr($phone_tel); ?>" class="header-dropdown__item body black">
                                    <?php the_sub_field('repeater_tel_phone', 'options');?>
                                </a>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>

                    <?php if( have_rows('repeater_email', 'options') ): ?>
                        <?php while( have_rows('repeater_email', 'options') ): the_row(); ?>
                            <div class="header-dropdown__item">
                                <p class="header-dropdown__item title heading-h6 gray">
                                    <?php the_sub_field('repeater_email_title', 'options');?>
                                </p>
                                <a href="mailto:<?php the_sub_field('repeater_email_link', 'options');?>" class="header-dropdown__item body black">
                                    <?php the_sub_field('repeater_email_link', 'options');?>
                                </a>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>

                    <?php if( have_rows('group_adress', 'options') ): ?>
                        <?php while( have_rows('group_adress', 'options') ): the_row(); ?>
                            <div class="header-dropdown__item">
                                <p class="header-dropdown__item title heading-h6 gray">
                                    Адрес:
                                </p>
                                <a href="<?php the_sub_field('group_adress_link', 'options');?>" class="header-dropdown__item body black" target="_blank">
                                    <?php the_sub_field('group_adress_title', 'options');?>
                                </a>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>

                </div>
                <div class="header-dropdown__social">
                    <p class="dropdown-social__title heading-h6 gray">
                        Мы в соц. сетях:
                    </p>
                    <div class="dropdown-social__list">
                        <?php if( have_rows('repeater_social', 'options') ): ?>
                            <?php while( have_rows('repeater_social', 'options') ): the_row(); ?>
                                <a href="<?php the_sub_field('repeater_social_link', 'options');?>" class="dropdown-social__item">
                                    <img src="<?php the_sub_field('repeater_social_icon', 'options');?>" alt="instagram" class="dropdown-social__item-image">
                                </a>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <button class="header-burger__btn">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/burger.svg" alt="burger" class="header-burger__btn-image">
        </button>
    </header>

    <div class="burger-modal">
        <div class="burger-header">
            <a href="/" class="header-logo">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.svg" alt="logo" class="header-logo-image">
            </a>
            <button class="burger-close">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/close.svg" alt="close" class="burger-close__image">
            </button>
        </div>
        <div class="burger-content">
            <?php
            get_template_part(
                'template-parts/search',
                'form',
                array(
                    'placeholder' => 'Поиск',
                    'context'     => 'site',
                )
            );
            ?>
            <nav class="burger-nav">
                <?php if( have_rows('repeater_menu', 'options') ): ?>
                    <?php while( have_rows('repeater_menu', 'options') ): the_row(); ?>
                        <a href="<?php the_sub_field('repeater_menu_link', 'options');?>" class="burger-nav__link link black">
                            <?php the_sub_field('repeater_menu_title', 'options');?>
                        </a>
                    <?php endwhile; ?>
                <?php endif; ?>
            </nav>
            <div class="burger__list">

                <?php if( have_rows('repeater_tel', 'options') ): ?>
                    <?php while( have_rows('repeater_tel', 'options') ): the_row(); ?>
                        <?php
                            $phone_raw = get_sub_field('repeater_tel_phone');
                            $phone_tel = preg_replace('/[^\d+]/', '', (string) $phone_raw);
                        ?>
                        <div class="header-dropdown__item">
                            <p class="header-dropdown__item title heading-h6 white">
                                <?php the_sub_field('repeater_tel_title', 'options');?>
                            </p>
                            <a href="tel:<?php echo esc_attr($phone_tel); ?>" class="header-dropdown__item body white">
                                <?php the_sub_field('repeater_tel_phone', 'options');?>
                            </a>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>

                <?php if( have_rows('repeater_email', 'options') ): ?>
                    <?php while( have_rows('repeater_email', 'options') ): the_row(); ?>
                        <div class="header-dropdown__item">
                            <p class="header-dropdown__item title heading-h6 white">
                                <?php the_sub_field('repeater_email_title', 'options');?>
                            </p>
                            <a href="mailto:<?php the_sub_field('repeater_email_link', 'options');?>" class="header-dropdown__item body white">
                                <?php the_sub_field('repeater_email_link', 'options');?>
                            </a>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>

                <?php if( have_rows('group_adress', 'options') ): ?>
                    <?php while( have_rows('group_adress', 'options') ): the_row(); ?>
                        <div class="header-dropdown__item">
                            <p class="header-dropdown__item title heading-h6 white">
                                Адрес:
                            </p>
                            <a href="<?php the_sub_field('group_adress_link', 'options');?>" class="header-dropdown__item body white" target="_blank">
                                <?php the_sub_field('group_adress_title', 'options');?>
                            </a>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>

            </div>
            <div class="burger__social">
                <p class="dropdown-social__title heading-h6 white">
                    Мы в соц. сетях:
                </p>
                <div class="dropdown-social__list">
                    <?php if( have_rows('repeater_social', 'options') ): ?>
                        <?php while( have_rows('repeater_social', 'options') ): the_row(); ?>
                            <a href="<?php the_sub_field('repeater_social_link', 'options');?>" class="burger-social__item">
                                <img src="<?php the_sub_field('repeater_social_icon_two', 'options');?>" alt="instagram" class="burger-item__image">
                            </a>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>