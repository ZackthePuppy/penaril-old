<?php

namespace app\controllers;
use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\widgets\ActiveForm;

class AdvancedxtController extends Controller
{
  public function actionIndex()
  {
    return $this->render('index', []);
  }

  public function actionTreatment()
  {
    return $this->render('treatment', []);
  }

  public function actionInfo()
  {
    $model = new \app\models\Forms\LeadGenForm();
      $model->setAttributes($_SESSION['lead-gen']??null);

      if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
          Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
          return \yii\widgets\ActiveForm::validate($model);
      }

    return $this->render('info', ['model' => $model]);
  }

  public function actionOrder()
  {
      $model = new \app\models\Forms\OrderForm();

      // validate any AJAX requests fired off by the form
      if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
        Yii::$app->response->format = Response::FORMAT_JSON;

        return ActiveForm::validate($model);
      }

      $model->setAttributes($_SESSION['lead-gen']??null);

      return $this->render('order', ['model' => $model]);
  }
}
