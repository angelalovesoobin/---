<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "hall".
 *
 * @property int $id
 * @property int $id_theatre
 * @property string $name
 * @property int $max_people
 * @property string $description
 *
 * @property Representation[] $representations
 * @property Theatre $theatre
 */
class Hall extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'hall';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_theatre', 'name', 'max_people', 'description'], 'required'],
            [['id_theatre', 'max_people'], 'integer'],
            [['description'], 'string'],
            [['name'], 'string', 'max' => 255],
            ['photo', 'safe'],
            [['id_theatre'], 'exist', 'skipOnError' => true, 'targetClass' => Theatre::className(), 'targetAttribute' => ['id_theatre' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_theatre' => 'Id Theatre',
            'name' => 'Name',
            'max_people' => 'Max People',
            'description' => 'Description',
        ];
    }

    /**
     * Gets query for [[Representations]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRepresentations()
    {
        return $this->hasMany(Representation::className(), ['id_hall' => 'id']);
    }

    /**
     * Gets query for [[Theatre]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTheatre()
    {
        return $this->hasOne(Theatre::className(), ['id' => 'id_theatre']);
    }
}
