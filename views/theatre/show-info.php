<?php use yii\helpers\Url;?>


<section class="s-content s-content--top-padding s-content--narrow">

    <article class="row entry format-standard">

        <div class="entry__media col-full">
            <div class="entry__post-thumb">
                <img class = "w-100" src="/web/<?= $theatre->photo?>" 
                    
                        sizes="(max-width: 2000px) 100vw, 2000px" alt="">
            </div>
        </div>

        <div class="entry__header col-full">
            <h1 class="entry__header-title display-1">
                <?= $theatre->name?>
            </h1>
            <ul class="entry__header-meta">
                <li class="date">Адрес:</li>
                <li class="byline">
                    <?= $theatre->adress?>
                </li>
            </ul>
        </div>

        <div class="col-full entry__main">

            <p class="lead drop-cap"><?= $theatre->description?> </p>
            

            
        </div>
    </article>

        <div class="row add-bottom">

            <div class="col-twelve">

                <h3 class = "text-center mb-5">Представления идущие в этом театре</h3>

                <?php if(count($representations)):?>
                <div class="table-responsive">
            
                    <table>
                            <thead>
                            <tr>
                                <th>Представления</th>
                                <th>Зал</th>
                                <th>Время и дата начала представления</th>
                                <th>Цена</th>
                                <!-- <th>Свободно мест</th>
                                <th>Действие</th> -->
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach($representations as $item):?>

                            <tr>
                                <td><a href="<?= Url::to(['representation/show-info', 'id' =>$item->view->id])?>"><?= $item->view->name?></a></td>
                                <td><a href="<?= Url::to(['hall/view', 'id' => $item->hall->id])?>"><?= $item->hall->name?></a></td>
                                <td><?= $item->date?></td>
                                <td><?= $item->price?> руб.</td>
                                <!-- <td><?= $item->current_amount_bilets?></td>
                                <th>
                                    <?php if ($item->current_amount_bilets > 0):?>
                                        <a href="<?= Url::to(['representation/buy', 'id'=>$item->id])?>" class="btn btn-primary"> Купить</a>
                                    <?php else:?>
                                        Билеты закончились
                                    <?php endif;?>
                                </th> -->
                            </tr>
                            <?php endforeach;?>
                            </tbody>
                    </table>
                    

                

                </div>
                
                <?php else:?>

                <p>В этом театре не идут представления или администратор их ещё не добавил</p>

                <?php endif;?>

            </div>

    </div> <!-- end row -->


</section>

<section class = "s-content"> 

<h1 class = "display-1 text-center mb-5"> Залы в  театре</h1>
     
    <div class="row entries-wrap wide">
        

        <?php if($hall_in_theatre):?>
        <div class="entries">


            <?php foreach($hall_in_theatre as $hall):?>
            
        
            <article class="col-block">
                
                <div class="item-entry" data-aos="zoom-in">
                    <div class="item-entry__thumb">
                        <a href="/hall/view?id=<?= $hall->id?>" class="item-entry__thumb-link">
                            <img src="/web/<?= $hall->photo?>" alt="">
                        </a>
                    </div>
    
                    <div class="item-entry__text">    
                        <div class="item-entry__cat">
                            <span><?= $hall->max_people?> человек</span> 
                        </div>

                        <h1 class="item-entry__title"><a href="/hall/view?id=<?= $hall->id?>"><?= $hall->name?></a></h1>
                            
                        <div class="item-entry__date">
                            <a href="/hall/view?id=<?= $hall->id?>">Читать подробнее</a>
                        </div>
                    </div>
                </div> <!-- item-entry -->

            </article> <!-- end article -->


            <?php endforeach;?>
        </div> <!-- end entries -->

        <?php else: ?>
            <h3>Залы данного театра ещё не добавлены</h3>

        <?php endif;?>
    </div> <!-- end entries-wrap -->

</section> <!-- end s-content -->



   