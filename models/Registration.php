<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $username
 * @property string $password
 * @property string $mail
 * @property int $admin
 */
class Registration extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    public $confirm_pswd;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['username', 'password', 'mail',], 'required'],
            [['admin'], 'safe'],
            [['username', 'password', 'mail'], 'string', 'max' => 255],
            ['mail', 'email'],
            ['confirm_pswd', 'compare', 'compareAttribute' => 'password'],
            ['username', 'unique', 'targetAttribute' => 'username', 'message' => 'Уже существует'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'username' => 'Имя пользователя',
            'password' => 'Пароль',
            'mail' => 'Электронная почта',
            'admin' => 'Admin',
            'confirm_pswd' => 'Повторите пароль',
        ];
    }
}
