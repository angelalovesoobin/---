<?php

use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\helpers\Html;


use app\models\LikeComment;
use app\models\DislikeComment;
use yii\widgets\Pjax;
// echo "<pre>";
// print_r($model);
// echo "</pre>";

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Все представления', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?> 

<section class="s-content s-content--top-padding s-content--narrow">

    <article class="row entry format-standard">

        <div class="entry__media col-full">
            <div class="entry__post-thumb">
                <img src="/web/<?= $model->photo?>" 
                    
                        sizes="(max-width: 2000px) 100vw, 2000px" alt="">
            </div>
        </div>

        <div class="entry__header col-full">
            <h1 class="entry__header-title display-1">
                <?= $model->name?>
            </h1>
            <!-- <ul class="entry__header-meta">
                <li class="date">June 15, 2018</li>
                <li class="byline">
                    By
                    <a href="#0">Jonathan Doe</a>
                </li>
            </ul> -->
        </div>

        <div class="col-full entry__main">

            <p class="lead drop-cap"><?= $model->description?> </p>
            
            <p>Duis ex ad cupidatat tempor Excepteur cillum cupidatat fugiat nostrud cupidatat dolor sunt sint sit nisi est eu exercitation incididunt adipisicing veniam velit id fugiat enim mollit amet anim veniam dolor dolor irure velit commodo cillum sit nulla ullamco magna amet magna cupidatat qui labore cillum sit in tempor veniam consequat non laborum adipisicing aliqua ea nisi sint ut quis proident ullamco ut dolore culpa occaecat ut laboris in sit minim cupidatat ut dolor voluptate enim veniam consequat occaecat fugiat in adipisicing in amet Ut nulla nisi non ut enim aliqua laborum mollit quis nostrud sed sed.
            </p>
            
        </div>
    </article>
    

    <div class="mt-5"></div>
    <hr>
    <div class="container">

        <?php if(!Yii::$app->user->isGuest):?>

        
            <?php $form = ActiveForm::begin([
                'id' => ''
            ]); ?>
                <?= $form->field($model_form, 'text')->textarea(['rows' => 6]) ?>

                <div class="form-group">
                    <?= Html::submitButton('ОТправить', ['class' => 'btn btn--primary btn-wide btn--large full-width']) ?>
                </div>
            <?php ActiveForm::end(); ?>



        <?php else:?>
            <a href="<?= Url::to(['site/login'])?>"><h3>Авторизируйтесь чтобы оставлять комментарии и оценивать их</h3></a>
            
        <?php endif;?>
       

        <div class="comments-wrap">
            <div id="comments" class="row">
                <div class="col-full">
                    <h3 class="h2"><?= $all_comment_count?> comments</h3>
                    <?php if($comments):?>
                        <ol class="commentlist">
                            <?php foreach($comments as $comment):?>

                                <?php
                                $count_like = LikeComment::find()
                                ->where('id_comment = :com_id')
                                ->params([':com_id' =>$comment->id])
                                ->count();

                                $like_condition = LikeComment::find()
                                ->where('id_comment = :com_id and id_user = :user_id')
                                ->params([':com_id' =>$comment->id, ':user_id' => Yii::$app->user->identity->id])
                                ->count();

                                $count_dislike = DislikeComment::find()
                                ->where('id_comment = :com_id')
                                ->params([':com_id' =>$comment->id])
                                ->count();
                                ?>

                                <li class="depth-1 comment">

                                    <div class="comment__avatar">

                                        <div class="d-flex flex-column">
                                      
                                                
                                            <div class="like_container_<?=$comment->id?> d-flex"> 
                                                <?php if(!Yii::$app->user->isGuest):?>

                                                    <?php if($like_condition >= 1):?>
                                                        <div style ="color:red; cursor:pointer;" onclick = "removeLikeAjax(<?= $comment->id?>, <?= $model->id?>);">
                                                            &#10084;
                                                        </div> 
                                                    <?php else:?>
                                                        <div style = "cursor:pointer;" onclick = "likeAjax(<?=$comment->id?>, <?= $model->id?>);"> &#10084;</div> 
                                                    
                                                    <?php endif;?>
                                                <?php else:?>
                                                    &#10084;
                                                <?php endif;?>       
                                                <div class="count ml-3">
                                                <?= $count_like?> likes 
                                                </div>                                        
                                                
                                            </div>

                                            <!-- <div class=""> 
                                                <?php if(!Yii::$app->user->isGuest):?>
                                                    <a class = "like_link" href="">&#128078;</a>
                                                <?php else:?>
                                                    &#128078; 
                                                <?php endif;?>         
                                               <?= $count_dislike?> dislikes                           
                                            </div> -->
                                            
                                        </div>
                                        
                                        <!-- <img class="avatar" src="images/avatars/user-01.jpg" alt="" width="50" height="50"> -->
                                    </div>

                                    <div class="comment__content">

                                        <div class="comment__info">
                                            <div class="comment__author"><?= $comment->user->username?></div>

                                            <div class="comment__meta">
                                                <div class="comment__time"><?= $comment->date_published?></div>
                                                <!-- <div class="comment__reply">
                                                    <a class="comment-reply-link" href="#0">Reply</a>
                                                </div> -->
                                            </div>
                                        </div>

                                        <div class="comment__text">
                                            <p><?= $comment->text?></p>
                                        </div>

                                    </div>

                                </li> 
                            <?php endforeach;?>
                        </ol>
                    <?php else:?>
                        <h3>Комментарии к представлению не опубликованы</h3>
                    <?php endif;?>
                </div>
            </div>

        </div>

    

    </div>


    <div class="text-center">
        <a class="btn" href="<?= Url::to(['representation/show-info', 'id' => $model->id])?>">Смотреть информацию о  представлении</a>
    </div>

</section>
 


