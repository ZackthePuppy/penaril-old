<?php
use yii\helpers\Url;

$session = Yii::$app->session;
$home_page = Url::to([$session['home_page_url'] ?? '/penaril']);
$order_page = Url::to([$session['order_page_url'] ?? '/order']);

?>
<div class="penaril-footer">
    <div class="container max-w-[1200px] flex items-center justify-center mb-16">
        <div class="rounded-full bg-gray-200 border border-gray-400 px-6 sm:px-16 py-4 text-center w-fit">
            <p class="text-gray-500 text-[10px] sm:text-base  tracking-tight">* These statements have not been evaluated by the Food and Drug Administration.
                <br class="max-sm:hidden">This product is not intended to diagnose, treat, cure, or prevent any disease.</p>
        </div>
    </div>
    <footer class="bg-[#171717] py-10">
        <div class="container">
            <div class="mb-10">
                <a href="">
                    <img src="/images/logo.png" class="mx-auto max-w-[225px]" alt="">
                </a>
            </div>
            <div class="flex items-center justify-center mb-3">
                <img src="/images/smartphone-white.png" class="mx-0 h-[24px]" alt="">
                <div class="text-[14px] text-white mx-4 text-center py-0">Call Toll Free To Order</div>
            </div>

            <div class=" mb-6 text-center">
                <a class="text-white font-semibold text-xl mx-auto" href="tel:<?= Yii::$app->params['PhoneNumber'] ?>"><?= Yii::$app->params['PhoneNumber'] ?></a>
            </div>
            <div class="text-[14px] flex flex-wrap items-center justify-center  max-w-[600px] mx-auto divide-x divide-solid text-center">
                <a class="text-white text-sm px-3" href="/dmca">DMCA</a>
                <a class="text-white text-sm px-3" href="/privacy-policy">Privacy Policy</a>
                <a class="text-white text-sm px-3" href="/terms">Terms of use</a>
                <a class="text-white text-sm px-3" href="/return-policy">Return Policy</a>

            </div>
            <hr class="border-[#2F2F2F] my-8">
            <div class="text-[14px] flex flex-wrap items-center justify-center  max-w-[600px] mx-auto divide-x divide-solid text-center">
                <div class="text-white text-sm px-3">Copyright <?=date('Y')?></div>
                <div class="text-white text-sm px-3">Penaril</div>
                <div class="text-white text-sm px-3">All Right Reserved</div>


            </div>
        </div>
    </footer>
</div>

