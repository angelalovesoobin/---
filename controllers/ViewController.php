<?php

namespace app\controllers;
use yii\web\Controller;
use app\models\View;

use app\models\Hall;
use app\models\Representation;
use app\models\Comment;
use app\models\LikeComment;
use yii\data\Pagination;




use Yii;

class ViewController extends Controller
{
    public function actionIndex(){

        // $model = View::find()->all();

        $query = View::find();
        $pages = new Pagination(['totalCount' => $query->count(), 'pageSize' => '12']);
        $model = $query->offset($pages->offset)
            ->limit($pages->limit)
            ->all();
        return $this->render('index', compact('model', 'pages'));
    }


    public function actionView($id /*$id_comment = 0*/){
        $model = View::findOne($id);

        $comments = Comment::find()
            ->where('id_view = :id_view')
            ->params([':id_view' => $id])
            ->orderBy([
                'date_published' => SORT_DESC,
            ])
            ->all();

        $all_comment_count = Comment::find()
        ->where('id_view = :id_view')
        ->params([':id_view' => $id])
        ->orderBy([
            'date_published' => SORT_DESC,
        ])
        ->count();
        
        $model_form = new Comment();
        if ($this->request->isPost) {
            if ($model_form->load($this->request->post())) {

                if($model->validate()){

                    $model_form->id_user = Yii::$app->user->identity->id;
                    $model_form->id_view = $id;
                    $model_form->date_published = date("Y-m-d H:i:s");      

                    if($model_form->save(false)){
                        return $this->redirect(['view', 'id' => $id]);
                    }
                }
            }
        } else {
            $model_form->loadDefaultValues();
        }


        // if($id_comment != 0){
        //     $model_like = new LikeComment();
        //     $model_like->id_user = Yii::$app->user->identity->id;
        //     $model_like->id_comment = $id_comment;
        //     $model_like->save(false);
        // }


        return $this->render('view', compact('model', 'model_form', 'comments', 'all_comment_count'));
    }


    public function actionGetoutLike($id_comment, $id_view){

        if(Yii::$app->request->isAjax){
           
            $model_like = new LikeComment();
            $model_like->id_user = Yii::$app->user->identity->id;
            $model_like->id_comment = $id_comment;
            $model_like->save(false);

            $count_like = LikeComment::find()
            ->where('id_comment = :com_id')
            ->params([':com_id' =>$id_comment])
            ->count();
            return $count_like;
        }

        // return $this->render('like');
        // return $this->redirect(['view', 'id' => $id_view]);
    }


    public function actionRemoveLike($id_comment, $id_view){
        if(Yii::$app->request->isAjax){
            $model_like = LikeComment::findOne(['id_comment' => $id_comment, 'id_user' => Yii::$app->user->identity->id]);
            $model_like->delete();
            
            $count_like = LikeComment::find()
            ->where('id_comment = :com_id')
            ->params([':com_id' =>$id_comment])
            ->count();
            return $count_like;
        }
    }

    
    public function actionSearch($s =0, $price = 0, $date =0, $priority=0){


        $sort_array = [];
       

        $sort_date_param = SORT_ASC;
        if($date != 'young'){
            $sort_date_param = SORT_DESC;
        }

        $sort_price_param = SORT_DESC;
        if($price != 'low') $sort_price_param = SORT_ASC;

        if($priority == 'price'){
            $sort_array["price"] = $sort_price_param;
        }else{
            $sort_array["date"] = $sort_date_param;
        }


        
        $model = Representation::find()->innerjoinWith('view')
            ->where(['like', 'name', $_GET['s']])
            ->orWhere(['like','description', $_GET['s']])
            // ->asArray()
            ->orderBy($sort_array)
            ->all();

       

        return $this->render('search', compact('model', 'sort_array'));
    }

}
