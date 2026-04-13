<?php 

use yii\helpers\Url;
use app\models\LikeComment;
// use Yii;

$count_like = LikeComment::find()
->where('id_comment = :com_id')
->params([':com_id' =>$comment->id])
->count();

$like_condition = LikeComment::find()
->where('id_comment = :com_id and id_user = :user_id')
->params([':com_id' =>$comment->id, ':user_id' => Yii::$app->user->identity->id])
->count();
?>

<div class="like_container"> 
    <?php if(!Yii::$app->user->isGuest):?>

        <?php if($like_condition >= 1):?>
            <a style ="color:red;" href="<?= Url::to(['view/remove-like', 'id_comment' => $comment->id, 'id_view' => $model->id ])?>">
            &#10084;
        </a> 
        <?php else:?>
            <div style = "cursor:pointer;" onclick = "likeAjax(<?=$comment->id?>, <?= $model->id?>);"> &#10084;</div> 
        
        <?php endif;?>
    <?php else:?>
        &#10084;
    <?php endif;?>                                               
    <?= $count_like?> likes 
</div>