<?php

namespace app\controllers;
use yii\web\Controller;


use app\models\Representation;
use app\models\View;
use app\models\BuyForm;
use Yii;


class RepresentationController extends Controller
{
    public function actionShowInfo($id){
        $info_view = View::findOne($id);
        $model = Representation::find()->where('id_view = :id_view')->params([':id_view'=>$id])->all();
        return $this->render('show-info', compact('model', 'info_view'));

    }

    public function actionBuy($id){
        $model = Representation::findOne($id);
        $buy_form = new BuyForm();

        if ($buy_form->load(Yii::$app->request->post())) {

            $num_bilets = uniqid();
            
            // отправка на почту сообщения пользователю в виде электронного билета 
            $subject = 'Покупка билета в театр';
            $message = 'Билет на ' .$model->view->name . '  успешно оплачен \n Номер билета: '.uniqid().'';
            $headers = 'From: webmaster@example.com' . "\r\n" .
                'Reply-To: webmaster@example.com' . "\r\n" .
                'X-Mailer: PHP/' . phpversion();

            mail($buy_form->mail, $subject, $message, $headers);


            // отправка на почту сообщения администратору в виде электронного билета 
            $subject_admin = 'Покупка билета';
            $message_admin = 'Билет на ' .$model->view->name . '  успешно оплачен пользователем 
                    \n Номер билета: '.uniqid().' 
                    \n Номер зала '  . $model->hall->name  . '
                    \n В театре '  .  $model->hall->theatre->name . '\n По цене ' . $model->price;
            $headers_admin = 'From: admin@mail.com' . "\r\n" .
                'Reply-To: admin@mail.com' . "\r\n" .
                'X-Mailer: PHP/' . phpversion();

            mail('admin@mail.com', $subject_admin, $message_admin, $headers_admin);
           

            $model->current_amount_bilets = $model->current_amount_bilets - 1;

            if ($model->save(false)){
                Yii::$app->session->setFlash('success', "Билет куплен, сообщение о покупке отправлено на почту");
                return $this->redirect('/representation/show-info/?id='.$model->view->id);
            }
        }
        return $this->render('buy', compact('model', 'buy_form'));
    }
   
}
