<?php 

use yii\helpers\Url;
use yii\widgets\LinkPager;


$this->title = "Все представления";
// $this->params['breadcrumbs'][] = $this->title;
?>


<section class="s-content s-content--top-padding s-content--narrow" >
    <div class="row narrow">
        <div class="col-full s-content__header">
            <h1 class="display-1 display-1--with-line-sep">Представления</h1>
            <p class="lead">
                На данной странице представлены все представления, которые проходят в Санкт-Петербурге в различных театрах
            </p>
        </div>
    </div>
</section>

<!-- <section class="s-content s-content--top-padding s-content--narrow" >
    <div class="row narrow">
        <div class="col-full s-content__header">
            <form action="" method="get">
                <input type="text" placeholder = 'Название'> 
               
                <input type="submit" value = "Искать">
            </form>
        </div>
    </div>
</section> -->



<section class="s-content">
    
    <div class="row entries-wrap wide">
        <div class="entries">

            
        <?php foreach($model as $view_value):?>

            <article class="col-block" style = "min-width: 270px;">
                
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

    <div class="row pagination-wrap">
        <div class="col-full">
            <nav class = "pgn aos-init aos-animate">
                <?= LinkPager::widget([
                    'pagination' => $pages,
                    'options' => [
                        'class' => ''],
                    'linkOptions' => ['class' => 'pgn__num'],
                ]); ?>
            </nav>
            
        </div>
    </div>
    

</section> <!-- end s-content -->