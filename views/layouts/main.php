<?php
$asset = $this->params['asset'] ?? 'app\assets\AppAsset';


$asset::register($this);

$layout_folder = $this->params['layout'] ?? 'default';
$canonical = $_SERVER['SERVER_NAME'] . ($this->params['meta_canonical'] ?? $_SERVER['REQUEST_URI']) ?? '';
$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerMetaTag(['name' => 'canonical', 'content' => 'https://'.$canonical]);

?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Google Tag Manager -->
    <script defer fetchpriority="low">
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-N9B27WTV');
    </script>
    <!-- End Google Tag Manager -->
  <title><?= $this->title ?? Yii::$app->params['SiteName'] ?></title>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs-intersect/3.14.8/cdn.js" integrity="sha512-0HEv2fMC/Tonz3kTnT0Jz93cYwqJesppppsguSLvzH3tvOBvjnZxSrZbh0afFNepmJFOt98nHWScvB858ZXnPQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <?php $this->head(); ?>
</head>
<body class="<?=$this->params['data']['body_class'] ?? ''?>">
<!-- Google Tag Manager -->
<noscript>
    <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-N9B27WTV"
            height="0"
            width="0"
            style="display:none;visibility:hidden"></iframe>
</noscript>
<!-- End Google Tag Manager (noscript) -->
<?php $this->beginBody(); ?>
<?php require_once $layout_folder . "/_navbar.php"; ?>

<?= $content ?>

<?php require_once $layout_folder . "/_footer.php"; ?>

<?php $this->endBody() ?>
<?php
unset($_GET['url']);
$thisGet = json_encode($_GET);
?>
<script>
  var str;
  var urlArray = <?=$thisGet ?>;
  var links = document.querySelectorAll("a:not([role='tab'])");
  var forms = document.querySelectorAll("form");

  function queryParams(source) {
      var array = [];
      for (var key in source) {
        if(key != 'page')
          array.push(encodeURIComponent(key) + "=" + encodeURIComponent(source[key]));
      }
      return array.join("&");
  }


  if (urlArray.length === 0) {
      str = '';
  } else {
      str = '?' + queryParams(urlArray);
  }

  links.forEach(function (item) {
      item.setAttribute("href", item.href += str);
  });

  forms.forEach(function (item) {
      item.setAttribute("action", item.action += str);
  });
</script>
</body>
</html>
<?php $this->endPage() ?>