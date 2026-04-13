<?php

namespace app\models;

use Yii;
use yii\base\Model;


class BuyForm extends Model
{
    
    public $mail;
    public $name;
    public $age;
    public $phone;
    public $num_card;
    public $secret_code;


    public function rules()
    {
        return [
            // username and password are both required
            [['mail', 'name', 'age', 'phone', 'num_card','secret_code'], 'required'],
            ['mail', 'email'],
            [['age', 'num_card','secret_code'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'mail' => 'Почта',
            'name' => 'Ваше имя',
            'age' => 'Возраст',
            'phone' => 'Телефон',
            'num_card' => 'Номер карты',
            'secret_code' => 'ЦСВ код',
        ];
    }

}
