<?php

namespace app\models;

use Yii;
use app\models\Hall;

/**
 * This is the model class for table "theatre".
 *
 * @property int $id
 * @property string $photo
 * @property string $adress
 * @property string $description
 *
 * @property Hall[] $halls
 */
class Theatre extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'theatre';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['photo', 'adress', 'description'], 'required'],
            [['description'], 'string'],
            [['photo', 'adress'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'photo' => 'Photo',
            'adress' => 'Adress',
            'description' => 'Description',
        ];
    }

    /**
     * Gets query for [[Halls]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHalls()
    {
        return $this->hasMany(Hall::className(), ['id_theatre' => 'id']);
    }
}
