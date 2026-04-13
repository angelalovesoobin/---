<?php

namespace app\controllers;
use yii\web\Controller;
use app\models\Theatre;

use app\models\Hall;
use app\models\Representation;

class TheatreController extends Controller
{
    public function actionIndex(){

        $theatres = Theatre::find()->all();
        return $this->render('index', compact('theatres'));
    }


    public function actionShowInfo($id){
        $theatre = Theatre::findOne($id); // тетар для показа информации о театре


        $id_hall = []; // здесь будут собраны id залов, присущих этому театру

        $halls =  Hall::find()
            ->select('id')
            ->where('id_theatre = :id')
            ->params([':id' => $id])
            ->asArray()
            ->all(); // поиск идентификаторов зала

        

        foreach($halls as $hall){
            $id_hall[]=$hall["id"];  // добавляем в массив id_hall, цифры, равные idшникам
        }

        $id_hall_str = implode($id_hall , ","); // превращаем массив в строку
    
        $representations = Representation::find() // получаем представления
            ->where('id_hall IN (:id_hall_str)') // только те, которые в тех залах, которые в театре
            ->params([':id_hall_str'=> $id_hall_str]) // вкидывание параметра с :
            ->all(); /// все


        $hall_in_theatre =  Hall::find()
            ->where('id_theatre = :id')
            ->params([':id' => $id])
            ->all();
        
        return $this->render('show-info', compact('theatre', 'representations', 'hall_in_theatre')); 
    }


}
