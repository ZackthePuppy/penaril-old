<?php

namespace app\modules\store\controllers;

use yii\web\Controller;

/**
 * Default controller for the `Store` module
 */
class DefaultController extends Controller
{
    /**
     * Renders the index view for the module
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }
}
