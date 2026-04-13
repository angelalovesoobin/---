
<section class="s-content s-content--top-padding s-content--narrow" >
    <div class="row narrow">
        <div class="col-full s-content__header">
            <h1 class="display-1 display-1--with-line-sep">Тетры</h1>
            <p class="lead">
                На данной странице представлены все тетры, которые добавлены на этом сайте для обзора
            </p>
        </div>
    </div>
</section>


<section class = "s-content">
<?php foreach($theatres as $theatre):?>
    
    <div class="row mt-5 pb-4">
        <div class="col-lg-7">
        <img src="/web/<?= $theatre->photo?>" class = "img-fluid" alt="">
        </div>
        <div class="col-lg-5">
            <h3><?= $theatre->name?></h3>
            <br>
            <b>Адрес:</b><?= $theatre->adress?><br>
            <b>Описание театра:</b> <br>
            <p><?= $theatre->description?></p>
            <br>
            <a href="/theatre/show-info?id=<?=$theatre->id?>" class = "btn btn--primary">Подробнее</a>
            
        </div>
    </div>

  
<?php endforeach;?>
</section>


