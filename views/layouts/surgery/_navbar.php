<div class="bg-[#E8E4D9] py-3">
    <div class="container">
        <div class="flex justify-around md:justify-center items-center md:gap-x-4">
            <div class="text-black font-medium text-[10px] md:text-lg">
                Sell out risk: <span class="text-[#D60000] font-bold">High</span>
            </div>
            <div class="flex items-center text-black font-semibold text-[10px] md:text-lg">
                <img src="/images/surgery/packet_icon.png" alt="">
                <span class="ms-1.5">Inventory 98% gone</span>
            </div>
            <div class="flex items-center text-black font-semibold text-[10px] md:text-lg">
                <img src="/images/surgery/clock_icon.png" alt="">
                <span class="ms-1.5">285 bottles sold in past hour</span>
            </div>
        </div>
    </div>
</div>
<header class="bg-[#171717]">
    <div class="container py-4  max-w-screen-2xl">
        <div class="flex justify-between items-center">
            <a href="/surgery" class=" <?= $this->params['data']['header_class'] ??  'mx-auto md:ml-0' ?>" >
                <img src="/images/logo.png"
                     class=" w-full  max-w-[125px] h-[auto] "
                     alt="">
            </a>

            <div class="flex items-center gap-3 text-[14px] font-semibold text-white phone-box">

                <img src="/images/telephone-call.png" alt="" height="14" width="14">
                <a href="tel:<?= Yii::$app->params['PhoneNumber'] ?>">
                    <?= Yii::$app->params['PhoneNumber'] ?>
                </a>

            </div>

        </div>

    </div>
</header>