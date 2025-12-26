<?php
use yii\helpers\Url;

$this->title = Yii::$app->params['SiteName'];
$this->params['layout'] = 'penarilsms';
$this->params['data'] = [
    'body_class'  => 'hide-footer',
    'header_class'  => 'justify-center',
    'phone_box_class'=>'hidden',

];

?>
<div class="lead-gen">
    <div class="container px-5 py-10 font-montserrat lg:w-[50%] max-w-[1200px]">
        <div class="mb-16">
            <p class="font-bold text-lg leading-7 mb-7">Due to overwhelming demand for <br class="md:hidden"> Penaril, orders are limited to one (1) per household.
            </p>
            <p class="font-bold text-lg leading-7 mb-10">
                New customers are eligible <br>
                for <span class="text-red-500">FREE 2-day</span> RUSHED shipping.
            </p>
        </div>
        <div class="font-normal text-[17px] leading-6 mb-16">
            Please enter the address where you want your order to be shipped.
        </div>
        <div class="bg-[#F6F6F6] p-5">
            <?php echo $this->render('@app/views/components/sms-lead-gen',['model'=>$model,])?>
        </div>

    </div>
</div>
<div class="validation-div max-w-[500px] py-14 mx-auto hidden">
    <div class="container">
        <div>
            <ul>
                <li class="flex items-center analyze1">
                    <svg class="position-absolute me-2 fs-3" style="left: 0; top: 5px;" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 16" fill="none">
                        <path d="M6.45766 15.2188C5.88994 15.2191 5.34547 14.9934 4.94438 14.5916L0.369217 10.0182C-0.123072 9.52573 -0.123072 8.72748 0.369217 8.23503C0.861665 7.74274 1.65992 7.74274 2.15237 8.23503L6.45766 12.5403L17.8476 1.15035C18.3401 0.658055 19.1383 0.658055 19.6308 1.15035C20.1231 1.64279 20.1231 2.44105 19.6308 2.9335L7.97094 14.5916C7.56984 14.9934 7.02538 15.2191 6.45766 15.2188Z" fill="#0FBE00"></path>
                    </svg>
                    <span class="font-medium text-lg">Address verified</span>

                </li>
                <li class="flex items-center my-5 analyze2 hidden">
                    <svg class="position-absolute me-2 fs-3" style="left: 0; top: 5px;" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 16" fill="none">
                        <path d="M6.45766 15.2188C5.88994 15.2191 5.34547 14.9934 4.94438 14.5916L0.369217 10.0182C-0.123072 9.52573 -0.123072 8.72748 0.369217 8.23503C0.861665 7.74274 1.65992 7.74274 2.15237 8.23503L6.45766 12.5403L17.8476 1.15035C18.3401 0.658055 19.1383 0.658055 19.6308 1.15035C20.1231 1.64279 20.1231 2.44105 19.6308 2.9335L7.97094 14.5916C7.56984 14.9934 7.02538 15.2191 6.45766 15.2188Z" fill="#0FBE00"></path>
                    </svg>
                    <span class="font-medium text-lg"> No existing orders confirmed</span>

                </li>
                <li class="flex items-center analyze3 hidden">
                    <svg class="position-absolute me-2 fs-3" style="left: 0; top: 5px;" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 16" fill="none">
                        <path d="M6.45766 15.2188C5.88994 15.2191 5.34547 14.9934 4.94438 14.5916L0.369217 10.0182C-0.123072 9.52573 -0.123072 8.72748 0.369217 8.23503C0.861665 7.74274 1.65992 7.74274 2.15237 8.23503L6.45766 12.5403L17.8476 1.15035C18.3401 0.658055 19.1383 0.658055 19.6308 1.15035C20.1231 1.64279 20.1231 2.44105 19.6308 2.9335L7.97094 14.5916C7.56984 14.9934 7.02538 15.2191 6.45766 15.2188Z" fill="#0FBE00"></path>
                    </svg>
                    <span class="font-medium text-lg">
                     Eligible for FREE 2-day Rushed Shipping
                </span>
                </li>
            </ul>
        </div>
        <div class="analyze4 flex-wrap hidden">
            <div class="md:text-center font-bold text-2xl py-20">
                Order within the next 10 minutes and claim Exclusive, LIMITED-TIME OFFER PLUS Free 2-day Rushed Shipping
            </div>
            <div class="w-full">
                <a href="/supps/disclaimer" class="bg-black rounded-full text-center block underline text-white py-3">Next</a>
            </div>
        </div>
    </div>
</div>

