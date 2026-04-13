<section class="s-content s-content--top-padding s-content--narrow">

<article class="row entry format-standard">

    <div class="entry__media col-full">
        <div class="entry__post-thumb">
            <img src="/web/<?= $hall->photo?>" alt="Здесь будет картинка">
        </div>
    </div>

    <div class="entry__header col-full">
        <h1 class="entry__header-title display-1">
           <?= $hall->name?>
        </h1>
        <ul class="entry__header-meta">
            <li class="date">Вместимость</li>
            <li class="byline">
                <a href="#0"> <?= $hall->max_people?> Человек</a>
            </li>
        </ul>
    </div>

    <div class="col-full entry__main">

        <p class="lead drop-cap"><?= $hall->description?></p>
        
        
    </div> <!-- s-entry__main -->

</article> <!-- end entry/article -->


</section> <!-- end s-content -->