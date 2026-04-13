<?php

use yii\helpers\Url;


$this->title= $info_view->name;
$this->params['breadcrumbs'][] = ['label' => 'Все представления', 'url' => [Url::to(['view/index'])]];
$this->params['breadcrumbs'][] = ['label' => $this->title, 'url' => [Url::to(['view/view','id'=> $info_view->id])]];

$this->params['breadcrumbs'][] = 'Информация';
?> 

<section class="s-content s-content--top-padding s-content--narrow">

        <article class="row entry format-standard">

            <div class="entry__media col-full">
                <div class="entry__post-thumb">
                    <img src="/web/<?= $info_view->photo?>" 
                        
                         sizes="(max-width: 2000px) 100vw, 2000px" alt="">
                </div>
            </div>

            <div class="entry__header col-full">
                <h1 class="entry__header-title display-1">
                    <?= $info_view->name?>
                </h1>
                <!-- <ul class="entry__header-meta">
                    <li class="date">June 15, 2018</li>
                    <li class="byline">
                        By
                        <a href="#0">Jonathan Doe</a>
                    </li>
                </ul> -->
            </div>

        </article>

        <div class="container">

        
        <?php if($model):?>

<h3>На предсавление можно попасть:</h3> 
<div class="mt-5"></div>

<?php foreach ($model as $item):?>

    <div class="table-responsive">
        <table>
            <tr>
                <th>Театр</th>
                <th>Зал</th>
                <th>Время и дата начала представления</th>
                <th>Цена</th>
                <th>Свободно мест</th>
                <!-- <th>Действие</th> -->
            </tr>
            <tr>
                <td><a href=""><?= $item->hall->theatre->name?></a></td>
                <td><a href=""><?= $item->hall->name?></a></td>
                <td><?= $item->date?></td>
                <td><?= $item->price?> руб.</td>
                <td><?= $item->current_amount_bilets?></td>
                <!-- <th>
                    <?php if ($item->current_amount_bilets > 0):?>
                        <a href="<?= Url::to(['representation/buy', 'id'=>$item->id])?>" class="btn btn-primary"> Купить</a>
                    <?php else:?>
                        Билеты закончились
                    <?php endif;?>
                </th> -->
            </tr>
        </table>
    </div>
    <hr>
    <div class="mt-5"></div>
<?php endforeach;?>

<?php else:?>

<div class="text-center">
    <h3>Отсутсвует информации о представлениях</h3>
    <a class="btn btn--primary" href="<?= Url::to(['view/view', 'id' =>$info_view->id ])?>">Вернуться назад</a>
</div>



<?php endif;?>
</div>
</section>
              



