<?php

namespace app\modules\admin\models;

use Yii;

/**
 * This is the model class for table "representation".
 *
 * @property int $id
 * @property int $id_hall
 * @property int $id_view
 * @property string $date
 * @property string $price
 * @property int $current_amount_bilets
 *
 * @property Hall $hall
 * @property View $view
 */
class Representation extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'representation';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_hall', 'id_view', 'date', 'price',], 'required'],
            [['id_hall', 'id_view', ], 'integer'],
            [['date', 'current_amount_bilets'], 'safe'],
            [['price'], 'string', 'max' => 255],
            [['id_hall'], 'exist', 'skipOnError' => true, 'targetClass' => Hall::className(), 'targetAttribute' => ['id_hall' => 'id']],
            [['id_view'], 'exist', 'skipOnError' => true, 'targetClass' => View::className(), 'targetAttribute' => ['id_view' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            // 'id' => 'ID',
            'id_hall' => 'Зал',
            'id_view' => 'Театральное представление',
            'date' => 'Дата',
            'price' => 'Цена',
            'current_amount_bilets' => 'Доступно для покупки  билетов',
        ];
    }

    /**
     * Gets query for [[Hall]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHall()
    {
        return $this->hasOne(Hall::className(), ['id' => 'id_hall']);
    }

    /**
     * Gets query for [[View]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getView()
    {
        return $this->hasOne(View::className(), ['id' => 'id_view']);
    }
}
