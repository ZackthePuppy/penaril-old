<?php
/**
 * @link http://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license http://www.yiiframework.com/license/
 */

namespace app\assets;

use yii\web\AssetBundle;

/**
 * Main application asset bundle.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */
class AdvancedxtAsset extends AssetBundle
{
  public $basePath = '@webroot';
  public $baseUrl = '@web';
  public $css = [
      [
          'href' => 'favicon.png',
          'rel' => 'icon',
          'type' => 'image/png',
      ],
    'css/main.css?v=1.04',
    '//fonts.googleapis.com/css2?family=Anton&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap',
  ];
  public $js = [
    //'js/bootstrap.bundle.min.js',
  ];
  public $depends = [
   //'yii\web\YiiAsset',
    //'yii\bootstrap5\BootstrapPluginAsset',
  ];
}
