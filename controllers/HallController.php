<?php

namespace app\controllers;
use yii\web\Controller;


use app\models\Hall;

use yii\data\Pagination;




use Yii;

class HallController extends Controller
{
    public function actionView($id){
        $hall = Hall::findOne($id);
        return $this->render('view', compact('hall'));
    }
}
