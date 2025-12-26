<?php
use yii\helpers\Url;

$this->title = 'Premium | Penaril';
$this->params['meta_description'] = 'Penaril Description';
$this->params['meta_keywords'] = 'Keywords';
$this->params['meta_canonical'] = NULL;
$this->params['data'] = [
    'body_class'  => '',
    'header_class'  => 'mx-auto',

];
$session = Yii::$app->session;
$session['sms_page'] = 'penaril_sms';

?>

<style>
    footer{
        display:none;
    }

</style>

<script src="https://cdn.jsdelivr.net/npm/seamless-scroll-polyfill@latest"></script>
<script src="https://cdn.jsdelivr.net/npm/wowjs@1.1.3/dist/wow.min.js"></script>
<link href="
https://cdn.jsdelivr.net/npm/wowjs@1.1.3/css/libs/animate.min.css
" rel="stylesheet">
<script>
    new WOW().init();
</script>

<div x-data="{

        showNextQ(currentq, nextq, next_section, prev_section) {
            const currentQ = document.querySelector('.' + currentq);
            const nextQ = document.querySelector('.' + nextq);

             this.scrollToTop();

            currentQ.style.display = 'none';
            nextQ.style.display = 'block';

            const childWow = nextQ.querySelectorAll('.wow');

            if (childWow) {
                childWow.forEach(child => {
                    child.classList.add('fadeInUp');
                });

            }

        },

        showNextTQ(currentq, nextq, transitionq) {
            const currentQ = document.querySelector('.' + currentq);
            const nextQ = document.querySelector('.' + nextq);
            const transitionQ = document.querySelector('.' + transitionq);
            const delay = transitionQ?.getAttribute('data-delay') || 4000;
            const element_to_click = transitionQ?.getAttribute('data-element-to-click') ?? false;


            currentQ.style.display = 'none';
            transitionQ.style.display = 'block';

            setTimeout(() => {
                    transitionQ.style.display = 'none';
                    nextQ.style.display = 'block';
                    this.scrollToTop();

                    if(element_to_click){

                      var el_to_click = document.getElementById(element_to_click);
                      el_to_click.click()
                    }
                }, delay);


        },


        scrollToTop() {

             const element = document.getElementById('header-penaril');
            seamless.scrollIntoView(element, { behavior: 'instant' });

        }

    }"
     class="font-poppins"
     id="scrollTop">
    <div class="q6">
        <div class="question q6_question1">

            <div class="container pt-8 max-w-[430px] text-center font-semibold ">
                <div class="text-[22px] tracking-tighter">
                    Did scientists just discover 22 male size activators TODAY?
                </div><br>
            </div>
            <div class="container max-w-[830px] text-center ">
                <div class="relative overflow-hidden mb-12 md:mb-8" x-data="videoPlayerQ6()"
                     x-init="init" x-intersect:enter="handleVisibility(true)" x-intersect:leave="handleVisibility(false)">
                    <video x-ref="video" class="w-full" muted playsinline >
                        <source src="https://dbsbfj4kzy6ko.cloudfront.net/assets/penaril/q6a_video_desktop.mp4" type="video/mp4">
                        Your browser does not support the video
                        tag.
                    </video>

                    <button @click="toggleMute" class="absolute right-4 top-4 z-20">
                        <template x-if="isMuted">
                            <div class="relative">
                                <svg class="h-[33.59px] w-auto text-white " fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M533.6 32.5C598.5 85.2 640 165.8 640 256s-41.5 170.7-106.4 223.5c-10.3 8.4-25.4 6.8-33.8-3.5s-6.8-25.4 3.5-33.8C557.5 398.2 592 331.2 592 256s-34.5-142.2-88.7-186.3c-10.3-8.4-11.8-23.5-3.5-33.8s23.5-11.8 33.8-3.5zM473.1 107c43.2 35.2 70.9 88.9 70.9 149s-27.7 113.8-70.9 149c-10.3 8.4-25.4 6.8-33.8-3.5s-6.8-25.4 3.5-33.8C475.3 341.3 496 301.1 496 256s-20.7-85.3-53.2-111.8c-10.3-8.4-11.8-23.5-3.5-33.8s23.5-11.8 33.8-3.5zm-60.5 74.5C434.1 199.1 448 225.9 448 256s-13.9 56.9-35.4 74.5c-10.3 8.4-25.4 6.8-33.8-3.5s-6.8-25.4 3.5-33.8C393.1 284.4 400 271 400 256s-6.9-28.4-17.7-37.3c-10.3-8.4-11.8-23.5-3.5-33.8s23.5-11.8 33.8-3.5zM301.1 34.8C312.6 40 320 51.4 320 64l0 384c0 12.6-7.4 24-18.9 29.2s-25 3.1-34.4-5.3L131.8 352 64 352c-35.3 0-64-28.7-64-64l0-64c0-35.3 28.7-64 64-64l67.8 0L266.7 40.1c9.4-8.4 22.9-10.4 34.4-5.3z"/></svg>
                                <div class="absolute top-[15px] left-0 h-[8px] w-[40px] bg-[#ff0000] rotate-45"></div>
                            </div>
                        </template>
                        <template x-if="!isMuted">
                            <svg class="h-[33.59px] w-auto text-white" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M533.6 32.5C598.5 85.2 640 165.8 640 256s-41.5 170.7-106.4 223.5c-10.3 8.4-25.4 6.8-33.8-3.5s-6.8-25.4 3.5-33.8C557.5 398.2 592 331.2 592 256s-34.5-142.2-88.7-186.3c-10.3-8.4-11.8-23.5-3.5-33.8s23.5-11.8 33.8-3.5zM473.1 107c43.2 35.2 70.9 88.9 70.9 149s-27.7 113.8-70.9 149c-10.3 8.4-25.4 6.8-33.8-3.5s-6.8-25.4 3.5-33.8C475.3 341.3 496 301.1 496 256s-20.7-85.3-53.2-111.8c-10.3-8.4-11.8-23.5-3.5-33.8s23.5-11.8 33.8-3.5zm-60.5 74.5C434.1 199.1 448 225.9 448 256s-13.9 56.9-35.4 74.5c-10.3 8.4-25.4 6.8-33.8-3.5s-6.8-25.4 3.5-33.8C393.1 284.4 400 271 400 256s-6.9-28.4-17.7-37.3c-10.3-8.4-11.8-23.5-3.5-33.8s23.5-11.8 33.8-3.5zM301.1 34.8C312.6 40 320 51.4 320 64l0 384c0 12.6-7.4 24-18.9 29.2s-25 3.1-34.4-5.3L131.8 352 64 352c-35.3 0-64-28.7-64-64l0-64c0-35.3 28.7-64 64-64l67.8 0L266.7 40.1c9.4-8.4 22.9-10.4 34.4-5.3z"/></svg>
                        </template>
                    </button>

                </div>
            </div>
            <div class="container pb-24 max-w-[430px] text-center font-semibold ">
                <div class="text-[18px] tracking-tighter">
                    Next time you drop your pants, she'll be in AWE!
                </div>


                <div @click="showNextQ('q6_question1','q6_question2')"
                     class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                         font-poppins font-medium  bg-black text-white mt-12 mb-8 md:my-16">
                    Continue
                </div>
            </div>
        </div>
        <div class="question q6_question2 hidden">

            <div class="container pt-16 md:pt-24 pb-24 font-medium ">
                <div
                    class="text-[22px] md:text-3xl tracking-tighter max-w-[870px] text-center font-semibold mx-auto mb-10">
                    <span class="text-red-700">Custom-Tailor</span> Your
                    Performance with Penaril's Powerfully
                    Personalized Enhancement Formula!
                </div>

                <div class="max-w-[740px]  md:text-xl mx-auto">
                    <p class="mb-6 md:tracking-tight">
                        Penaril 100% customizable formulas let you craft a
                        <b class="text-red-700">male enhancement
                            solution</b> uniquely tailored to your needs,
                        delivering a powerful and personal approach to
                        peak performance.
                    </p>
                    <p class="mb-6 md:tracking-tight">
                        This <b class="text-red-700">game-changing</b>
                        adaptability makes Penaril the ultimate choice
                        for those who won't settle for one-size-fits-all
                        results.
                    </p>
                    <div class="-mx-4 md:mx-0">
                        <img src="/images/penaril/premium/52-graph-image.png"
                             alt="" fetchpriority="low"
                             class="my-10 min-h-[272.58px]">
                    </div>
                    <p class="mb-10 md:tracking-tight">
                        We need you to complete six essential questions.
                        Each response <b class="text-red-700">will
                            bring you closer to realizing the results</b>
                        you've been waiting for.
                    </p>

                    <div class="md:tracking-tight text-center">Click the
                        button below to start answering the questions.
                    </div>
                </div>

                <div @click="showNextQ('q6_question2','q6_question3')"
                     class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                         font-poppins font-medium  bg-black text-white my-8 md:my-16">
                    Let's get Started
                </div>
            </div>
        </div>

        <div class="question q6_question3 hidden">
            <div class="container py-20 md:py-24">
                <div class="h-[18px] bg-[#E4BB5B] relative rounded-full max-w-[360px] mx-auto mb-16">
                    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-black text-white rounded-full  px-8 font-poppins -tracking-[0.42px] text-[14px] whitespace-nowrap leading-[30px]">Question 1 of 6</div>
                </div>
                <div class="wow fadeInUp">

                    <div class="text-center  md:text-xl font-semibold  pb-12 max-w-[410px] mx-auto">
                        Let’s get straight to it-when it comes to size, what
                        ultimate results are you hungry for?
                    </div>

                    <div class="max-w-[350px] mx-auto">
                        <div @click="showNextQ('q6_question3','q6_question4')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Size 1 - 2 inches</div>
                        <div @click="showNextQ('q6_question3','q6_question4')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Size 2 - 3 inches</div>
                        <div @click="showNextQ('q6_question3','q6_question4')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Size 3 - 4 inches</div>
                        <div @click="showNextQ('q6_question3','q6_question4')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Size 4 - 5 inches</div>
                    </div>

                </div>
            </div>
        </div>
        <div class="question q6_question4 hidden">
            <div class="container py-20 md:py-24">
                <div class="h-[18px] bg-[#E4BB5B] relative rounded-full max-w-[360px] mx-auto mb-16">
                    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-black text-white rounded-full  px-8 font-poppins -tracking-[0.42px] text-[14px] whitespace-nowrap leading-[30px]">Question 2 of 6</div>
                </div>
                <div class="wow fadeInUp">
                    <div class="text-center  md:text-xl font-semibold  pb-12 max-w-[410px] mx-auto ">
                        What drives you more: unstoppable libido or
                        commanding size?
                    </div>
                    <div class="max-w-[350px] mx-auto">
                        <div @click="showNextQ('q6_question4','q6_question5')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Size more than libido</div>
                        <div @click="showNextQ('q6_question4','q6_question5')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Libido more than size</div>
                        <div @click="showNextQ('q6_question4','q6_question5')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Both size and libido</div>
                    </div>

                </div>
            </div>
        </div>
        <div class="question q6_question5 hidden">
            <div class="container py-20 md:py-24">
                <div class="h-[18px] bg-[#E4BB5B] relative rounded-full max-w-[360px] mx-auto mb-16">
                    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-black text-white rounded-full  px-8 font-poppins -tracking-[0.42px] text-[14px] whitespace-nowrap leading-[30px]">Question 3 of 6</div>
                </div>
                <div class="wow fadeInUp">
                    <div class="text-center  md:text-xl font-semibold  pb-12 max-w-[380px] mx-auto tracking-tight">
                        Let's get real-just how hard do you want to go, or
                        how hard does she need you to be?
                    </div>
                    <div class="max-w-[500px] mx-auto">
                        <div @click="showNextQ('q6_question5','q6_question6')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            My hardness is okay, but I'm interested in size</div>
                        <div @click="showNextQ('q6_question5','q6_question6')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            I'm more interested in staying longer</div>
                        <div @click="showNextQ('q6_question5','q6_question6')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            I'd like to have a harder erection</div>
                        <div @click="showNextQ('q6_question5','q6_question6')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            I want the hardest erection possible</div>
                    </div>

                </div>

            </div>
        </div>
        <div class="question q6_question6 hidden">
            <div class="container px-[0.3rem] md:px-[1rem] py-20 md:py-24">

                <div class="h-[18px] bg-[#E4BB5B] relative rounded-full max-w-[360px] mx-auto mb-16">
                    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-black text-white rounded-full  px-8 font-poppins -tracking-[0.42px] text-[14px] whitespace-nowrap leading-[30px]">Question 4 of 6</div>
                </div>
                <div class="wow fadeInUp">
                    <div class="md:text-center  md:text-xl font-semibold  pb-12 md:max-w-[400px] mx-auto tracking-[-0.32px]">
                        How long do you want to last-are you making her
                        climax over and over, or is it time to <span class="text-nowrap md:text-wrap">go even
                                longer?</span>
                    </div>
                    <div class="max-w-[500px] mx-auto">
                        <div @click="showNextQ('q6_question6','q6_question7')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            I am staying erect long enough</div>
                        <div @click="showNextQ('q6_question6','q6_question7')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Increase the time before I have an orgasm</div>
                        <div @click="showNextQ('q6_question6','q6_question7')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px]  text-[12px] tracking-[-0.24px]  md:text-[16px] leading-[16px] md:py-2 font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Increase the time before I have an orgasm<br> and my erection hardness too.</div>
                    </div>

                </div>
            </div>
        </div>
        <div class="question q6_question7 hidden">
            <div class="container px-[0.3rem] md:px-[1rem] py-20 md:py-24">
                <div class="h-[18px] bg-[#E4BB5B] relative rounded-full max-w-[360px] mx-auto mb-16">
                    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-black text-white rounded-full  px-8 font-poppins -tracking-[0.42px] text-[14px] whitespace-nowrap leading-[30px]">Question 5 of 6</div>
                </div>
                <div class="wow fadeInUp">
                    <div class="md:text-center  md:text-xl font-semibold  pb-12 md:max-w-[380px] mx-auto tracking-[-0.32px]">
                        Ready to have harder, faster erections on demand? Do
                        you want the power to go multiple rounds in
                        a day and get aroused instantly?
                    </div>
                    <div class="max-w-[500px] mx-auto">
                        <div @click="showNextQ('q6_question7','q6_question8')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            I am okay with my erection frequency</div>
                        <div @click="showNextQ('q6_question7','q6_question8')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            I would like to have more erections, faster</div>
                        <div @click="showNextQ('q6_question7','q6_question8')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] text-[12px] tracking-[-0.24px] md:text-[16px] leading-[16px] md:py-2 font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            I am very interested in getting a rock hard <br> erection faster, and more frequently</div>
                    </div>

                </div>

            </div>
        </div>
        <div class="question q6_question8 hidden">
            <div class="container py-20 md:py-24">
                <div class="h-[18px] bg-[#E4BB5B] relative rounded-full max-w-[360px] mx-auto mb-16">
                    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-black text-white rounded-full  px-8 font-poppins -tracking-[0.42px] text-[14px] whitespace-nowrap leading-[30px]">Question 6 of 6</div>
                </div>
                <div class="wow fadeInUp">
                    <div class="md:text-center  md:text-xl font-semibold  pb-12 md:max-w-[410px] mx-auto tracking-tight">
                        Are you ready to boost your semen volume for those
                        explosive moments she craves, leaving her
                        wanting even more?
                    </div>
                    <div class="max-w-[500px] mx-auto">
                        <div @click="showNextQ('q6_question8','q7_question1')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Sure, let's try it.</div>
                        <div @click="showNextQ('q6_question8','q7_question1')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Yes, we both would find this an extreme turn on!</div>
                        <div @click="showNextQ('q6_question8','q7_question1')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            No, we both are not interested in this.</div>
                    </div>

                </div>


            </div>
        </div>

    </div>
    <div class="q7">
        <div class="question q7_question1 hidden">
            <div class="container py-20 md:py-24 text-center max-w-[600px]">
                <div class="text-3xl font-semibold text-red-700 my-10">
                    CONGRATULATIONS!
                </div>
                <p class="md:text-xl font-medium mb-16">
                    Based on your penis enlargement profile, we created a
                    tailor-fit supplement treatment for <b
                            class="text-red-700">LONGER, THICKER, and HARDER</b>
                    erections!
                </p>

                <div @click="showNextQ('q7_question1','q7_question2')"
                     class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                     font-poppins font-medium  bg-black text-white my-8 md:my-16">
                    SEE MY SUPPLEMENT TREATMENT
                </div>

            </div>

        </div>
        <div class="question q7_question2 hidden">

            <div class="container pt-5 md:pt-16 pb-24 md:max-w-[420px] ">
                <div class="mx-[-1rem] md:mx-auto text-lg md:text-3xl font-bold tracking-tight py-2 md:py-3 bg-[#C5A753] text-center rounded-t-2xl">
                    SUPPLEMENT 1 OF 3
                </div>
                <div class="mx-[-1rem]  md:mx-auto bg-[#EDEDED] pt-10 pb-5 md:py-12  bg-gradient-to-b from-[#DCDCDC] to-[#484848] relative mb-10">
                    <div class="relative z-10">
                        <img src="/images/penaril/premium/PENARIL.png"
                             class="mx-auto min-h-[290px]  max-h-[390px] md:max-h-[auto]"
                             alt="" fetchpriority="low">
                        <div class="text-center font-semibold text-[20px] md:text-[32px] tracking-tight">
                            PENARIL
                        </div>
                    </div>
                    <div
                            class="absolute bottom-0 left-0 h-[150px] md:h-[200px] w-full md:rounded-t-[60px] bg-gradient-to-b from-[#C5A753] to-[#C39D48]">
                    </div>
                </div>

                <p class=" md:text-xl mb-6 leading-6 md:leading-normal tracking-[-0.3px]">
                    Our original flagship supplement,
                    Penaril was the very first supplement we created. It
                    <b class="text-red-700">revolutionized penis enlargement!</b></p>

                <p class=" md:text-xl mb-10 leading-6 md:leading-normal tracking-[-0.3px]">
                    Penaril focuses on a <b class="text-red-700">very high potency</b>
                    of penile expansion ingredients, just take a look at the
                    label, and you can see for yourself what a
                    <b class="text-red-700">high-quality supplement</b> looks like.</p>


                <picture>
                    <source srcset="/images/penaril/premium/PENARIL-SUPPS-2.webp" type="image/webp">
                    <img src="/images/penaril/premium/PENARIL-SUPPS-2png" alt="" fetchpriority="low"
                         class="min-h-[367px]">
                </picture>

                <div @click="showNextQ('q7_question2','q7_question3')"
                     class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px] f
                     ont-poppins font-medium  bg-black text-white my-8 md:my-16">
                    Continue
                </div>

            </div>
        </div>
        <div class="question q7_question3 hidden">
            <div class="container  pt-5 md:pt-16  pb-24 md:max-w-[420px]">
                <div class="mx-[-1rem] md:mx-auto text-lg md:text-3xl font-bold tracking-tight py-2 md:py-3 bg-[#029CD5] text-center rounded-t-2xl">
                    SUPPLEMENT 2 OF 3
                </div>
                <div class="mx-[-1rem]  md:mx-auto  bg-[#EDEDED] pt-10 pb-5 md:py-12  bg-gradient-to-b from-[#DCDCDC] to-[#484848] relative mb-10">
                    <div class="relative z-10">
                        <img src="/images/penaril/premium/PENARIL-ULTRA-1.png"
                             class="mx-auto min-h-[290px] max-h-[390px] md:max-h-[auto]" alt="" fetchpriority="low">
                        <div class="text-center font-semibold text-[20px] md:text-[32px] tracking-tight text-white">
                            PENARIL ULTRA
                        </div>
                    </div>
                    <div class="absolute bottom-0 left-0 h-[150px] md:h-[200px] w-full md:rounded-t-[60px] bg-[#029CD5]"></div>
                </div>

                <p class="tracking-[-0.3px] md:text-xl mb-6 leading-6 md:leading-normal">
                    Penaril Ultra works synergistically
                    with
                    Penaril. It has a <b class="text-red-700">higher dosage of ingredients</b> that
                    focus on blood flow, which will deliver a <b class="text-red-700">much
                        harder erection,</b> while a the same time contribute to the
                    size benefits of Penaril.</p>
                <p class="tracking-[-0.3px] md:text-xl mb-12 leading-6 md:leading-normal">
                    Penaril Ultra by itself is a penis
                    enlargement supplement, and many men have seen massive
                    results from taking Penaril Ultra alone. </p>

                <p class="tracking-[-0.3px] text-center text-xl mb-6 leading-6 md:leading-normal font-semibold">
                    Here is the label so you can see for
                    yourself how powerful Penaril Ultra is:</p>


                <picture>
                    <source srcset="/images/penaril/premium/PENARIL-ULTRA-SUPPS-2.webp" type="image/webp">
                    <img src="/images/penaril/premium/PENARIL-ULTRA-SUPPS-2.png" alt="" fetchpriority="low"
                         class="min-h-[358px]">
                </picture>

                <div @click="showNextQ('q7_question3','q7_question4')"
                     class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                     font-poppins font-medium  bg-black text-white my-8 md:my-16">
                    Continue
                </div>

            </div>
        </div>
        <div class="question q7_question4 hidden">
            <div class="container  pt-5 md:pt-16  pb-24 md:max-w-[420px]">
                <div class="mx-[-1rem] md:mx-auto text-lg md:text-3xl font-bold tracking-tight py-2 md:py-3 bg-[#539436] text-center rounded-t-2xl">
                    SUPPLEMENT 3 OF 3
                </div>
                <div class="mx-[-1rem]  md:mx-auto bg-[#EDEDED] pt-10 pb-5 md:py-12  bg-gradient-to-b from-[#DCDCDC] to-[#484848] relative mb-10">
                    <div class="relative z-10">
                        <img src="/images/penaril/premium/PENARIL-PRIME-1.png"
                             class="mx-auto min-h-[290px]  max-h-[390px] md:max-h-[auto]" alt="" fetchpriority="low">
                        <div class="text-center font-semibold text-[20px] md:text-[32px] tracking-tight text-white">
                            PENARIL PRIME
                        </div>
                    </div>
                    <div class="absolute bottom-0 left-0 h-[150px] md:h-[200px] w-full md:rounded-t-[60px] bg-gradient-to-t from-[#00711f] to-[#10c342]" ></div>
                </div>

                <p class="tracking-[-0.3px] md:text-xl mb-6 leading-6 md:leading-normal">
                    Penaril Prime is a leading supplement
                    for penile growth. It is our <b class="text-red-700">second-best penis
                        enlargement supplement,</b> to Penaril.</p>

                <p class="tracking-[-0.3px] md:text-xl mb-12 leading-6 md:leading-normal">For men that want
                    to <b class="text-red-700">add significant size</b> to their <b class="text-red-700">peak erections,</b> this is
                    the supplement you need to try! It is a
                    powerhouse for male enhancement, and works as a
                    dual-matrix with Penaril to deliver unparalleled
                    results. </p>

                <p class="text-xl mb-6 leading-6 md:leading-normal text-center font-semibold">
                    Check out the award winning<br> Penaril
                    Prime label:</p>


                <picture>
                    <source srcset="/images/penaril/premium/PENARIL-PRIME-SUPPS-2.webp" type="image/webp">
                    <img src="/images/penaril/premium/PENARIL-PRIME-SUPPS-2.png" alt="" fetchpriority="low"
                         class="min-h-[356px]">
                </picture>

                <div @click="showNextQ('q7_question4','q7_question5')"
                     class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                     font-poppins font-medium  bg-black text-white my-8 md:my-16">
                    Continue
                </div>

            </div>
        </div>

        <div class="question q7_question5 hidden">
            <div class="container pt-16 pb-24 max-w-[540px] md:text-center">
                <div class="text-center text-[30px] md:text-3xl font-bold tracking-tight pb-8">
                    AMAZING!
                </div>

                <p class=" md:text-lg mb-6 leading-[25px] md:tracking-tight">
                    With <b class="text-red-700">PENARIL, PENARIL ULTRA,</b> and
                    <b class="text-red-700">PENARIL PRIME</b> you can definitely achieve peak length
                    thickness, and<br class="hidden md:block"> harder
                    erections!</p>

                <div @click="showNextQ('q7_question5','q8_question1')"
                     class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                     font-poppins font-medium  bg-black text-white my-8 md:my-16">
                    Continue
                </div>
            </div>
        </div>
        <div class="q8">
            <div class="question q8_question1 hidden">
                <div class="container px-5 md:px-6  pt-16 pb-28  max-w-[1080px]">
                    <div class="text-center font-semibold text-2xl tracking-tight mb-10">
                        Critical Knowledge <span class="text-nowrap">You Can't Afford to Miss!</span>
                    </div>
                    <div class="text-center tracking-tight md:text-lg mb-10 ">
                        Penaril crushes the competition with its powerful
                        three-step system.
                    </div>
                    <div class="flex flex-wrap justify-center md:flex-nowrap gap-8 mb-10 tracking-[-0.3px]">
                        <div class="max-w-[315px]">
                            <picture>
                                <source srcset="/images/penaril/premium/65-STAGE-1.webp" type="image/webp">
                                <img src="/images/penaril/premium/65-STAGE-1.png" alt="" fetchpriority="low"
                                     class="min-h-[164px]">
                            </picture>
                            <p class=" py-6  md:text-xl !leading-normal">
                                Penaril's powerful PDE-5 inhibitors fuel intense
                                blood flow to the penile chambers, <b class="text-red-700">creating
                                    stronger, harder erections,</b> This advanced
                                formula elevates male performance, <b class="text-red-700">maximizing
                                    strength and endurance.</b>
                            </p>
                        </div>

                        <div class="max-w-[315px]">
                            <picture>
                                <source srcset="/images/penaril/premium/65-STAGE-2.webp" type="image/webp">
                                <img src="/images/penaril/premium/65-STAGE-2.png" alt="" fetchpriority="low"
                                     class="min-h-[164px]">
                            </picture>
                            <p class=" py-6 md:text-xl !leading-normal">
                                Penaril activates powerful testosterone drivers,
                                <b class="text-red-700">intensifying your body's response to
                                    arousal</b> with a flood of blood to the penile
                                arteries. This results in a commanding <b class="text-red-700">boost to
                                    erectile strength and performance,</b> elevating
                                your prowess to new levels.
                            </p>
                        </div>

                        <div class="max-w-[315px]">
                            <picture>
                                <source srcset="/images/penaril/premium/65-STAGE-3.webp" type="image/webp">
                                <img src="/images/penaril/premium/65-STAGE-3.png" alt="" fetchpriority="low"
                                     class="min-h-[164px]">
                            </picture>
                            <p class=" py-6 md:text-xl !leading-normal">
                                Penaril pushes your body beyond its natural
                                limits, expanding penile chambers for
                                <b class="text-red-700">significant gains in size and hardness.</b>
                                Experience a total transformation in <b class="text-red-700">length,
                                    thickness, and power</b> like never before.

                            </p>
                        </div>


                    </div>

                    <div class="text-center text-xl tracking-tight font-semibold">
                        When it comes to performance, we dominate the
                        competition.
                    </div>

                    <div @click="showNextQ('q8_question1','q8_question3')"
                         class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                     font-poppins font-medium  bg-black text-white my-8 md:my-16">
                        Continue
                    </div>

                </div>
            </div>

            <div class="question q8_question3 hidden">
                <div class="container pt-16 md:pt-36 pb-6 md:pb-16 max-w-[900px]">
                    <div class="text-center text-xl md:text-2xl font-semibold tracking-tight mb-10">
                        What Makes Standardized Extracts So Powerful and
                        Essential?
                    </div>

                    <div class="tracking-[-0.3px] md:text-xl mb-6">Standardized extracts
                        are the powerhouse ingredients loaded with
                        concentrated active compounds that exponentially boost
                        the potency and effectiveness of any formula.
                    </div>

                    <div class="tracking-[-0.3px] md:text-xl mb-6">Unlike ordinary
                        supplement powders derived from dried herbs,
                        these extracts are purified to deliver a precise,
                        amplified dose of active components.
                    </div>

                    <div class="tracking-[-0.3px] md:text-xl mb-16">When it comes to penis
                        enhancement, you need a supplement packed
                        with standardized extracts to accelerate growth and
                        maximize the enlargement you've always desired.
                    </div>

                    <picture>
                        <source srcset="/images/penaril/premium/66-image.webp" type="image/webp">
                        <img src="/images/penaril/premium/66-image.png" class="mx-auto min-h-[162px]" alt=""
                             fetchpriority="low">
                    </picture>

                    <div @click="showNextQ('q8_question3','q8_question4')"
                         class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                     font-poppins font-medium  bg-black text-white my-8 md:my-16">
                        See what experts have to say
                    </div>

                </div>

            </div>
            <div class="question q8_question4 hidden">
                <div class="bg-[radial-gradient(circle_at_bottom,#555_0%,#070707_70%)] text-white pb-6 overflow-hidden">
                    <div class="container">
                        <div class="text-center md:font-xl pt-10">
                            Experts in this business agree,
                        </div>
                        <hr class="my-[10px] border-[#353535]">
                        <div class="text-center font-semibold text-xl md:text-3xl italic pb-16">
                            that Penaril Customized
                            formulations <br>
                            deliver the <span class="text-[#FF3F3F]">Penis Transformation You Most Desire!</span>
                        </div>
                    </div>
                    <picture>
                        <source srcset="/images/penaril/premium/67-bottle-rating-4.webp" type="image/webp">
                        <img src="/images/penaril/premium/67-bottle-rating-4.png" class="mx-auto min-h-[304px] "
                             fetchpriority="low">
                    </picture>
                </div>
                <div class="container pt-24 md:pt-36 pb-24 md:pb-40">
                    <div class="mx-[-0.8rem] md:mx-auto flex flex-wrap justify-center gap-10 tracking-[-0.3px]">
                        <div class="bg-[#F3F4F6] md:max-w-[400px] pb-8 px-4 relative">
                            <div class="bg-[#E4BB5B] max-w-[210px] h-[7px] rounded-r-full -ml-5"></div>

                            <img src="/images/penaril/premium/1%20Supplement%20Rant.png"
                                 alt="" fetchpriority="low"
                                 class="my-5">

                            <p class="">
                                When it comes to penis enhancement, you need a supplement packed with standardized extracts to accelerate growth and maximize the enlargement you've always desired.
                            </p>

                        </div>
                        <div class="bg-[#F3F4F6] md:max-w-[400px] pb-8 px-4 relative ">
                            <div class="bg-[#E4BB5B] max-w-[210px] h-[7px] rounded-r-full -ml-5"></div>

                            <img src="/images/penaril/premium/2%20MFT.png"
                                 alt="" fetchpriority="low"
                                 class="my-5">

                            <p class="">
                                "We've reviewed countless testosterone
                                supplements, but Penaril stands unmatched with
                                its
                                powerful 2500mg daily dosage, premium extracts,
                                and cutting-edge formula. If you're aiming
                                to dominate the competition, Penaril is the
                                clear choice for superior results."
                            </p>

                        </div>
                        <div class="bg-[#F3F4F6] md:max-w-[400px] pb-8 px-4 relative">
                            <div class="bg-[#E4BB5B] max-w-[210px] h-[7px] rounded-r-full -ml-5"></div>

                            <img src="/images/penaril/premium/sex-pills.png"
                                 alt="" fetchpriority="low"
                                 class="my-5 w-[157px]">

                            <p class="">
                                "Penaril stands as the undisputed king of
                                testosterone supplements, offering more than
                                just
                                enhancement-it's the ultimate formula for any
                                goal a man aims to achieve. Priced far below
                                its true worth, Penaril sends a clear message to
                                overpriced competitors: it's here to take
                                over
                            </p>

                        </div>
                        <div class="bg-[#F3F4F6] md:max-w-[400px] pb-8 pl-4 pr-7 md:px-4 relative">
                            <div class="bg-[#E4BB5B] max-w-[210px] h-[7px] rounded-r-full -ml-5"></div>

                            <img src="/images/penaril/premium/supplement-view.png"
                                 alt="" fetchpriority="low"
                                 class="my-5  w-[184px]">

                            <p class="">
                                "Penaril is on an entirely different level, so much so that after this review, we'll need to raise the bar for all other supplements-it's just that superior. If you're looking for guaranteed, unmatched results, Penaril is the only choice and nothing else comes close"
                            </p>

                        </div>
                        <div class="bg-[#F3F4F6] md:max-w-[400px] pb-8 px-4 relative">
                            <div class="bg-[#E4BB5B] max-w-[210px] h-[7px] rounded-r-full -ml-5"></div>

                            <img src="/images/penaril/premium/5%20total-mens-lifestyle.png"
                                 alt=""
                                 fetchpriority="low" class="my-5">

                            <p class="">
                                "Penaril rises as the ultimate force in penis
                                enhancement, delivering results that redefine
                                expectations and empower confidence like nothing
                                else. Other products fade in comparison,
                                years behind in innovation-this is the
                                breakthrough no man should miss."
                            </p>

                        </div>

                    </div>

                    <div @click="showNextQ('q8_question4','q9_question1')"
                         class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                     font-poppins font-medium  bg-black text-white my-8 md:my-16">
                        Continue
                    </div>
                </div>
            </div>
        </div>
        <div class="q9">

            <div class="question q9_question1 hidden">
                <div class="container py-20 md:py-24">
                    <div class="wow fadeInUp">

                        <div class="text-center text-xl  tracking-tight pb-12 max-w-[850px] mx-auto">

                            <div class="text-[22px] font-semibold">Great! You're almost
                                done.
                            </div>

                            <br><br>
                            <div class="text-[16px] md:font-semibold text-left md:text-center md:text-[20px]">
                                Our premium supplements, crafted with the
                                highest-quality ingredients, are <b class="text-red-700">NEVER SOLD</b> on
                                Amazon,
                                Walmart,or eBay.
                                <br><br>
                                Those platforms simply aren't fit for
                                safeguarding your health. With counterfeit risks
                                and
                                improper storage rampant, we ensure our elite
                                products are available only through our official
                                website, delivered discreetly and directly to
                                your door for uncompromised quality and
                                authenticity.
                            </div>
                        </div>

                        <div class="max-w-[350px] mx-auto">
                            <div @click="showNextTQ('q9_question1','q9_question9', 'q9_question8')"
                                 class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px]
                             font-poppins font-medium  bg-black text-white my-8 md:my-16 md:text-[16px]">
                                I Acknowledge that I read this
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="question q9_question8 hidden" data-delay="11000" data-element-to-click="premium_order_link">
                <div class="container pt-16 md:pt-32">

                    <a href="/penaril/order3" id="premium_order_link" class="q9_question9 opacity-0">Order Page</a>

                    <div>
                        <img src="/images/penaril/premium/hourglass-icon.png"
                             class="mx-auto max-w-20 md:max-w-none"
                             alt="" fetchpriority="low">
                    </div>
                    <div class="pt-16 mx-auto max-w-[500px]">
                        <div class="flex items-start wow fadeInUp"
                             data-wow-offset="200"
                             data-wow-delay="0.5s">
                            <img src="/images/check5.png" alt="" fetchpriority="low">
                            <span class="text-xl font-semibold tracking-tight ml-4">Reviewing your answers</span>
                        </div>
                        <div class="flex items-start my-5 wow fadeInUp"
                             data-wow-offset="200"
                             data-wow-delay="4s">
                            <img src="/images/check5.png" alt="" fetchpriority="low">
                            <span class="text-xl font-semibold tracking-tight ml-4">Determining what supplements are best
                                for you</span>
                        </div>
                        <div class="flex items-start wow fadeInUp"
                             data-wow-offset="200"
                             data-wow-delay="7s">
                            <img src="/images/check5.png" alt="" fetchpriority="low">
                            <span class="text-xl font-semibold tracking-tight ml-4">Thank you for answering our screening
                                questions.</span>
                        </div>

                    </div>
                </div>
            </div>


        </div>
    </div>
</div>

<div
        x-data="ageVerificationModal()"
        x-init="$nextTick(() => showModal())"
        x-show="open"
        class="fixed inset-0 backdrop-blur-sm bg-black/30 flex items-center justify-center z-50"
>
    <div
            @click.away="/* prevent closing */"
            class="bg-white rounded-[20px] px-5 py-12 max-w-[390px] md:max-w-[450px] w-full text-center"
    >
        <h1 class="text-[#030303] text-4xl tracking-tight font-bold">
            Are you 18+?
        </h1>
        <h2 class="text-2xl text-[#030303] tracking-tight font-medium my-5">Mature Content</h2>
        <p class="text-center text-base text-[#8D8D91] mb-5">
            This page is restricted to individuals aged 18 and <br class="hidden md:inline-block"> above.
        </p>

        <div class="flex justify-center space-x-2 mb-8 px-7">
            <div style="position:relative; width:100%">
                <label
                        style="position:absolute!important;top:-10px!important;left:50%!important;transform:translateX(-50%)!important;font-size:12px!important;background:#fff!important;padding:0 10px!important;"
                       >
                    Month
                </label>
                <select
                        x-model="birthMonth"
                        @change="updateDays()"
                        style="border-radius:8px!important;width:100%!important;border:1px solid #8D8D91!important;padding:10px!important;font-size:16px!important;
                >
                    <option value="">MM</option>
                    <template x-for="(monthName, index) in monthNames" :key="index">
                        <option :value="index + 1" x-text="monthName"></option>
                    </template>
                </select>
            </div>

            <div style="position:relative; width:100%">
                <label
                        style="position:absolute!important;top:-10px!important;left:50%!important;transform:translateX(-50%)!important;font-size:12px!important;background:#fff!important;padding:0 10px!important;">
                    Day
                </label>
                <select
                        x-model="birthDay"
                        style="border-radius:8px!important;width:100%!important;border:1px solid #8D8D91!important;padding:10px!important;font-size:16px!important;"
                >
                    <option value="">DD</option>
                    <template x-for="d in daysInMonth" :key="d">
                        <option x-text="String(d).padStart(2, '0')" :value="String(d).padStart(2, '0')"></option>
                    </template>
                </select>
            </div>

            <div style="position:relative; width:100%">
                <label
                        style="position:absolute!important;top:-10px!important;left:50%!important;transform:translateX(-50%)!important;font-size:12px!important;background:#fff!important;padding:0 10px!important;">
                    Year
                </label>
                <select
                        x-model="birthYear"
                        @change="updateDays()"
                        style="border-radius:8px!important;width:100%!important;border:1px solid #8D8D91!important;padding:10px!important;font-size:16px!important;
                >
                    <option value="">YYYY</option>
                    <template x-for="y in years" :key="y">
                        <option x-text="y" :value="y"></option>
                    </template>
                </select>
            </div>
        </div>

        <button
                @click="verifyAge()"
                class=" text-base text-white py-3 bg-[#030303] mb-5 w-full cursor-pointer rounded-full">
            Enter Site
        </button>
        <a href="https://www.google.com/search?q=penaril"
           class="text-base text-[#A3A3A3]">
            I’m not 18
        </a>
    </div>
</div>

<style>

    .center-logo {
        margin: 0 auto;
    }

    .phone-box {
        display: none !important;
    }
</style>

<script>
    function ageVerificationModal() {
        return {
            open: false,
            birthMonth: '',
            birthDay: '',
            birthYear: '',
            daysInMonth: [],
            years: [],
            monthNames: [
                'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul',
                'Aug', 'Sep', 'Oct', 'Nov', 'Dec',
            ],

            showModal() {
                this.open = true;
                const today = new Date();
                const currentYear = today.getFullYear();

                this.years = Array.from({ length: 101 }, (_, i) => currentYear - i);

                const defaultYear = currentYear - 18;

                this.birthYear = defaultYear;
                this.birthMonth = today.getMonth() + 1;  // number

                this.updateDays(); // generate daysInMonth based on birthMonth and birthYear

                // Now set birthDay after daysInMonth exists
                let day = String(today.getDate()).padStart(2, '0');
                if (parseInt(day) > this.daysInMonth.length) {
                    day = String(this.daysInMonth.length).padStart(2, '0');
                }
                this.birthDay = day;
            },

            updateDays() {
                let month = parseInt(this.birthMonth);

                if (!month) {
                    this.daysInMonth = Array.from({ length: 31 }, (_, i) => i + 1);
                    return;
                }

                const year = parseInt(this.birthYear) || new Date().getFullYear();
                const days = new Date(year, month, 0).getDate();

                this.daysInMonth = Array.from({ length: days }, (_, i) => i + 1);

                if (parseInt(this.birthDay) > days) {
                    this.birthDay = '';  // reset to empty so placeholder "DD" shows
                }
            },

            verifyAge() {
                if (!this.birthMonth || !this.birthDay || !this.birthYear) {
                    alert('Please select complete date of birth.');
                    return;
                }
                const birthDate = new Date(this.birthYear, this.birthMonth - 1, this.birthDay);
                const today = new Date();
                let age = today.getFullYear() - birthDate.getFullYear();
                const m = today.getMonth() - birthDate.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                    age--;
                }

                if (age >= 18) {
                    this.open = false;
                } else {
                    alert('You must be at least 18 years old to enter this site.');
                }
            }
        }
    }

    function videoPlayerQ6() {
        return {
            isPlaying: false,
            isMuted: true,
            wasManuallyPaused: false,
            //videoSource: '',

            init() {
                this.$refs.video.muted = this.isMuted;
                // this.setVideoSource();
            },

            setVideoSource() {
                /*const isMobile = window.matchMedia("(max-width: 640px)").matches;
                this.videoSource = isMobile ? "https://dbsbfj4kzy6ko.cloudfront.net/assets/penaril/q6_video_mobile.mp4" :
                    "https://dbsbfj4kzy6ko.cloudfront.net/assets/penaril/q6_video_desktop.mp4";
                this.$refs.video.load();*/
            },

            handleVisibility(isVisible) {
                if (isVisible) {
                    this.wasManuallyPaused || this.playVideo();
                } else {
                    this.pauseVideo();
                }
            },

            playVideo() {
                if(!this.isPlaying){
                    this.$refs.video.play();
                }
                this.isPlaying = true;
            },

            pauseVideo() {
                this.$refs.video.pause();
                this.isPlaying = false;
            },

            togglePlayPause() {
                this.isPlaying ? this.pauseVideo() : this.playVideo();
                this.wasManuallyPaused = this.isPlaying ? false : true;
            },

            toggleMute() {
                this.isMuted = !this.isMuted;
                this.$refs.video.muted = this.isMuted;
            }
        };
    }
</script>