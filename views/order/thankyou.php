<?php
use yii\helpers\Url;

$this->title = 'Thank you! - '. Yii::$app->params['SiteName'];

$session = Yii::$app->session;
$home_page = Url::to([$session['home_page_url'] ?? '/']);

$this->params['data'] = [
	'body_class'  => 'thankyou-body',
];
?>
<main class="main-page thankyou-page">
  <div class="container text-center">
    <h1 class="mb-4">Thank You!</h1>
    <a href="<?=$home_page;?>" class="button">Go Back to Home Page</a>
  </div>
</main>