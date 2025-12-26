<?php

namespace app\modules\supps\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;

class EnlargeController extends Controller
{

  public function actionIndex() {

    return $this->render('index');
  }

}