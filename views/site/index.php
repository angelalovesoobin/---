<?php

/* @var $this yii\web\View */

$this->title = 'Театральные афиши';
use yii\helpers\Url;
use yii\widgets\LinkPager;



?>


    <!-- featured 
    ================================================== -->
    <section class="s-featured">
        <!-- <h1 class = "text-center mt-3 mb-5">Популярные представления</h1> -->
        <div class="row">
            <div class="col-full">

                <div class="featured-slider featured" data-aos="zoom-in">


                <?php foreach ($model as $item):?>

                <div class="view_item">
                    <!-- <h3></h3>
                    <img src="/web/<?= $item->photo?>" alt="" class = "w-100">
                    <div class="mt-3"></div>
                    <a class = "btn btn-primary"  href="<?= Url::to(['view/view', 'id' => $item->id])?>">Перейти</a> -->
                    
                    <div class="featured__slide">
                        <div class="entry">

                            <div class="entry__background" style="background-image:url('/web/<?=$item->photo?>');"></div>
                            
                            <div class="entry__content">
                                <!-- <span class="entry__category"><?= $item->name?></span> -->

                                <h1><a href="<?= Url::to(['view/view', 'id' => $item->id])?>" title=""><?= $item->name?></a></h1>

                                <div class="entry__info">
                                    <a href="<?= Url::to(['view/view', 'id' => $item->id])?>" class="entry__profile-pic">
                                        <img class="avatar" src="/web/<?= $item->photo?>" alt="">
                                    </a>
                                    <!-- <ul class="entry__meta">
                                        <li><a href="#0">Jonathan Smith</a></li>
                                        <li>June 02, 2018</li>
                                    </ul> -->
                                </div>
                            </div> <!-- end entry__content -->
                            
                        </div> <!-- end entry -->
                    </div> <!-- end featured__slide -->

                </div>

                <?php endforeach;?>


                    

                                        
                </div> <!-- end featured -->

            </div> <!-- end col-full -->
        </div>
    </section> <!-- end s-featured -->

    <section class="s-content">
        
        <div class="row entries-wrap wide">
            <div class="entries">

                
            <?php foreach($index_view as $view_value):?>

                <article class="col-block">
                    
                    <div class="item-entry" data-aos="zoom-in">
                        <div class="item-entry__thumb">
                            <a href="<?= Url::to(['view/view', 'id' => $view_value->id])?>" class="item-entry__thumb-link">
                                <img src="/web/<?= $view_value->photo?>" alt="">
                                     
                                     
                                     <!-- srcset="images/thumbs/post/lamp-400.jpg 1x, images/thumbs/post/lamp-800.jpg 2x"  -->
                            </a>
                        </div>
        
                        <div class="item-entry__text">    
                            <div class="item-entry__cat">
                                <span><?= $view_value->genre?></span> 
                            </div>
    
                            <h1 class="item-entry__title"><a href="<?= Url::to(['view/view', 'id' => $view_value->id])?>"><?= $view_value->name?></a></h1>
                                
                            <div class="item-entry__date">
                                <a href="<?= Url::to(['view/view', 'id' => $view_value->id])?>">Перейти к представлению</a>
                            </div>
                        </div>
                    </div> <!-- item-entry -->

                </article> <!-- end article -->
            <?php endforeach;?>

                

              

            </div> <!-- end entries -->
        </div> <!-- end entries-wrap -->

        <!-- <div class="row pagination-wrap">
            <div class="col-full">
                <nav class="pgn" data-aos="fade-up">
                    <ul>
                        <li><a class="pgn__prev" href="#0">Prev</a></li>
                        <li><a class="pgn__num" href="#0">1</a></li>
                        <li><span class="pgn__num current">2</span></li>
                        <li><a class="pgn__num" href="#0">3</a></li>
                        <li><a class="pgn__num" href="#0">4</a></li>
                        <li><a class="pgn__num" href="#0">5</a></li>
                        <li><span class="pgn__num dots">…</span></li>
                        <li><a class="pgn__num" href="#0">8</a></li>
                        <li><a class="pgn__next" href="#0">Next</a></li>
                    </ul>
                </nav>
            </div>
        </div> -->

        <div class="text-center">
            <a class="btn btn--stroke" href="<?= Url::to(['view/index']) ?>">Cмотреть все представления</a>
        </div>
        
     
    </section> <!-- end s-content -->



