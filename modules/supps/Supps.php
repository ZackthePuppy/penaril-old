<?php

namespace app\modules\supps;

/**
 * Store module definition class
 */
class Supps extends \yii\base\Module
{
    /**
     * {@inheritdoc}
     */
    public $controllerNamespace = 'app\modules\supps\controllers';

    public $defaultRoute = "enlarge/index";

    /**
     * {@inheritdoc}
     */
    public function init()
    {
        parent::init();

        // custom initialization code goes here
    }
}
