<?php
namespace app\modules\admin\models;

use Yii;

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

    public $upload_photo;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['adress', 'description', 'name'], 'required'],
            [['description', 'name'], 'string'],
            [['adress', 'upload_photo'], 'string', 'max' => 255],
            ['photo', 'safe'],
            ['upload_photo', 'file', 'skipOnEmpty' => true, 'extensions' => ['png', 'jpg', 'jpeg']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
            'upload_photo' => 'Фотография превью',
            'adress' => 'Адрес',
            'description' => 'Описание',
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
