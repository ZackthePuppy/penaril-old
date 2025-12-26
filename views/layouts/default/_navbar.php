<div class="overflow-hidden  w-full">
    <div class="bg-gradient-to-b from-[#E8E4D9]  to-[#CBC7BB] w-[250%] md:w-[200%]  font-semibold text-[10px] md:text-[11px] flex py-2 gap-4 pr-4 md:gap-8 md:pr-8 marquee"
         id="header-penaril">
        <div class="flex flex-1 gap-4 justify-around">
            <div >Sell out risk: <b class="text-red-700">High</b></div>
            <div class=""><img src="/images/inventory-icon-2.png"
                      class="inline-block mr-1"
                      alt="">Inventory Low
            </div>
            <div class="hidden"> <img src="/images/time-icon.png" class="inline-block mr-1" alt="">285
                bottles sold in past hour
            </div>

        </div>
        <div class="flex flex-1 gap-4 justify-around">
            <div >Sell out risk: <b class="text-red-700">High</b></div>
            <div class=""><img src="/images/inventory-icon-2.png"
                       class="inline-block mr-1"
                       alt="">Inventory Low
            </div>
            <div class="hidden"> <img src="/images/time-icon.png" class="inline-block mr-1" alt="">285
                bottles sold in past hour
            </div>

        </div>
        <div class=" flex-1 gap-4 justify-around hidden lg:flex">
            <div >Sell out risk: <b class="text-red-700">High</b></div>
            <div class=""><img src="/images/inventory-icon-2.png"
                       class="inline-block mr-1"
                       alt="">Inventory Low
            </div>
            <div class="hidden"> <img src="/images/time-icon.png" class="inline-block mr-1" alt="">285
                bottles sold in past hour
            </div>

        </div>
        <div class=" flex-1 gap-4 justify-around hidden lg:flex">
            <div >Sell out risk: <b class="text-red-700">High</b></div>
            <div class=""><img src="/images/inventory-icon-2.png"
                       class="inline-block mr-1"
                       alt="">Inventory Low
            </div>
            <div class="hidden"> <img src="/images/time-icon.png" class="inline-block mr-1" alt="">285
                bottles sold in past hour
            </div>

        </div>
    </div>
</div>




<header class="bg-[#171717]">
    <div class="container py-4  max-w-screen-2xl">
        <div class="flex justify-between items-center">
            <a href="/penaril" class=" <?= $this->params['data']['header_class'] ??  'mx-auto md:ml-0' ?>" >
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