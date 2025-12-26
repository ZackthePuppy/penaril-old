<header class="z-50">
    <div class="py-6 transition-all duration-300 bg-white">
        <div class="container flex items-center gap-1 md:gap-4  <?=$this->params['data']['header_class'] ?? 'justify-between'?>">


        <a href="/supps/enlarge">
            <picture class="">
                <img src="/images/sms/logo.png" alt="Penaril Logo" class="w-36 md:w-40">
            </picture>
        </a>
        <div class=" <?=$this->params['data']['phone_box_class'] ?? 'flex-col flex text-end'?>">
            <span class="font-semibold text-md">CALL US NOW</span>
            <a href="tel:<?= Yii::$app->params['PhoneNumber'] ?>" class="font-bold text-lg font-montserrat whitespace-nowrap"><?= Yii::$app->params['PhoneNumber'] ?></a>
        </div>

    </div>
</header>