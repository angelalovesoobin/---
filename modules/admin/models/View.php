<?php

namespace app\modules\admin\models;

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
    public $upload_photo;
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
            [['name', 'description', 'genre' ], 'required'],
            [['description'], 'string'],
            [['name', 'photo'], 'string', 'max' => 255],
            ['upload_photo', 'file', 'skipOnEmpty' => true, 'extensions' => ['png', 'jpg', 'jpeg']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
           
            'name' => 'Название представления',
            'description' => 'Описание',
            'upload_photo' => 'Превью',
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
