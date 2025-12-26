<?php

namespace app\modules\supps\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;

class LeadCaptureController extends Controller
{

  public function actionIndex() {
    $model = new \app\models\Forms\LeadGenForm();
    return $this->render('index',['model' => $model]);
  }

}