<?php
/**
 * Template Name: "Шаблон Партнерам"
 * Description: Шаблон для пользовательской страницы
 */
?>
<?php get_header(); ?>

<picture class="partners-picture">
    <source srcset="<?php echo get_template_directory_uri(); ?>/assets/images/payment_example_mob.jpg" media="(max-width: 768px)">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/payment_example.jpg" alt="partners" class="partners-image">
</picture>

<main class="container">
    <div class="partners-wrap">
        
        <h1 class="partners-title heading-h1 black fade-up">
            Партнерам
        </h1>
        <div class="partners-hero">
            <div class="partners-hero__content">
                <h2 class="partners-hero__title heading-h2 black fade-up">
                    Станьте партнером и зарабатывайте на брендированном шоколаде
                </h2>
                <p class="partners-hero__text body black fade-up">
                    Если вы работаете с бизнесом, рекламой, полиграфией, 
                    ивентами, HR, корпоративными подарками или упаковкой 
                    брендов — вы можете рекомендовать КаоКакао своим клиентам 
                    и получать агентское вознаграждение с каждого заказа. 
                    Мы производим брендированный шоколад, наборы, конфеты и 
                    сладкие подарки с логотипом компании, индивидуальным 
                    дизайном и доставкой по всей России.
                </p>
            </div>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/partners_1.jpg" alt="" class="partners-hero__image">
        </div>
        
        <section class="section partners-section">
            <h2 class="partners-section__title heading-h2 black fade-up">
                Кому подойдёт партнерство
            </h2>
            <div class="partners-company">
                <article class="partners-company__article">
                    <h2 class="partners-company__article-title heading-h3 black fade-up">
                        Мы открыты к сотрудничеству с компаниями, которые регулярно работают с бизнесом
                    </h2>
                    <p class="partners-company__article-text subtitle black fade-up">
                        Если вы работаете с бизнесом, рекламой, полиграфией, 
                        ивентами, HR, корпоративными подарками или упаковкой 
                        брендов — вы можете рекомендовать КаоКакао своим клиентам 
                        и получать агентское вознаграждение с каждого заказа.
                    </p>
                </article>
                <ul class="partners-company__list">
                    <li class="partners-company__item fade-up">
                        <p class="partners-company__title subtitle black">
                            Рекламными агентствами
                        </p>
                    </li>
                    <li class="partners-company__item fade-up">
                        <p class="partners-company__title subtitle black">
                            Типографиями
                        </p>
                    </li>
                    <li class="partners-company__item fade-up">
                        <p class="partners-company__title subtitle black">
                            Брендинговыми студиями
                        </p>
                    </li>
                    <li class="partners-company__item fade-up">
                        <p class="partners-company__title subtitle black">
                            Event-агентствами
                        </p>
                    </li>
                    <li class="partners-company__item fade-up">
                        <p class="partners-company__title subtitle black">
                            Маркетинговыми консультантами
                        </p>
                    </li>
                    <li class="partners-company__item fade-up">
                        <p class="partners-company__title subtitle black">
                            Сувенирными компаниями
                        </p>
                    </li>
                    <li class="partners-company__item fade-up">
                        <p class="partners-company__title subtitle black">
                            HR-агентствами
                        </p>
                    </li>
                    <li class="partners-company__item fade-up">
                        <p class="partners-company__title subtitle black">
                            Подрядчиками по корпоративным подаркам
                        </p>
                    </li>
                </ul>
            </div>
        </section>

        <section class="section rec-section">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/partners_2.jpg" alt="" class="rec-image fade-up">
            <article class="rec-article">
                <h2 class="rec-title heading-h2 black fade-up">
                    Почему это легко рекомендовать
                </h2>
                <p class="rec-subtitle subtitle black fade-up">
                    Брендированный шоколад — это продукт, который компании используют для поздравлений, 
                    презентаций, выставок, welcome-наборов, клиентских подарков, HR-коммуникаций и маркетинговых акций.<br>
                    <br>У него понятная ценность: его приятно получить, легко персонализировать и удобно встроить почти 
                    в любую коммуникацию бренда.
                </p>
            </article>
        </section>

        <section class="section process-section">
            <h2 class="process-section__title heading-h2 black fade-up">
                Что берем на себя мы
            </h2>
            <div class="process-wrap">
                <div class="process-article__wrap">
                    <article class="process-article">
                        <h2 class="process-title heading-h2 white fade-up">
                            Мы закрываем весь процесс под ключ
                        </h2>
                        <p class="process-subtitle subtitle white fade-up">
                            Вам не нужно разбираться в производстве, сроках, материалах и логистике. Вы приводите клиента — мы аккуратно доводим заказ до результата.
                        </p>
                    </article>
                </div>
                <ul class="process-list">
                    <li class="process-item fade-up">
                        <span class="process-num subtitle white">
                            1
                        </span>
                        <p class="process-item__title subtitle black">
                            Консультируем по формату и тиражу
                        </p>
                    </li>
                    <li class="process-item fade-up">
                        <span class="process-num subtitle white">
                            2
                        </span>
                        <p class="process-item__title subtitle black">
                            Помогаем подобрать шоколад и упаковку
                        </p>
                    </li>
                    <li class="process-item fade-up">
                        <span class="process-num subtitle white">
                            3
                        </span>
                        <p class="process-item__title subtitle black">
                            Готовим дизайн-макет
                        </p>
                    </li>
                    <li class="process-item fade-up">
                        <span class="process-num subtitle white">
                            4
                        </span>
                        <p class="process-item__title subtitle black">
                            Печатаем упаковку
                        </p>
                    </li>
                    <li class="process-item fade-up">
                        <span class="process-num subtitle white">
                            5
                        </span>
                        <p class="process-item__title subtitle black">
                            Собираем заказ вручную
                        </p>
                    </li>
                    <li class="process-item fade-up">
                        <span class="process-num subtitle white">
                            6
                        </span>
                        <p class="process-item__title subtitle black">
                            Контролируем качество
                        </p>
                    </li>
                    <li class="process-item fade-up">
                        <span class="process-num subtitle white">
                            7
                        </span>
                        <p class="process-item__title subtitle black">
                            Упаковываем для транспортировки
                        </p>
                    </li>
                    <li class="process-item fade-up">
                        <span class="process-num subtitle white">
                            8
                        </span>
                        <p class="process-item__title subtitle black">
                            Отправляем заказ по России и за её пределы
                        </p>
                    </li>
                </ul>
            </div>
        </section>

        <section class="section adv-section">
            <div class="adv-item">
                <div class="adv-item__wrap">
                    <h2 class="adv-item__title heading-h2 black fade-up">
                        Что получает<br>партнёр
                    </h2>
                    <ul class="adv-list">
                        <li class="adv-list__item subtitle black fade-up">
                            Агентское вознаграждение с каждого заказа
                        </li>
                        <li class="adv-list__item subtitle black fade-up">
                            Помогаем подобрать шоколад и упаковку
                        </li>
                        <li class="adv-list__item subtitle black fade-up">
                            Понятный продукт для допродажи клиентам
                        </li>
                        <li class="adv-list__item subtitle black fade-up">
                            Возможность расширить своё предложение без собственного производства
                        </li>
                        <li class="adv-list__item subtitle black fade-up">
                            Пробники продукции для презентации клиентам
                        </li>
                        <li class="adv-list__item subtitle black fade-up">
                            Поддержку на этапе расчёта, дизайна и согласования
                        </li>
                        <li class="adv-list__item subtitle black fade-up">
                            Контролируем качество
                        </li>
                        <li class="adv-list__item subtitle black fade-up">
                            Производство заказов от небольших партий до крупных тиражей
                        </li>
                    </ul>
                </div>
                <div class="adv-message fade-up">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/timer.svg" alt="" class="adv-img">
                    <p class="adv-message__text subtitle black">
                        Надёжного подрядчика, который отвечает за сроки и качество
                    </p>
                </div>
            </div>
            <div class="adv-item">
                <div class="adv-item__wrap">
                    <h2 class="heading-h2 black adv-item__title fade-up">
                        Вы сохраняете<br>клиента за собой
                    </h2>
                    <p class="subtitle black adv-message__text fade-up">
                        Мы понимаем, как важно для агентств и подрядчиков сохранять отношения с заказчиком.
                        Поэтому при работе с партнёрами мы можем не оставлять своих контактов в коммуникации, не указывать себя как поставщика и не переводить клиента на прямое обслуживание без договорённости с вами.
                    </p>
                </div>
                <div class="adv-message fade-up">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/teams.svg" alt="" class="adv-img">
                    <p class="adv-message__text subtitle black">
                        Надёжного подрядчика, который отвечает за сроки и качество
                    </p>
                </div>
            </div>
        </section>

        <section class="section work-section">
            <div class="work-wrap">
                <article class="work-article">
                    <h2 class="work-title heading-h2 white fade-up">
                        Как это работает
                    </h2>
                    <p class="work-subtitle subtitle white fade-up">
                        Мы понимаем, как важно для агентств и подрядчиков сохранять отношения с заказчиком.
                        Поэтому при работе с партнёрами мы можем не оставлять своих контактов в коммуникации, не указывать себя как поставщика и не переводить клиента на прямое обслуживание без договорённости с вами.
                    </p>
                </article>
                <div class="work-list">
                    <div class="work-item">
                        <span class="work-item__num subtitle black">
                            1
                        </span>
                        <article class="work-item__article">
                            <h3 class="work-item__title heading-h5 black">
                                Вы передаёте заявку
                            </h3>
                            <p class="work-item__subtitle subtitle black">
                                Отправляете нам информацию о клиенте, задаче, тираже и желаемом формате.
                            </p>
                        </article>
                    </div>
                    <div class="work-item">
                        <span class="work-item__num subtitle black">
                            2
                        </span>
                        <article class="work-item__article">
                            <h3 class="work-item__title heading-h5 black">
                                Мы рассчитываем заказ
                            </h3>
                            <p class="work-item__subtitle subtitle black">
                                Подбираем варианты, считаем стоимость, сроки и возможные решения под задачу клиента.
                            </p>
                        </article>
                    </div>
                    <div class="work-item">
                        <span class="work-item__num subtitle black">
                            3
                        </span>
                        <article class="work-item__article">
                            <h3 class="work-item__title heading-h5 black">
                                Согласовываем условия
                            </h3>
                            <p class="work-item__subtitle subtitle black">
                                Фиксируем агентское вознаграждение и формат взаимодействия: напрямую, через вас или в white label-режиме.
                            </p>
                        </article>
                    </div>
                    <div class="work-item">
                        <span class="work-item__num subtitle black">
                            4
                        </span>
                        <article class="work-item__article">
                            <h3 class="work-item__title heading-h5 black">
                                Производим заказ
                            </h3>
                            <p class="work-item__subtitle subtitle black">
                                Готовим макет, печатаем, собираем, упаковываем и отправляем продукцию.
                            </p>
                        </article>
                    </div>
                    <div class="work-item">
                        <span class="work-item__num subtitle black">
                            5
                        </span>
                        <article class="work-item__article">
                            <h3 class="work-item__title heading-h5 black">
                                Вы получаете агентские
                            </h3>
                            <p class="work-item__subtitle subtitle black">
                                После оплаты и выполнения заказа вы получаете своё вознаграждение.
                            </p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <?php get_template_part('template-parts/section-cta'); ?>

    </div>
</main>

<?php get_footer(); ?>