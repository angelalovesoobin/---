<?php

/* @var $this \yii\web\View */
/* @var $content string */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap4\Breadcrumbs;
use yii\bootstrap4\Html;
use yii\bootstrap4\Nav;
use yii\bootstrap4\NavBar;
use yii\helpers\Url;
use app\models\Theatre;
use app\models\View;


AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    <script src="/js/modernizr.js"></script>
</head>
<body  id = "top">
<?php $this->beginBody() ?>


  <!-- preloader
    ================================================== -->
    <div id="preloader">
        <div id="loader" class="dots-fade">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>




<!-- header
    ================================================== -->
    <header class="s-header header">

        <div class="header__logo">
            <a class="logo" href="/">
                <img src="/images/logo.png" alt="Homepage"> 
            </a>
        </div> <!-- end header__logo -->

      
        <a class="header__search-trigger" href="#0"></a>
        <div class="header__search">

           

            <form action = "/view/search" role="search" method="get" class="header__search-form" action="#">
                <label>
                    <span class="hide-content">Название:</span>
                    <input type="search" class="search-field" placeholder="Введите название" value="" name="s" title="Search for:" autocomplete="off">
                </label>
                <input type="submit" class="search-submit" value="Search">
            </form>

            <a href="#0" title="Close Search" class="header__overlay-close">Close</a>

        </div>  <!-- end header__search -->

        <a class="header__toggle-menu" href="#0" title="Menu"><span>Меню</span></a>
        <nav class="header__nav-wrap">

            <h2 class="header__nav-heading h6">Меню</h2>

            <ul class="header__nav">
                <li <?php if(Url::to() == '/' or Url::to() ==  Url::to(['site/index'])) echo "class = 'current'"?>><a href="<?= Url::to(['site/index'])?>" title="">Главная</a></li>
                <li  <?php if( str_contains(Url::to(),Url::to(['theatre/index']))) echo "class = 'current'"?>><a href="<?= Url::to(['theatre/index'])?>" title="">Театры</a></li>
                <li <?php if( str_contains(Url::to(),Url::to(['view/index']))) echo "class = 'current'"?>><a href="<?= Url::to(['view/index'])?>" title="">Представления</a></li>
                <li <?php if(str_contains(Url::to(),Url::to(['view/search']))) echo "class = 'current'"?>><a href="<?= Url::to(['view/search?s='])?>" title="">Подбор</a></li>

                <?php if(!Yii::$app->user->isGuest):?>
                    <li><a href="<?= Url::to(['site/logout'])?>" title="">Выйти (<?= Yii::$app->user->identity->username?>)</a></li>
                <?php else:?>
                    <li  <?php if(Url::to() ==  Url::to(['site/login'])) echo "class = 'current'"?>><a href="<?= Url::to(['site/login'])?>" title="">Авторизация</a></li>
                    <li <?php if(Url::to() ==  Url::to(['site/registration'])) echo "class = 'current'"?> ><a href="<?= Url::to(['site/registration'])?>" title="">Регистрация</a></li>
                <?php endif;?>
                
               
            </ul> <!-- end header__nav -->

            <a href="#0" title="Закрыть меню" class="header__overlay-close close-mobile-menu">Close</a>

        </nav> <!-- end header__nav-wrap -->

    </header> <!-- s-header -->

 <?= Breadcrumbs::widget([
            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
            'homeLink' => [
                'label' => 'Главная ',
                'url' => Yii::$app->homeUrl,
                //'title' => 'Первая страница сайта мастеров по ремонту квартир',
                //любые атрибуты ссылки : class, style и т.п.
            ],
            'options' => [
                'class' => 'breadcrumb',//этот класс стоит по умолчанию
                'style' => 'margin-top: 85px;'//добавили
            ],
            
        ]) ?>
        <?= Alert::widget() ?>
       
        <?= $content ?>

   
    <section class="s-extra">

        <div class="row">

            <div class="col-seven md-six tab-full popular">
                <h3>Популярные представления</h3>

                <div class="block-1-2 block-m-full popular__posts">

                    <?php 
                    $views = View::find()->limit(6)->all();
                    ?>

                    <?php foreach($views as $view):?>
                        <article class="col-block popular__post">
                            <a href="<?= Url::to(['view/index', 'id' => $view->id])?>" class="popular__thumb">
                                <img src="/web/<?=$view->photo?>" alt="">
                            </a>
                            <h5><?= $view->name?></h5>
                            <section class="popular__meta">
                                <span class="popular__author"><?= $view->genre?></span>
                                <!-- <span class="popular__author"><span>By</span> <a href="#0">Theatre Info</a></span> -->
                                
                            </section>
                        </article>

                    <?php endforeach;?>
                </div> <!-- end popular_posts -->
            </div> <!-- end popular -->

            <div class="col-four md-six tab-full end">
                <div class="row">
                    <div class="col-six md-six mob-full categories">
                        <h3>Театры</h3>

                        <ul class="linklist">
                            <?php 
                            $theatres = Theatre::find()->limit(5)->all();
                            ?>

                            <?php foreach($theatres as $theatre):?>
                                <li><a href="<?= Url::to(['theatre/show-info', 'id' => $theatre->id])?>"><?= $theatre->name ?></a></li>
                            <?php endforeach;?>
                        </ul>
                    </div> <!-- end categories -->

                    <div class="col-six md-six mob-full sitelinks">
                        <h3>Меню сайта</h3>

                        <ul class="linklist">
                            <li <?php if(Url::to() == '/' or Url::to() ==  Url::to(['site/index'])) echo "class = 'current'"?>><a href="<?= Url::to(['site/index'])?>" title="">Главная</a></li>
                            <li  <?php if( str_contains(Url::to(),Url::to(['theatre/index']))) echo "class = 'current'"?>><a href="<?= Url::to(['theatre/index'])?>" title="">Театры</a></li>
                            <li <?php if( str_contains(Url::to(),Url::to(['view/index']))) echo "class = 'current'"?>><a href="<?= Url::to(['view/index'])?>" title="">Представления</a></li>
                            <li <?php if(str_contains(Url::to(),Url::to(['view/search']))) echo "class = 'current'"?>><a href="<?= Url::to(['view/search?s='])?>" title="">Подбор</a></li>

                            <?php if(!Yii::$app->user->isGuest):?>
                                <li><a href="<?= Url::to(['site/logout'])?>" title="">Выйти (<?= Yii::$app->user->identity->username?>)</a></li>
                            <?php else:?>
                                <li  <?php if(Url::to() ==  Url::to(['site/login'])) echo "class = 'current'"?>><a href="<?= Url::to(['site/login'])?>" title="">Авторизация</a></li>
                                <li <?php if(Url::to() ==  Url::to(['site/registration'])) echo "class = 'current'"?> ><a href="<?= Url::to(['site/registration'])?>" title="">Регистрация</a></li>
                            <?php endif;?>
                        </ul>
                    </div> <!-- end sitelinks -->
                </div>
            </div>
        </div> <!-- end row -->

    </section>

<!-- s-footer
    ================================================== -->
    <footer class="s-footer">

        <div class="s-footer__main">
            <div class="row">
                
                <div class="col-six tab-full s-footer__about">
                        
                    <h4>О сайте</h4>

                    <p>Данный сайт позволяет Lorem ipsum dolor sit amet consectetur adipisicing elit. Sapiente quidem voluptate maxime quo perferendis similique, magnam, magni ipsam sit dolorem aliquam laudantium exercitationem molestiae animi veritatis unde laborum, error reprehenderit eaque! Placeat velit accusamus minus deleniti officia neque architecto vel, provident illo nam, quibusdam in doloremque. Tenetur aperiam harum praesentium pariatur soluta a est consequatur suscipit laudantium esse, delectus, fuga iste hic dolorum natus cumque quae. Quibusdam nihil dolores id voluptate totam vitae itaque doloremque saepe sit officiis, quam natus.</p>
                    

                </div> <!-- end s-footer__about -->

                <div class="col-six tab-full s-footer__subscribe">
                        
                    <h4>Our Newsletter</h4>

                    <p>Sit vel delectus amet officiis repudiandae est voluptatem. Tempora maxime provident nisi et fuga et enim exercitationem ipsam. Culpa consequatur occaecati.</p>

                    <div class="subscribe-form">
                        <form id="mc-form" class="group" novalidate="true">

                            <input type="email" value="" name="EMAIL" class="email" id="mc-email" placeholder="Email Address" required="">
                
                            <input type="submit" name="subscribe" value="Send">
                
                            <label for="mc-email" class="subscribe-message"></label>
                
                        </form>
                    </div>

                </div> <!-- end s-footer__subscribe -->

            </div>
        </div> <!-- end s-footer__main -->

        <div class="s-footer__bottom">
            <div class="row">

                <div class="col-six">
                    <ul class="footer-social">
                        <li>
                            <a href="#0"><i class="fab fa-facebook"></i></a>
                        </li>
                        <li>
                            <a href="#0"><i class="fab fa-twitter"></i></a>
                        </li>
                        <li>
                            <a href="#0"><i class="fab fa-instagram"></i></a>
                        </li>
                        <li>
                            <a href="#0"><i class="fab fa-youtube"></i></a>
                        </li>
                        <li>
                            <a href="#0"><i class="fab fa-pinterest"></i></a>
                        </li>
                    </ul>
                </div>

                <div class="col-six">
                    <div class="s-footer__copyright">
                        <span><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                        Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | This template is made with <i class="fa fa-heart" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank">Colorlib</a>
                        <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                        </span>
                    </div>
                </div>
                
            </div>
        </div> <!-- end s-footer__bottom -->

        <div class="go-top">
            <a class="smoothscroll" title="Back to Top" href="#top"></a>
        </div>

    </footer> <!-- end s-footer -->

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
