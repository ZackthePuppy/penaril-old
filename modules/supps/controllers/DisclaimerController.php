<?php

namespace app\modules\supps\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;

class DisclaimerController extends Controller
{

  public function actionIndex() {

    return $this->render('index');
  }

}