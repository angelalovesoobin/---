<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "view".
 *
 * @property int $id
 * @property string $name
 * @property string $description
 * @property string $photo
 *
 * @property Representation[] $representations
 */
class View extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'view';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'description', 'photo'], 'required'],
            [['description'], 'string'],
            [['name', 'photo'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'description' => 'Description',
            'photo' => 'Photo',
        ];
    }

    /**
     * Gets query for [[Representations]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRepresentations()
    {
        return $this->hasMany(Representation::className(), ['id_view' => 'id']);
    }
}
