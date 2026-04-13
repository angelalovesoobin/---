<?php

namespace app\modules\admin\controllers;

use app\modules\admin\models\View;
use app\modules\admin\models\ViewSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use Yii;

/**
 * ViewController implements the CRUD actions for View model.
 */
class ViewController extends Controller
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
     * Lists all View models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new ViewSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single View model.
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
     * Creates a new View model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new View();

       
        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                // echo "<pre>";
                // print_r($model);
                // echo "</pre>";

                
                if($model->upload_photo = UploadedFile::getInstances($model, 'upload_photo')){
                    $tmp_name = time() . '_photo.' .   $model->upload_photo[0]->extension;
                    if($model->upload_photo[0] -> saveAs('uploads/' . $tmp_name)){
                        $model->photo = 'uploads/' . $tmp_name;
                        if($model->save(false)){
                            return $this->redirect(['view', 'id' => $model->id]);
                        }

                    }
                    
                }
              
               
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing View model.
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

            if($model->upload_photo = UploadedFile::getInstances($model, 'upload_photo')){
                $temp_name = time().'_photo.'.$model->upload_photo[0]->extension;
           
                if($model->upload_photo[0]->saveAs('uploads/'.$temp_name)){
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
     * Deletes an existing View model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        if(file_exists($model->photo)){
            unlink($model->photo);
        }
        $model->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the View model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return View the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = View::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
