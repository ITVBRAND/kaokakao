<?php
/**
 * Template Name: "Шаблон О бренде"
 * Description: Шаблон для пользовательской страницы
 */
?>
<?php get_header(); ?>

<picture class="about-picture">
    <source srcset="<?php echo get_template_directory_uri(); ?>/assets/images/about_hero_mob.jpg" media="(max-width: 768px)">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about_hero.jpg" alt="partners" class="about-image">
</picture>

<main class="container">
    <div class="about-hero__wrap">
        <h1 class="about-hero__title heading-h1 black fade-up">
            О компании
        </h1>
        <div class="about-hero">
            <h2 class="about-hero__subtitle heading-h2 black fade-up">
                Компания существует с 2015 года
            </h2>
            <div class="about-hero__content">
                <div class="about-hero__list">
                    <div class="about-hero__item">
                        <h3 class="about-hero__item-title heading-h3 black fade-up">
                            3500
                        </h3>
                        <p class="about-hero__item-text body black fade-up">
                            реализованных проектов
                        </p>
                    </div>
                    <div class="about-hero__item">
                        <h3 class="about-hero__item-title heading-h3 black fade-up">
                            120 тонн
                        </h3>
                        <p class="about-hero__item-text body black fade-up">
                            реализованных проектов
                        </p>
                    </div>
                    <div class="about-hero__item">
                        <h3 class="about-hero__item-title heading-h3 black fade-up">
                            21 600 000+
                        </h3>
                        <p class="about-hero__item-text body black fade-up">
                            человек пробовали наш шоколад. Это каждый 7-й житель РФ
                        </p>
                    </div>
                </div>
                <div class="about-hero__shape">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about_1.png" alt="" class="about-hero-img fade-up">
                </div>
            </div>
        </div>
    </div>
    
    <section class="section man-section">
        <h2 class="man-title heading-h2 black fade-up">
            Производство без компромиссов
        </h2>
        <div class="man-list">
            <div class="man-item">
                <article class="man-article">
                    <h3 class="man-article__title heading-h3 black fade-up">
                        Мы делаем шоколад с нуля
                    </h3>
                    <p class="man-article__text subtitle black fade-up">
                        Помогаем с подбором подарочной коробки.<br>
                        В зависимости от задач, можем предложить готовое решение или разработать уникальную коробку.
                    </p>
                </article>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about_2.jpg" alt="" class="man-img">
            </div>
            <div class="man-item">
                <article class="man-article">
                    <h3 class="man-article__title heading-h3 black fade-up">
                        дизайн бюро
                    </h3>
                    <p class="man-article__text subtitle black fade-up">
                        Своя типография. Можно сделать печать даже на обратной стороне упаĸовĸи: с оффером, спец.предложением или пожеланиями. Предоставляем
                        клиенту дизайн-макет и согласовываем его перед отправкой в производство.
                    </p>
                </article>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about_3.jpg" alt="" class="man-img">
            </div>
            <div class="man-item">
                <article class="man-article">
                    <h3 class="man-article__title heading-h3 black fade-up">
                        предпечатная подготовка
                    </h3>
                    <p class="man-article__text subtitle black fade-up">
                        250 г/м² Наборы картона<br>
                        115 г/м² Мелованная бумага<br>
                        Бумага приятная на ощупь<br>
                        Перед заказом основной партии у заказчика есть возможность заказать пробные образцы, для того, чтобы убедиться в качестве продукции.
                    </p>
                </article>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about_4.jpg" alt="" class="man-img">
            </div>
            <div class="man-item">
                <article class="man-article">
                    <h3 class="man-article__title heading-h3 black fade-up">
                        Печать
                    </h3>
                    <p class="man-article__text subtitle black fade-up">
                        100% гарантия качества печати<br>
                        Не дает подтеков<br>
                        Не выцветает
                    </p>
                    <div class="man-article__item">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/piple.svg" alt="" class="man-article__item-image">
                        <p class="man-article__item-text body black fade-up">
                            По необходимости можем провести цветопробу
                        </p>
                    </div>
                </article>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about_5.jpg" alt="" class="man-img">
            </div>
            <div class="man-item">
                <article class="man-article">
                    <h3 class="man-article__title heading-h3 black fade-up">
                        вся продукция упаковывается руками, это позволяет упаковывать шоколад туго
                    </h3>
                    <p class="man-article__text subtitle black fade-up">
                        К каждому заказу мы вкладываем имя упаковщицы и имейл для обратной связи, для того чтобы вы всегда могли связаться и дать свою обратную связь о качестве упаковки шоколада.
                    </p>
                    <div class="man-article__item">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/people_ok.svg" alt="" class="man-article__item-image">
                        <p class="man-article__item-text body black fade-up">
                            Соучредители лично отсматривают каждый отзыв
                        </p>
                    </div>
                </article>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about_6.jpg" alt="" class="man-img">
            </div>
        </div>
    </section>

    <section class="section mission-section">
        <p class="mission-subtitle body black fade-up">
            Миссия
        </p>
        <h2 class="mission-title heading-h2 black fade-up">
            Создавать шоколад для бизнеса, который производит вау-эффект
            и повышает его узнаваемость, оставляя приятные ассоциации с компанией.
        </h2>
    </section>

    <section class="section step-section">
        <h2 class="step-title heading-h2 black fade-up">
            Продукция проходит 5 этапов проверки качества
        </h2>
        <picture class="step-picture">
            <source srcset="<?php echo get_template_directory_uri(); ?>/assets/images/about_step_mob.png" media="(max-width: 768px)">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about_step.png" alt="partners" class="step-image">
        </picture>
        <div class="man-article__item">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/rf.svg" alt="" class="man-article__item-image">
            <p class="man-article__item-text body black fade-up">
                Полное отсуствие брака, на что в особенности обращают внимание гос. заказчики
            </p>
        </div>
    </section>

    <section class="section clients-section">
        <article class="section-article">
            <h2 class="clients-section__title heading-h2 black fade-up">
                Наши клиенты
            </h2>
            <div class="clients-section__wrap">
                <p class="clients-section__text body black fade-up">
                    Выполняем более 120 заказов в месяц для заказчиков по всей стране.
                </p>
            </div>
        </article>
        <div class="map__picture fade-up">    
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/map.png" alt="карта продаж" class="map__img map__img--base">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/map_mask.png" alt="маска карты продаж" class="map__img map__img--overlay">
        </div>
        <div class="logo-carousel fade-up">
            <div class="logo-track" id="logo-track">
                <!-- Иконки будут вставлены через JS -->
            </div>
        </div>
    </section>

    <section class="section loc-section">
        <div class="man-article__item">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/deleviry_icon.svg" alt="" class="man-article__item-image">
            <p class="man-article__item-text body black fade-up">
                Полное отсуствие брака, на что в особенности обращают внимание гос. заказчики
            </p>
        </div>
        <p class="location-text subtitle black fade-up">
            Москва / Ростов / Воронеж / Краснодар — сегодня заказали, завтра получили
        </p>
    </section>

    <section class="section delivery-section">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about_delivery.jpg" alt="" class="delivery-image">
        <div class="delivery-content">
            <article class="delivery-article">
                <h2 class="delivery-title heading-h2 black fade-up">
                    Если не успеем —  вернем деньги
                </h2>
                <p class="delivery-text body black fade-up">
                    Закрывем вопрос под ключ, включая разработку макета, производство и контроль качества, а также гарантируем соблюдение сроков.
                </p>
            </article>
            <div class="delivery-modal">
                <div class="man-article__item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/box.svg" alt="" class="man-article__item-image">
                    <p class="man-article__item-text body black fade-up">
                        Полное отсуствие брака, на что в особенности обращают внимание гос. заказчики
                    </p>
                </div>
                <div class="man-article__item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/box_check.svg" alt="" class="man-article__item-image">
                    <p class="man-article__item-text body black fade-up">
                        Полное отсуствие брака, на что в особенности обращают внимание гос. заказчики
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="section owner-section">
        <h2 class="owner-title heading-h2 black fade-up">
            основательницы
        </h2>
        <div class="owner-list">
            <div class="owner-item">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/anna.jpg" alt="" class="owner-image">
                <article class="owner-article">
                    <h3 class="owner-article__title heading-h3 black fade-up">
                        Анна
                    </h3>
                    <p class="owner-article__text body black fade-up">
                        Мы помогаем компании найти форму, в которой её бренд можно подарить, попробовать и запомнить. Поэтому для нас важны не только вкус или упаковка, а также задача клиента: поздравить партнёров, усилить лояльность, поддержать статус или сделать продукт частью маркетинговой коммуникации
                    </p>
                </article>
            </div>
            <div class="owner-item">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/viktoria.jpg" alt="" class="owner-image">
                <article class="owner-article">
                    <h3 class="owner-article__title heading-h3 black fade-up">
                        Виктория
                    </h3>
                    <p class="owner-article__text body black fade-up">
                        Мы берем ответственность за весь процесс: от макета и печати до сборки, упаковки и доставки. Нам важно, чтобы заказчик получил не “сувенирку”, а готовый, аккуратный и вовремя реализованный продукт, который приятно дарить клиентам, партнёрам или сотрудникам
                    </p>
                </article>
            </div>
        </div>
    </section>

    <section class="section serf-section">
        <h2 class="serf-section__title heading-h2 black fade-up">
            Сертификация нашего качества
        </h2>
        <?php get_template_part('template-parts/slider-sertificate'); ?>
    </section>

    <?php get_template_part('template-parts/section-cta'); ?>

</main>

<?php get_footer(); ?>