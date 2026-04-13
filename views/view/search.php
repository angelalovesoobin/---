<?php 
use yii\helpers\Url;
?>

<section class="s-content s-content--top-padding s-content--narrow">

        <div class="row narrow">
            <div class="col-full s-content__header">
                <h1 class="display-1 display-1--with-line-sep">Поиск</h1>
                <p class="lead">
                    На этой странице вы можете осуществить подбоp и поиск представления по вашему вкусу
               </p>
            </div>
        </div>

        <div class="row">
            <div class="col-full s-content__main">
               

                <h4>Параметры поиска</h4>

                <form name="cForm" id="cForm" class="contact-form" method="get" action="">
                    <fieldset>

                        <div>
                            <input name="s" id="cName" class="full-width" placeholder="Название/описание" value="<?php if(!empty($_GET['s']))echo $_GET['s'];?>" type="text">
                        </div>


                        <div class="d-flex justify-content-between flex-wrap">
                            <div>
                                <h4>Сортировка по цене:</h4>
                                
                                <input type = "radio" name="price" value = "high" <?php if($_GET['price']=='high')echo "checked"?>  > Сначало низкая цена <br>
                                <input type = "radio" name="price" value = "low" <?php if($_GET['price']=='low')echo "checked"?>> Сначало высокая цена 
                            </div>
                            <div>
                            <h4>Сортировка по дате</h4>
                                <input type = "radio" name="date" value = 'young' <?php if($_GET['date']=='young')echo "checked"?>> От ранних к поздним <br>
                                <input type = "radio" name="date" value = 'old' <?php if($_GET['date']=='old')echo "checked"?>> От поздних к ранним
                            </div>
                            
                            <div>
                                <h4>Приоритет сортировки</h4>
                                <select name="priority" id="">
                                    <option value="date" <?php if($_GET['priority'] == 'date')echo "selected"?>>Дата</option>
                                    <option value="price" <?php if($_GET['priority'] == 'price')echo "selected"?>>Цена</option>
                                </select>
                            </div>
                        </div>
                       
                        

                        
                        <button type="submit" class="submit btn btn--primary btn--large full-width">Искать</button>

                    </fieldset>
                </form>


               

                
                    <br>
                     <br>
                    <br>
                     <br>
                     <br>

                    
                    <br><br> <br>
               


               


                
              

            </div> <!-- s-content__main -->
        </div> <!-- end row -->


        <div class="row entries-wrap wide">
            <?php if($model):?>
            <div class="entries">
            <?php foreach($model as $view):?>
                <article class="col-block" style = "min-width:320px;">
                    
                    <div class="item-entry" data-aos="zoom-in">
                        <div class="item-entry__thumb">
                            <a href="<?= Url::to(['view/view', 'id'=> $view->id])?>" class="item-entry__thumb-link">
                                <img src="/web/<?= $view["view"]->photo?>"  alt="">
                            </a>
                        </div>
        
                        <div class="item-entry__text">    
                            <div class="item-entry__cat">
                                <a href="#"><?= $view->hall->theatre->name?></a> 
                            </div>
    
                            <h1 class="item-entry__title"><a href="<?= Url::to(['view/view', 'id'=> $view->id])?>"> <?= $view['view']->name?></a></h1>

                            <h3><?= $view->price?> р.</h3>

                            <h4><a href="<?= Url::to(['hall/view', 'id' => $view->hall->id])?>"><?= $view->hall->name?></a></h4>
                                
                            <div class="item-entry__date"><?= date("d.m.Y H:i:s", strtotime($view->date))?></div>
                        </div>
                    </div> <!-- item-entry -->

                </article> <!-- end article -->
                <?php endforeach;?>
            </div> <!-- end entries -->
                <?php else:?>

                <h2 class = "mt-5 display-1 text-center">Не найдено</h2>

                <?php endif;?>
        </div> <!-- end entries-wrap -->
    </section>

