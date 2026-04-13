<?php

namespace app\modules\admin\controllers;

use app\modules\admin\models\Hall;
use app\modules\admin\models\HallSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use Yii;

/**
 * HallController implements the CRUD actions for Hall model.
 */
class HallController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    
    public function beforeAction($action)
    {
        if (!Yii::$app->user->identity->admin) {
            return $this->redirect("/");
        }
        return parent::beforeAction($action);
    }

    /**
     * Lists all Hall models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new HallSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Hall model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Hall model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Hall();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {

                // if($model->validate()){
                    if($model->photo = UploadedFile::getInstances($model, 'photo')){
                        $tmp_name = time().'_hall.'. $model->photo[0]->extension;
                        if($model->photo[0]->saveAs('uploads/'.$tmp_name)){
                            $model->photo = 'uploads/'.$tmp_name;
                            if($model->save(false)){
                                return $this->redirect(['view', 'id' => $model->id]);
                            }
                        }
                    }

                   
                // }
                
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Hall model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $old_pic = $model->photo;
        if ($this->request->isPost && $model->load($this->request->post()) ) {

            if($model->photo = UploadedFile::getInstances($model, 'photo')){
                $temp_name = time().'_photo.'.$model->photo[0]->extension;
           
                if($model->photo[0]->saveAs('uploads/'.$temp_name)){
                    if(file_exists($old_pic)){
                        unlink($old_pic);
                    }
                    $model->photo = 'uploads/'.$temp_name;
                }
    
            }else{
               $model->photo = $old_pic;
            }

            if($model->save(false)){
                return $this->redirect(['view', 'id' => $model->id]);
            }   

           
        }
        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Hall model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Hall model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Hall the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Hall::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
