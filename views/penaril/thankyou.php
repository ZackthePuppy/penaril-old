<?php
use yii\helpers\Url;

$this->title = 'Thank you | Penaril';

$session = Yii::$app->session;
$home_page = Url::to([$session['home_page_url'] ?? '/']);

$this->params['data'] = [
	'body_class'  => 'thankyou-body',
];
?>

<style>
    footer{
        display:none;
    }

    .phone-box{
        display: none;
    }
</style>
<div x-data="{
    thankyouModal: false,

                    scrollToSection(sectionId) {
                        const element = document.getElementById(sectionId);
                        element.scrollIntoView({ behavior: 'smooth' });
                    },

                    showTyModal(){
                    this.thankyouModal = true;
                    }
                }"  class="font-poppins">
    <div class="container pt-14 md:pt-32 pb-12 md:pb-24">
        <div class="text-center font-semibold text-2xl md:text-4xl tracking-tight">
            Thank you for your order!
        </div>
        <div class="text-center md:text-xl text-[#C90000] pt-8 pb-14">
            Congratulations a bigger penis is in <br class="md:hidden"> your near future
        </div>
        <div class="text-center md:text-xl font-semibold">
            Penaril Customers can now get <br>
            Generic Viagra and Generic Cialis <br class="md:hidden"> 100% online!
        </div>
        <div class="bg-[#11B9C5] h-[5px] mx-auto max-w-[271px] my-5 md:my-10">
        </div>
        <div class="text-center font-semibold md:text-xl">
            Interested in more than just penis size?
        </div>
        <div class="text-center text-base pt-10 md:pt-16">
            Men, did you know that Penaril is now partnered with TotalMale RX.
        </div>
        <div class="text-center text-base py-8">
            For some men, size is not enough, and more men suffer from ED than they realize.
        </div>
        <div class="text-center text-base">
            Answer these 3 quick questions to help determine if you qualify for ED medication.
        </div>
        <div class="text-center text-[#C20000] font-semibold py-14 md:py-16">
            If approved, you can get generic Viagra and Generic Cialis 100% online. <br> Shipped discreetly to you within 24 hours.
        </div>
        <div class="text-center font-semibold">
            This special is ONLY for Penaril Customers.
        </div>
    </div>
    <div class="bg-[#ECECEC]">
        <div class="container py-32 md:py-80">
            <div class="text-center font-semibold md:text-xl pb-8 md:pb-12">
                Do you sometimes feel your erection is weaker than it should be
            </div>
            <div @click="scrollToSection('thankyou-q2')" class="max-w-[310px] md:max-w-[386px] bg-white mx-auto cursor-pointer text-center border rounded-full py-2.5 hover:bg-black hover:text-white">Yes</div>
            <div @click="scrollToSection('thankyou-q2')" class="max-w-[310px] md:max-w-[386px] bg-white mx-auto cursor-pointer text-center border rounded-full py-2.5 hover:bg-black hover:text-white mt-5">No</div>
        </div>
    </div>
    <div class="container py-32 md:py-80" id="thankyou-q2">
        <div class="text-center font-semibold md:text-xl pb-8 md:pb-12">
            At times do you lack sex-drive and libido?
        </div>
        <div @click="scrollToSection('thankyou-q3')" class="max-w-[310px] md:max-w-[386px] mx-auto cursor-pointer text-center border rounded-full py-2.5 hover:bg-black hover:text-white">Yes</div>
        <div @click="scrollToSection('thankyou-q3')" class="max-w-[310px] md:max-w-[386px] mx-auto cursor-pointer text-center border rounded-full py-2.5 hover:bg-black hover:text-white mt-5">No</div>
    </div>
    <div class="bg-[#ECECEC]" id="thankyou-q3">
        <div class="container py-32 md:py-80">
            <div class="text-center font-semibold md:text-xl pb-8 md:pb-12">
                Do you feel your quality of erections, including your peak erection could be better?
            </div>
            <div @click="showTyModal" class="max-w-[310px] md:max-w-[386px] bg-white mx-auto cursor-pointer text-center border rounded-full py-2.5 hover:bg-black hover:text-white">Yes</div>
            <div @click="showTyModal" class="max-w-[310px] md:max-w-[386px] bg-white mx-auto cursor-pointer text-center border rounded-full py-2.5 hover:bg-black hover:text-white mt-5">No</div>
        </div>
    </div>
    <!-- The modal -->
    <div x-show="thankyouModal" @click.away="thankyouModal = false"
         x-init="
    $watch('thankyouModal', (value) => {
        if (value) {
            let counter = 1;
            let counter2 = 0;

            const showLoading = () => {
                // Select the loading element based on the counter
                const loadingElement = document.querySelector('.loading' + counter);

                loadingElement.style.display = 'flex';

                if(counter > 1){
                    const loadingElementNew = document.querySelector('.loading' + counter2);
                    const loadingIcon = loadingElementNew.querySelector('.loading-icon');
                    const checkIcon = loadingElementNew.querySelector('.check-icon');
                    loadingIcon.style.display = 'none';
                    checkIcon.style.display = 'block';
                }

                    // Check if it's the last element
                    if (counter === 3) {
                        setTimeout(() => {
                            window.location.href = 'https://www.totalmalerx.com/get-started'; // Redirect after 3 seconds of the last element being shown
                        }, 3000);
                    }
                    counter2++;
                    counter++;
                    setTimeout(showLoading, 3000); // Call showLoading after 3 seconds
            };
            showLoading(); // Start showing loading elements
        }
    });
"
         class="fixed inset-0 flex items-start justify-center z-50 pt-32 md:pt-[200px]">
        <div class="bg-white py-12 px-4 md:px-20 rounded-[20px] shadow-lg max-w-[533px] w-full mx-auto">
            <div class="text-center font-bold text-[#C90000] text-2xl">
                Congratulations
            </div>
            <div class="text-center font-semibold pb-10 pt-8">
                You do pre-qualify for ED medications, such as
                Viagra and Cialis. TotalMale RX is 100% Online
                Never any doctor fees
            </div>
            <div class="loading1 align-center" style="display: none;">
                <img src="/images/loading.png" class="animate-spin loading-icon" alt="">
                <img src="/images/check5.png" class="check-icon" style="display: none;" alt="">
                <span class="ml-4 text-sm">Your $35 discount has already been applied!</span>
            </div>
            <div class="loading2  align-center my-8" style="display: none;">
                <img src="/images/loading.png" class="animate-spin loading-icon" alt="">
                <img src="/images/check5.png" class="check-icon" style="display: none;" alt="">
                <span class="ml-4 text-sm">You will now be redirected to Totalmalerx.com</span>
            </div>
            <div class="loading3  align-center" style="display: none;">
                <img src="/images/loading.png" class="animate-spin loading-icon" alt="">
                <img src="/images/check5.png" class="check-icon" style="display: none;" alt="">
                <span class="ml-4 text-sm">If not automatically redirected, <a class="text-[#0066FF] underline " href="https://www.totalmalerx.com/get-started">click here</a></span>
            </div>
        </div>
    </div>
</div>