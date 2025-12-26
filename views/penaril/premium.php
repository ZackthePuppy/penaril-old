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

?>

<style>
    footer {
        display: none;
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
        open: false,
        pdfUrl: 'https://docs.google.com/viewer?url=https://penaril.com/pdf/Penaril-Claims-Scientific-Breakdown-compressed.pdf&embedded=true',
        frameLoaded: false,
        counter: 1,
        counter2: 1,
        counter3: 1,

        handleHashChange() {

            const firstQ = document.querySelector('.q1');

             console.log(window.location.hash);

            if (window.location.hash != '') {

                let clean_hash = window.location.hash.substring(1);
                let questions = document.querySelectorAll('.question');
                questions.forEach(element => {
                    element.style.display = 'none';
                });

                if (clean_hash != 'q1') {
                    firstQ.style.display = 'none';
                } else {
                    firstQ.style.display = 'block';
                    this.firstAnimation();
                }

                if ((document.querySelectorAll('.' + clean_hash).length) < 1) {
                    firstQ.style.display = 'block';
                    this.firstAnimation();

                } else {
                    var parentElement = document.querySelector('.' + clean_hash);
                    var firstChild = parentElement.firstElementChild;
                    firstChild.style.display = 'block';
                }
                this.scrollToTop();

            } else {
                firstQ.style.display = 'block';
                this.firstAnimation();
            }

            if (location.hash === '#!/') {
                history.replaceState(null, document.title, location.pathname);

                setTimeout(function() {
                    location.replace('');
                }, 0);
            }
        },

        showNextQ(currentq, nextq, next_section, prev_section) {
            const currentQ = document.querySelector('.' + currentq);
            const nextQ = document.querySelector('.' + nextq);
            //const selectedState = document.getElementById('state').value;
             this.scrollToTop();
            if (next_section !== undefined) {
                history.replaceState(null, document.title, location.pathname  + location.search + '#' + next_section);
            }

            if (prev_section !== undefined) {
                history.pushState(null, document.title, location.pathname  + location.search + '#' + prev_section);
            }

           // if (currentq == 'q9_question9') {
//
           //     if (selectedState == '') {
           //         // Clear any previous error message
           //         document.querySelector('.err-msg').innerHTML = 'Please select your state!';
           //         return false;
           //     } else {
           //         // Display error message if no state is selected
           //         document.querySelector('.err-msg').innerHTML = '';
           //     }
           // }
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


        reloadIframe() {
            console.log('Current frameLoaded state:', this.frameLoaded);

            if (this.frameLoaded) {
                console.log('Iframe is loaded');
            } else {
                this.pdfUrl = this.pdfUrl; // Reassign the same URL to reload the iframe
                console.log('Not initially loaded, trying to reload...');
                setTimeout(() => {
                    this.reloadIframe(); // Call reloadIframe with the current context
                }, 4000);
            }
        },



        scrollToTop() {

             const element = document.getElementById('header-penaril');
            seamless.scrollIntoView(element, { behavior: 'instant' });

        },

        firstAnimation() {
            const nextQ = document.querySelector('.q1_question1');
            const transitionQ = document.querySelector('.q1_transition1');
            transitionQ.style.display = 'block';
            setTimeout(() => {
                transitionQ.style.display = 'none';
                nextQ.style.display = 'block';
                this.scrollToTop();
            }, 4000);
          history.replaceState(null, document.title, location.pathname + location.search + '#q1');
        }
    }"
    x-init="handleHashChange(); reloadIframe();
    window.addEventListener('popstate', () => handleHashChange());"
    class="font-poppins"
    id="scrollTop">


    <div class="q1">
        <div class="container py-24  q1_transition1 text-center">

            <div class="flex justify-center gap-3">
                <div class="loading-box loading-box1 h-2.5 w-10 rounded bg-[#E4BB5B]"></div>
                <div class="loading-box loading-box2 h-2.5 w-10 rounded bg-[#C89C36]"></div>
                <div class="loading-box loading-box3 h-2.5 w-10 rounded bg-[#A17919]"></div>
            </div>
            <div class="mt-10 mb-10 text-xl text-[#030303]  wow fadeInUp">
                Penaril is produced in limited quantities due to elevated formulation and sourcing standards.
            </div>
            <div class="mt-16 text-[23px] font-bold  wow fadeInUp"
                data-wow-offset="200"
                data-wow-delay="1s">
                Please answer the following
                <br>7 questions to confirm eligibility.
            </div>
        </div>
        <div class="container py-24  question q1_question1 hidden">
            <div class="h-[18px] bg-[#E4BB5B] relative rounded-full max-w-[360px] mx-auto mb-16">
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-black text-white rounded-full  px-8 font-poppins -tracking-[0.42px] text-[14px] whitespace-nowrap leading-[30px]">Question 1 of 7</div>
            </div>


            <div class="font-medium md:text-center text-[19px] md:text-xl mb-10 md:mb-16 tracking-tight">
                Have you talked with your partner about
                <br class="hidden md:inline-block"> improving confidence and performance where it matters most?
            </div>
            <div id="q1_question1_a" @click="showNextTQ('q1_question1','q1_question2','q1_transition2')"
                class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                Yes, my partner supports improved confidence and performance
            </div>
            <div id="q1_question1_b" @click="showNextTQ('q1_question1','q1_question2','q1_transition2')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                No, my partner has not expressed interest in performance improvements
            </div>

        </div>
        <div class="container max-w-[440px] py-24  question q1_transition2 hidden">
            <div class="md:text-center mb-10 text-xl tracking-tight font-medium text-[#030303] italic">
                Penaril is formulated with research-studied, naturally derived ingredients designed to support confidence, stamina, and elevated male performance.
            </div>
            <div class="flex justify-center gap-3">
                <div class="loading-box loading-box1 h-2.5 w-10 rounded bg-[#E4BB5B]"></div>
                <div class="loading-box loading-box2 h-2.5 w-10 rounded bg-[#C89C36]"></div>
                <div class="loading-box loading-box3 h-2.5 w-10 rounded bg-[#A17919]"></div>
            </div>
            <div class="mt-16 max-w-[110px] mx-auto">
                <img src="/images/penaril/premium/eprouvette.png"
                    class=""
                    alt="">
            </div>
        </div>
        <div class="container py-24  question q1_question2 hidden">
            <div class="h-[18px] bg-[#E4BB5B] relative rounded-full max-w-[360px] mx-auto mb-16">
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-black text-white rounded-full  px-8 font-poppins -tracking-[0.42px] text-[14px] whitespace-nowrap leading-[30px]">Question 2 of 7</div>
            </div>
            <div class="font-medium md:text-center text-xl mb-10 md:mb-16 tracking-tight">
                How would you describe your current experience?
            </div>
            <div id="q1_question2_a" @click="showNextTQ('q1_question2','q1_question3','q1_transition3')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                Everything feels typical; I’m not interested in a male performance supplement.
            </div>
            <div id="q1_question2_b" @click="showNextTQ('q1_question2','q1_question3','q1_transition3')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                My experience feels inconsistent, and enhancement is my primary focus.
            </div>

        </div>
        <div class="container max-w-[440px] py-24  question q1_transition3 hidden">

            <div class="md:text-center mb-10 text-xl text-[#030303] tracking-tight italic">
                These questions help determine whether Penaril aligns with your goals and expectations.
            </div>
            <div class="flex justify-center gap-3">
                <div class="loading-box loading-box1 h-2.5 w-10 rounded bg-[#E4BB5B]"></div>
                <div class="loading-box loading-box2 h-2.5 w-10 rounded bg-[#C89C36]"></div>
                <div class="loading-box loading-box3 h-2.5 w-10 rounded bg-[#A17919]"></div>
            </div>
            <div class="mt-16">
                <img src="/images/penaril/premium/paper-plane.png" class="mx-auto" alt="">
            </div>
        </div>
        <div class="container py-24  question q1_question3 hidden">
            <div class="h-[18px] bg-[#E4BB5B] relative rounded-full max-w-[360px] mx-auto mb-16">
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-black text-white rounded-full  px-8 font-poppins -tracking-[0.42px] text-[14px] whitespace-nowrap leading-[30px]">Question 3 of 7</div>
            </div>
            <div class="font-medium md:text-center text-xl tracking-tight mb-10 md:mb-16">
                How quickly would you like to notice changes in how you feel and perform?
            </div>
            <div id="q1_question3_a" @click="showNextTQ('q1_question3','q1_question4','q1_transition4')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                Within a few weeks
            </div>
            <div id="q1_question3_b" @click="showNextTQ('q1_question3','q1_question4','q1_transition4')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                Over the next 1–2 months
            </div>
            <div id="q1_question3_c" @click="showNextTQ('q1_question3','q1_question4','q1_transition4')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                Gradually over time with consistency
            </div>
            <div id="q1_question3_d" @click="showNextTQ('q1_question3','q1_question4','q1_transition4')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                I prefer long-term improvement rather than speed
            </div>

        </div>
        <div class="container max-w-[440px] py-24  question q1_transition4 hidden">
            <div class="md:text-center mb-10 text-xl font-medium text-[#030303] tracking-tight italic">
                Penaril is designed for men who value consistency, patience, and sustainable performance support.
            </div>
            <div class="flex justify-center gap-3">
                <div class="loading-box loading-box1 h-2.5 w-10 rounded bg-[#E4BB5B]"></div>
                <div class="loading-box loading-box2 h-2.5 w-10 rounded bg-[#C89C36]"></div>
                <div class="loading-box loading-box3 h-2.5 w-10 rounded bg-[#A17919]"></div>
            </div>
            <div class="mt-16">
                <img src="/images/penaril/premium/leaf-hand-icon.png"
                    class="mx-auto"
                    alt="">
            </div>
        </div>
        <div class="container py-24  question q1_question4 hidden">
            <div class="h-[18px] bg-[#E4BB5B] relative rounded-full max-w-[360px] mx-auto mb-16">
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-black text-white rounded-full  px-8 font-poppins -tracking-[0.42px] text-[14px] whitespace-nowrap leading-[30px]">Question 4 of 7</div>
            </div>
            <div class="font-medium md:text-center text-xl tracking-tight mb-10 md:mb-16">
                What is your age range?
            </div>
            <div id="q1_question4_a" @click="showNextTQ('q1_question4','q1_question5','q1_transition5')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                18 to 23</div>
            <div id="q1_question4_b" @click="showNextTQ('q1_question4','q1_question5','q1_transition5')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                24 to 35</div>
            <div id="q1_question4_c" @click="showNextTQ('q1_question4','q1_question5','q1_transition5')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                36 to 50</div>
            <div id="q1_question4_d" @click="showNextTQ('q1_question4','q1_question5','q1_transition5')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                51 to 75</div>
            <div id="q1_question4_e" @click="showNextTQ('q1_question4','q1_question5','q1_transition5')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                76 or older</div>

        </div>
        <div class="container max-w-[440px] py-24  question q1_transition5 hidden">
            <div class="md:text-center mb-10 text-xl font-medium text-[#030303] italic">
                Men across many age ranges
                <br> choose to support confidence, vitality, and performance.
            </div>
            <div class="flex justify-center gap-3">
                <div class="loading-box loading-box1 h-2.5 w-10 rounded bg-[#E4BB5B]"></div>
                <div class="loading-box loading-box2 h-2.5 w-10 rounded bg-[#C89C36]"></div>
                <div class="loading-box loading-box3 h-2.5 w-10 rounded bg-[#A17919]"></div>
            </div>
            <div class="mt-16">
                <img src="/images/penaril/premium/chart-up-icon.png"
                    class="mx-auto"
                    alt="">
            </div>
        </div>
        <div class="container py-24  question q1_question5 hidden">
            <div class="h-[18px] bg-[#E4BB5B] relative rounded-full max-w-[360px] mx-auto mb-16">
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-black text-white rounded-full  px-8 font-poppins -tracking-[0.42px] text-[14px] whitespace-nowrap leading-[30px]">Question 5 of 7</div>
            </div>
            <div class="font-medium md:text-center text-xl tracking-tight mb-10 md:mb-16">
                Have you ever felt you could show up with more confidence or presence when it matters most?
            </div>
            <div id="q1_question5_a" @click="showNextTQ('q1_question5','q1_question6','q1_transition6')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                Yes</div>
            <div id="q1_question5_b" @click="showNextTQ('q1_question5','q1_question6','q1_transition6')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                No</div>

        </div>
        <div class="container max-w-[440px] py-24  question q1_transition6 hidden">
            <div class="text-center mb-10 text-[#030303] max-w-[350px] mx-auto italic">
                <div class="mb-7 text-xl font-semibold">
                    You’re just a few clicks away from exploring a refined approach to confidence and performance.
                </div>
                <div class="-tracking-[0.6px]">
                    Penaril reflects decades of formulation experience and ingredient research.
                </div>

            </div>
            <div class="flex justify-center gap-3">
                <div class="loading-box loading-box1 h-2.5 w-10 rounded bg-[#E4BB5B]"></div>
                <div class="loading-box loading-box2 h-2.5 w-10 rounded bg-[#C89C36]"></div>
                <div class="loading-box loading-box3 h-2.5 w-10 rounded bg-[#A17919]"></div>
            </div>
            <div class="mt-16">
                <img src="/images/penaril/premium/scientific-research-icon.png"
                    class="mx-auto">
            </div>
        </div>
        <div class="container  py-24  question q1_question6 hidden">
            <div class="h-[18px] bg-[#E4BB5B] relative rounded-full max-w-[360px] mx-auto mb-16">
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-black text-white rounded-full  px-8 font-poppins -tracking-[0.42px] text-[14px] whitespace-nowrap leading-[30px]">Question 6 of 7</div>
            </div>
            <div class="font-medium md:text-center text-xl tracking-tight mb-10 md:mb-16">
                Have you tried a men’s performance
                <br class="md:hidden">supplement before?
            </div>
            <div id="q1_question6_a" @click="showNextTQ('q1_question6','q1_question7','q1_transition7')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                Yes — with a positive experience</div>
            <div id="q1_question6_b" @click="showNextTQ('q1_question6','q1_question7','q1_transition7')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                Yes — with limited results</div>
            <div id="q1_question6_c" @click="showNextTQ('q1_question6','q1_question7','q1_transition7')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                No — this would be my first</div>

        </div>
        <div class="container max-w-[440px] py-24  question q1_transition7 hidden">
            <div class="md:text-center mb-10 text-xl  font-medium text-[#030303]">
                <div class="-tracking-[0.6px] italic">
                    Penaril is crafted for men seeking a premium, thoughtfully formulated performance support option.
                </div>
            </div>
            <div class="flex justify-center gap-3">
                <div class="loading-box loading-box1 h-2.5 w-10 rounded bg-[#E4BB5B]"></div>
                <div class="loading-box loading-box2 h-2.5 w-10 rounded bg-[#C89C36]"></div>
                <div class="loading-box loading-box3 h-2.5 w-10 rounded bg-[#A17919]"></div>
            </div>
            <div class="mt-16">
                <img src="/images/penaril/premium/bolt-icon.png"
                    class="mx-auto"
                    alt="" fetchpriority="low">
            </div>
        </div>
        <div class="container py-24  question q1_question7 hidden">
            <div class="h-[18px] bg-[#E4BB5B] relative rounded-full max-w-[360px] mx-auto mb-16 ">
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-black text-white rounded-full  px-8 font-poppins -tracking-[0.42px] text-[14px] whitespace-nowrap leading-[30px]">Question 7 of 7</div>
            </div>
            <div class="font-medium md:text-center text-xl tracking-tight mb-10 md:mb-16">
                Which range best describes <br> your annual household income?
            </div>
            <div id="q1_question7_a" @click="showNextTQ('q1_question7','q2_question1','q1_transition8')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] {{ $class ?? '' }} font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                Less than $40,000</div>
            <div id="q1_question7_b" @click="showNextTQ('q1_question7','q2_question1','q1_transition8')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] {{ $class ?? '' }} font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                $40,000–$125,000</div>
            <div id="q1_question7_c" @click="showNextTQ('q1_question7','q2_question1','q1_transition8')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] {{ $class ?? '' }} font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                $126,000 or more</div>

        </div>
        <div class="container w-[340px]  md:w-[auto] py-24  question q1_transition8 hidden" data-delay="16000">
            <div class="flex justify-center  font-medium min-h-[80vh] ">
                <div class="md:max-w-[690px]">
                    <div class="flex wow fadeInUp"
                        data-wow-offset="200"
                        data-wow-delay="1s">
                        <img src="/images/check4.svg" alt="" fetchpriority="low">
                        <span class="ml-2.5 md:text-xl font-semibold">We’re reviewing your responses…</span>
                    </div>
                    <div class="flex mt-7  wow fadeInUp"
                        data-wow-offset="200"
                        data-wow-delay="3s">
                        <img src="/images/check4.svg" alt="" fetchpriority="low">
                        <span class="ml-2.5 md:text-xl font-semibold">And aligning them with a performance support profile tailored to your goals.</span>
                    </div>
                    <!--<div class="flex mt-7   wow fadeInUp"
                         data-wow-offset="200"
                         data-wow-delay="6s">
                        <img src="/images/check4.svg" alt="" fetchpriority="low">
                        <span class="ml-2.5 md:text-xl">That will deliver astonishing penis enlargement</span>
                    </div>
                    -->
                    <div class="flex mt-7   wow fadeInUp"
                        data-wow-offset="200"
                        data-wow-delay="9s">
                        <img src="/images/check4.svg" alt="" fetchpriority="low">
                        <span class="ml-2.5 md:text-xl font-semibold">Analysis Complete</span>
                    </div>
                    <div class="flex mt-7   wow fadeInUp"
                        data-wow-offset="200"
                        data-wow-delay="12s">
                        <img src="/images/check4.svg" alt="" fetchpriority="low">
                        <span class="ml-2.5 md:text-xl font-semibold">You may continue</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="q2">
        <div class="question q2_question1 hidden">
            <div class="container ">

                <div class="text-center text-xl md:text-3xl font-bold mb-8 mt-16">
                    Congratulations — You Qualify
                </div>
                <div class="font-medium  max-w-[400px] mx-auto px-3">
                    <p class="mb-5">Based on your responses, Penaril aligns with what you’re looking for in a premium performance support system.</p>

                    <p class="mb-5">This experience is designed for men who value confidence, consistency, and elevated standards — not average solutions.</p>

                    <p class="mb-5">You’re here because you’re ready to move forward with intention.</p>
                </div>
                <picture>
                    <source srcset="/images/penaril/premium/17-image.webp" type="image/webp">
                    <img src="/images/penaril/premium/17-image.png" alt="" fetchpriority="low"
                        class="mx-auto mb-5 min-h-[167px] md:mb-10">
                </picture>

                <p class="tracking-tight text-sm md:text-lg mb-5 text-center font-semibold max-w-[400px]  md:max-w-[570px] mx-auto ">
                    Confidence changes how men show up — and that presence makes all the difference.
                </p>

                <div class="mx-auto w-[107px] bg-[#E4BB5B] rounded-full h-[5px]"></div>

                <div id="q2_question1" @click="showNextQ('q2_question1','q2_question3','q2', 'q2')"
                    class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px] font-poppins font-medium  bg-black text-white my-8 md:my-16 mt-5">
                    Continue
                </div>

            </div>


        </div>
        <div class="question q2_question3 hidden ">
            <div class="container pt-16 md:pt-28 pb-36">
                <div class="pb-12 text-center text-xl font-bold text-red-700 md:pb-20 md:text-3xl">
                    Penaril’s Top 3 Performance Breakthroughs
                </div>
                <div class="text-[16px] md:text-[20px] mx-auto max-w-[750px]">

                    <div class="mx-auto mb-10" x-data="{
                            isInView: false,
                            playVideo() {
                                if (this.isInView) {
                                    this.$refs.video.play();
                                } else {
                                    this.$refs.video.pause();
                                }
                            }
                        }"
                        x-intersect:enter="isInView = true; playVideo()"
                        x-intersect:leave="isInView = false; playVideo()">
                        <video class="mx-auto aspect-video" x-ref="video"
                            poster="/images/penaril/premium/20-placeholder-1.png" playsinline muted>

                            <source src="https://dbsbfj4kzy6ko.cloudfront.net/assets/penaril/premium_top_3_1.mp4"
                                type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="text-[22px] font-medium md:text-[25px]">
                        Research-Inspired Formula Design
                    </div>
                    <div class="h-[4px] bg-[#E4BB5B] w-[95px] my-5"></div>
                    <p class="mb-5">
                        Penaril features a carefully engineered, multi-stage formula developed
                        using research-studied ingredients selected for their role in supporting male vitality, stamina, and confidence.
                    </p>
                    <p class="mb-5">
                        Its refined formulation approach sets a higher standard for modern performance support — making it a preferred choice for men ready to elevate how they show up.
                    </p>

                    <div class="mx-auto my-10" x-data="{
                            isInView: false,
                            playVideo() {
                                if (this.isInView) {
                                    this.$refs.video.play();
                                } else {
                                    this.$refs.video.pause();
                                }
                            }
                        }"
                        x-intersect:enter="isInView = true; playVideo()"
                        x-intersect:leave="isInView = false; playVideo()">
                        <video class="mx-auto aspect-video" x-ref="video"
                            poster="/images/penaril/premium/20-placeholder-2.png" playsinline muted>

                            <source src="https://dbsbfj4kzy6ko.cloudfront.net/assets/penaril/premium_top_3_2.mp4"
                                type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="text-[22px] md:text-[25px] font-medium">
                        Advanced Performance Support System
                    </div>
                    <div class="h-[4px] bg-[#E4BB5B] w-[95px] my-5"></div>
                    <p class="mb-5 ">
                        Penaril’s proprietary complexes are designed to support healthy circulation and responsiveness as part of a balanced performance profile.
                    </p>
                    <p class="mb-5">
                        This system promotes firmer-feeling performance, consistency, and a stronger sense of presence — helping deliver a more confident and controlled experience.
                    </p>

                    <div class="mx-auto my-10" x-data="{
                            isInView: false,
                            playVideo() {
                                if (this.isInView) {
                                    this.$refs.video.play();
                                } else {
                                    this.$refs.video.pause();
                                }
                            }
                        }"
                        x-intersect:enter="isInView = true; playVideo()"
                        x-intersect:leave="isInView = false; playVideo()">
                        <video class="mx-auto aspect-video" x-ref="video"
                            poster="/images/penaril/premium/20-placeholder-3.png" playsinline muted>

                            <source src="https://dbsbfj4kzy6ko.cloudfront.net/assets/penaril/premium_top_3_3.mp4"
                                type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>

                    <div class="text-[22px] md:text-[25px] font-medium">
                        Optimized Absorption & Responsiveness
                    </div>
                    <div class="h-[4px] bg-[#E4BB5B] w-[95px] my-5"></div>
                    <p class="mb-5 ">
                        Penaril is formulated for efficient uptake and synergy, allowing its ingredients to work together to support stamina, endurance, and performance reliability over time.
                    </p>
                    <p class="mb-5">
                        The result is a refined support experience built for men who value consistency, control, and elevated standards — without shortcuts or extremes.
                    </p>
                </div>

                <div id="q2_question2" @click="showNextQ('q2_question3','q2_question4')"
                    class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px] font-poppins font-medium  bg-black text-white my-8 md:my-16">
                    Continue
                </div>
            </div>
        </div>
        <div class="question q2_question4 hidden">
            <div>

                <div class="container pt-16 md:pt-28 pb-32">
                    <div
                        class="pb-16 text-center text-xl sm:text-[24px] font-bold tracking-tight text-red-700 md:pb-32 md:text-3xl md:font-semibold">
                        7 Powerful Benefits Penaril Delivers When It Matters Most
                    </div>
                    <div class="flex flex-wrap gap-10 md:gap-16 justify-center max-w-[1100px] mx-auto  text-[16px] !tracking-[-0.32px] mb-16">
                        <div class="max-w-[400px] shadow-[0px_4px_4px_0_rgba(0,0,0,0.25)] bg-[#EFEFEF]">
                            <div>
                                <picture>
                                    <source srcset="/images/penaril/premium/21-image-1.webp" type="image/webp">
                                    <img src="/images/penaril/premium/21-image-1.png" alt="" fetchpriority="low"
                                        class="min-h-[191.52px]">
                                </picture>
                            </div>
                            <div class="px-4 md:px-6 pt-12 pb-12 md:pb-20">
                                <div class="font-semibold tracking-tight text-xl">
                                    Firmer-Feeling, Fuller-Feeling Performance
                                </div>
                                <div class="bg-[#E4BB5B] h-4 rounded-e-3xl w-[118px] md:w-[141px] mt-5 mb-5 -ml-4 md:-ml-6">
                                </div>
                                <div class="">
                                    Penaril is designed to support firmer-feeling, fuller-feeling performance — helping you show up with confidence and presence when it matters most.
                                    <br><br>
                                    No extremes. No compromises. Just elevated performance support you can feel.
                                </div>
                            </div>
                        </div>
                        <div class="max-w-[400px] shadow-[0px_4px_4px_0_rgba(0,0,0,0.25)] bg-[#EFEFEF]">
                            <div>
                                <picture>
                                    <source srcset="/images/penaril/premium/21-image-2.webp" type="image/webp">
                                    <img src="/images/penaril/premium/21-image-2.png" alt="" fetchpriority="low"
                                        class="min-h-[191.52px]">
                                </picture>
                            </div>
                            <div class="px-4 md:px-6 pt-12 pb-12 md:pb-20">
                                <div class="font-semibold tracking-tight text-xl">
                                    Libido & Engagement Support
                                </div>
                                <div class="bg-[#E4BB5B] h-4 rounded-e-3xl w-[118px] md:w-[141px] mt-5 mb-5 -ml-4 md:-ml-6">
                                </div>
                                <div class="">
                                    Formulated with research-studied ingredients traditionally used to support
                                    libido and overall engagement, Penaril helps you feel more responsive and mentally dialed-in when it counts.
                                </div>
                            </div>
                        </div>
                        <div class="max-w-[400px] shadow-[0px_4px_4px_0_rgba(0,0,0,0.25)] bg-[#EFEFEF]">
                            <div>
                                <picture>
                                    <source srcset="/images/penaril/premium/21-image-3.webp" type="image/webp">
                                    <img src="/images/penaril/premium/21-image-3.png" alt="" fetchpriority="low"
                                        class="min-h-[191.52px]">
                                </picture>
                            </div>
                            <div class="px-4 md:px-6 pt-12 pb-12 md:pb-20">
                                <div class="font-semibold tracking-tight text-xl">
                                    Stamina & Reliability
                                </div>
                                <div class="bg-[#E4BB5B] h-4 rounded-e-3xl w-[118px] md:w-[141px] mt-5 mb-5 -ml-4 md:-ml-6">
                                </div>
                                <div class="">
                                    Penaril supports endurance and consistency, helping you feel prepared to perform with control and assurance during key moments — not rushed, not uncertain.
                                </div>
                            </div>
                        </div>
                        <div class="max-w-[400px] shadow-[0px_4px_4px_0_rgba(0,0,0,0.25)] bg-[#EFEFEF]">
                            <div>
                                <picture>
                                    <source srcset="/images/penaril/premium/21-image-4.webp" type="image/webp">
                                    <img src="/images/penaril/premium/21-image-4.png" alt="" fetchpriority="low"
                                        class="min-h-[191.52px]">
                                </picture>
                            </div>
                            <div class="px-4 md:px-6 pt-12 pb-12 md:pb-20">
                                <div class="font-semibold tracking-tight text-xl">
                                    Testosterone Balance Support
                                </div>
                                <div class="bg-[#E4BB5B] h-4 rounded-e-3xl w-[118px] md:w-[141px] mt-5 mb-5 -ml-4 md:-ml-6">
                                </div>
                                <div class="">
                                    Penaril is crafted to support healthy testosterone balance within normal ranges — an important foundation for energy, motivation, and confident performance in daily life and the bedroom.
                                </div>
                            </div>
                        </div>
                        <div class="max-w-[400px] shadow-[0px_4px_4px_0_rgba(0,0,0,0.25)] bg-[#EFEFEF]">
                            <div>
                                <picture>
                                    <source srcset="/images/penaril/premium/21-image-5.webp" type="image/webp">
                                    <img src="/images/penaril/premium/21-image-5.png" alt="" fetchpriority="low"
                                        class="min-h-[191.52px]">
                                </picture>
                            </div>
                            <div class="px-4 md:px-6 pt-12 pb-12 md:pb-20">
                                <div class="font-semibold tracking-tight text-xl">
                                    Male Vitality & Wellness
                                </div>
                                <div class="bg-[#E4BB5B] h-4 rounded-e-3xl w-[118px] md:w-[141px] mt-5 mb-5 -ml-4 md:-ml-6">
                                </div>
                                <div class="">
                                    With key nutrients associated with male vitality and long-term wellness, Penaril supports overall performance confidence as part of a complete lifestyle-focused formula.
                                </div>
                            </div>
                        </div>
                        <div class="max-w-[400px] shadow-[0px_4px_4px_0_rgba(0,0,0,0.25)] bg-[#EFEFEF]">
                            <div>
                                <picture>
                                    <source srcset="/images/penaril/premium/21-image-6.webp" type="image/webp">
                                    <img src="/images/penaril/premium/21-image-6.png" alt="" fetchpriority="low"
                                        class="min-h-[191.52px]">
                                </picture>
                            </div>
                            <div class="px-4 md:px-6 pt-12 pb-12 md:pb-20">
                                <div class="font-semibold tracking-tight text-xl">
                                    Confident, Composed Performance
                                </div>
                                <div class="bg-[#E4BB5B] h-4 rounded-e-3xl w-[118px] md:w-[141px] mt-5 mb-5 -ml-4 md:-ml-6">
                                </div>
                                <div class="">
                                    By supporting circulation, stamina, and composure, Penaril promotes a more controlled, confident, and fuller-feeling presence — especially when pressure is on.
                                </div>
                            </div>
                        </div>
                        <div class="max-w-[400px] shadow-[0px_4px_4px_0_rgba(0,0,0,0.25)] bg-[#EFEFEF]">
                            <div>
                                <picture>
                                    <source srcset="/images/penaril/premium/21-image-7.webp" type="image/webp">
                                    <img src="/images/penaril/premium/21-image-7.png" alt="" fetchpriority="low"
                                        class="min-h-[191.52px]">
                                </picture>
                            </div>
                            <div class="px-4 md:px-6 pt-12 pb-12 md:pb-20">
                                <div class="font-semibold tracking-tight text-xl">
                                    Presence, Confidence & Control
                                </div>
                                <div
                                    class="bg-[#E4BB5B] h-4 rounded-e-3xl w-[118px] md:w-[141px] mt-5 mb-5 -ml-4 md:-ml-6">
                                </div>
                                <div class="">
                                    Penaril isn’t about extremes — it’s about how you feel when it matters most.
                                    <br><br>
                                    More confident. More present. More in control.
                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="text-lg font-medium md:text-[30px] text-black text-center ">
                        Ready to Show Up With Full Confidence When It Matters Most?
                    </div>

                    <div id="q2_question3" @click="showNextQ('q2_question4','q2_question5')"
                        class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px] font-poppins font-medium  bg-black text-white my-8 md:my-16 bg-black text-[16px] md:text-[20px]">
                        Yes — Continue
                    </div>

                </div>
            </div>




        </div>
        <div class="question q2_question5 hidden">
            <div class="container py-16 max-w-[700px] text-[16px] md:text-[20px] md:font-semibold">
                <div class="text-center text-[40px] text-[#C90000] font-semibold tracking-tight mb-3">
                    DISCLAIMER
                </div>
                <div class="bg-[#F1F1F1] -mx-4 md:mx-0  text-left px-[15px] md:px-[40px] py-[30px] mb-6">
                    <div class="tracking-tight mb-3 text-[16px] md:text-[25px] font-semibold">
                        You must agree to the following before continuing:
                    </div>
                    <div class=" w-[107px] bg-[#E4BB5B] rounded-full h-[5px]"></div>
                </div>
                <div class="tracking-tight pt-8 md:pt-5 pb-11 font-medium">
                    <b>Penaril </b>
                    is a dietary supplement formulated with
                    <b>clinically studied ingredients </b>
                    that have been scientifically reviewed for their role in supporting
                    <b>male vitality, stamina, and overall performance </b>
                    as part of a healthy lifestyle.
                </div>
                <div class="tracking-tight font-medium">
                    These ingredients have been researched across years of scientific study and traditional use, with a focus on supporting
                    <b>circulation, vitality, and confidence</b>
                    — contributing to performance that may feel:
                </div>
                <div class="text-center">

                    <div class="inline-block text-left py-14 text-[20px]">
                        <div class="flex items-center bg-[#fff6e2] mb-2 py-1 pr-6">
                            <img src="/images/penaril/premium/checkmark-icon.png"
                                class="bg-black p-1"
                                fetchpriority="low">
                            <span class="font-bold tracking-tight ml-5">Fuller-feeling</span>
                        </div>
                        <div class="flex items-center bg-[#fff6e2] mb-2 py-1 pr-6">
                            <img src="/images/penaril/premium/checkmark-icon.png"
                                class="bg-black p-1"
                                fetchpriority="low">
                            <span class="font-bold tracking-tight ml-5">Firmer-feeling</span>
                        </div>
                        <div class="flex items-center bg-[#fff6e2] mb-2 py-1 pr-6">
                            <img src="/images/penaril/premium/checkmark-icon.png"
                                class="bg-black p-1"
                                fetchpriority="low">
                            <span class="font-bold tracking-tight ml-5">More consistent</span>
                        </div>
                    </div>
                </div>
                <div class="font-medium">
                    Penaril is
                    <b>not a drug </b>
                    and is
                    <b>not intended to diagnose, treat, cure, or prevent any disease, </b>
                    including erectile dysfunction (ED).
                </div>

                <div class="font-medium tracking-tight mx-auto pt-6 md:pt-16">
                    The formula is designed to
                    <b>support healthy male performance and wellness, </b>
                    not to replace medical care or treatment.
                </div>

                <div class="font-medium tracking-tight mx-auto pt-6 md:pt-16">
                    To review ingredient research summaries and educational references, please continue below.
                </div>

                <div class="font-medium tracking-tight mx-auto pt-6 md:pt-16">
                    By proceeding, you acknowledge that you have read and understand this disclaimer.
                </div>
                <div id="q2_question4" @click="showNextQ('q2_question5','q10_question1')"
                    class="flex justify-center items-center
     max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px] font-poppins font-medium  bg-black text-white my-8 md:my-16 {{ $class ?? '' }}">
                    I Agree — Continue
                </div>

                <div class="text-xs tracking-tight py-6 md:py-16 space-y-7">
                    <p>Additional Information</p>
                    <p>References to scientific studies apply to individual ingredients used in the Penaril formula and do not
                        imply that the finished product has been clinically tested. These references are provided for informational purposes only.</p>
                    <p>Penaril is manufactured in the United States in an FDA-compliant, cGMP-certified facility,
                        and all ingredients are sourced and handled according to quality and safety standards.</p>
                </div>
                <div class="" x-data="{modalIsOpen: false}">
                    <button
                        @click="modalIsOpen = true"
                        type="button"
                        class="flex justify-center items-center
     max-w-[398px] w-full mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px] font-poppins font-medium  my-8 md:my-16 bg-white text-black">
                        <span>Penaril Ingredient Case Studies</span>
                        <span class="ml-2 text-[25px] leading-[0]">👁</span>
                    </button>

                    <div x-show="modalIsOpen" x-transition.opacity.duration.200ms x-trap.inert.noscroll="modalIsOpen" @keydown.esc.window="modalIsOpen = false" @click.self="modalIsOpen = false" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 pb-8 backdrop-blur-md lg:p-8" role="dialog" aria-modal="true" aria-labelledby="defaultModalTitle">
                        <div x-show="modalIsOpen" x-transition:enter="transition ease-out duration-200 delay-100 motion-reduce:transition-opacity" x-transition:enter-start="opacity-0 scale-50" x-transition:enter-end="opacity-100 scale-100" class="flex h-full w-full max-w-screen-lg flex-col overflow-hidden rounded-2xl border border-neutral-300 bg-white">
                            <div class="flex items-center justify-between px-6 py-8">
                                <h3 id="defaultModalTitle" class="text-xl max-md:whitespace-pre-wrap lg:text-2xl">Penaril Ingredient Case Studies</h3>
                                <button @click="modalIsOpen = false" aria-label="close modal">
                                    X
                                </button>
                            </div>
                            <div id="pdf-container" class="h-full w-full flex-grow">
                                <object data="https://drive.google.com/file/d/1T0LkN1u_HaAUymPjUAAqBQF5OpD5Xz4Y/preview" width="100%" height="100%">
                                    <embed src="https://drive.google.com/file/d/1T0LkN1u_HaAUymPjUAAqBQF5OpD5Xz4Y/preview" width="100%" height="100%" />
                                    <p>This browser does not support PDFs. Please download the PDF to view it: <a href="https://drive.google.com/file/d/1T0LkN1u_HaAUymPjUAAqBQF5OpD5Xz4Y/preview">View the PDF</a>.</p>
                                    </embed>
                                </object>
                            </div>
                        </div>
                    </div>
                </div>





            </div>
        </div>
    </div>
    <div class="q10">
        <div class="question q10_question1 hidden">
            <div class="container pt-16 pb-36 md:px-8">
                <div class="md:text-center text-xl md:text-2xl font-semibold tracking-tight mb-8">
                    Due to ongoing fulfillment capacity and demand, Penaril orders are currently limited to one (1) per household.
                </div>
                <div class="md:text-center text-xl md:text-2xl font-semibold tracking-tight  mb-8">
                    New customers may be eligible for complimentary expedited shipping.
                </div>
                <div class="md:text-center tracking-tight mb-20">
                    Please enter the address where you’d like your order delivered.
                </div>
                <div class="bg-[#F3F3F3] max-w-[814px] mx-auto py-12 px-6 md:px-14">
                    <?php echo $this->render('/components/lead-gen', ['model' => $model, 'nextq' => 'q10_question2', 'prevq' => 'q10_question1']) ?>
                </div>

            </div>
        </div>
        <div class="question q10_question2 hidden">
            <div class="container py-14">
                <div class="max-w-[392px] md:max-w-[800px] mx-auto font-medium">








                    <div class="hidden lg:block" style="position: relative; padding-top: 50.625%;"
                        x-data="streamUi('desktop')" x-init="init()">

                        <iframe id="stream-player-desktop" class="absolute inset-0 z-0 h-full w-full"
                            src="https://customer-lg0qfp32z8p5qjaq.cloudflarestream.com/55c4771b6c8c5f1a2c4b508da74f4302/iframe?preload=true&autoplay=true&poster=https%3A%2F%2Fcustomer-lg0qfp32z8p5qjaq.cloudflarestream.com%2F55c4771b6c8c5f1a2c4b508da74f4302%2Fthumbnails%2Fthumbnail.jpg%3Ftime%3D%26height%3D600"
                            loading="lazy"
                            style="border: none; position: absolute; top: 0; left: 0; height: 100%; width: 100%;"
                            allow="accelerometer; gyroscope; autoplay; encrypted-media; picture-in-picture;"
                            allowfullscreen="true"></iframe>


                        <button type="button" @click="togglePlayPause"
                            class="absolute top-0 bottom-0 inset-0 z-10 flex items-center justify-center hover:opacity-100 transition-opacity"
                            :class="isPlaying ? 'opacity-0' : 'opacity-100'">
                            <div style="width: 50px;" class="flex items-center justify-center h-20 transition-all duration-300">
                                <template x-if="isPlaying">
                                    <svg class="h-auto w-6 text-white" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                        <path d="M48 64C21.5 64 0 85.5 0 112L0 400c0 26.5 21.5 48 48 48l32 0c26.5 0 48-21.5 48-48l0-288c0-26.5-21.5-48-48-48L48 64zm192 0c-26.5 0-48 21.5-48 48l0 288c0 26.5 21.5 48 48 48l32 0c26.5 0 48-21.5 48-48l0-288c0-26.5-21.5-48-48-48l-32 0z" />
                                    </svg>
                                </template>
                                <template x-if="!isPlaying">
                                    <svg class="h-auto w-6 text-white" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                                        <path d="M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80L0 432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z" />
                                    </svg>
                                </template>
                            </div>
                        </button>

                        <button type="button" @click.stop="toggleMute" class="absolute z-20 right-4 top-4">
                            <template x-if="isMuted">
                                <svg style="height: 33px;" class="text-white" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                    <path d="M320 64c0-12.6-7.4-24-18.9-29.2s-25-3.1-34.4 5.3L131.8 160 64 160c-35.3 0-64 28.7-64 64l0 64c0 35.3 28.7 64 64 64l67.8 0L266.7 471.9c9.4 8.4 22.9 10.4 34.4 5.3S320 460.6 320 448l0-384z" />
                                </svg>
                            </template>
                            <template x-if="!isMuted">
                                <svg style="height: 33px;" class="text-white" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512">
                                    <path d="M533.6 32.5C598.5 85.2 640 165.8 640 256s-41.5 170.7-106.4 223.5c-10.3 8.4-25.4 6.8-33.8-3.5s-6.8-25.4 3.5-33.8C557.5 398.2 592 331.2 592 256s-34.5-142.2-88.7-186.3c-10.3-8.4-11.8-23.5-3.5-33.8s23.5-11.8 33.8-3.5zM473.1 107c43.2 35.2 70.9 88.9 70.9 149s-27.7 113.8-70.9 149c-10.3 8.4-25.4 6.8-33.8-3.5s-6.8-25.4 3.5-33.8C475.3 341.3 496 301.1 496 256s-20.7-85.3-53.2-111.8c-10.3-8.4-11.8-23.5-3.5-33.8s23.5-11.8 33.8-3.5zm-60.5 74.5C434.1 199.1 448 225.9 448 256s-13.9 56.9-35.4 74.5c-10.3 8.4-25.4 6.8-33.8-3.5s-6.8-25.4 3.5-33.8C393.1 284.4 400 271 400 256s-6.9-28.4-17.7-37.3c-10.3-8.4-11.8-23.5-3.5-33.8s23.5-11.8 33.8-3.5zM301.1 34.8C312.6 40 320 51.4 320 64l0 384c0 12.6-7.4 24-18.9 29.2s-25 3.1-34.4-5.3L131.8 352 64 352c-35.3 0-64-28.7-64-64l0-64c0-35.3 28.7-64 64-64l67.8 0L266.7 40.1c9.4-8.4 22.9-10.4 34.4-5.3z" />
                                </svg>
                            </template>
                        </button>
                    </div>

                    <div class="lg:hidden" style="position: relative; padding-top: 149.84709480122325%;"
                        x-data="streamUi('mobile')" x-init="init()">
                        <iframe id="stream-player-mobile"
                            src="https://customer-lg0qfp32z8p5qjaq.cloudflarestream.com/450ecf752d9b00562ad2e9b87a0b0d86/iframe?preload=true&autoplay=true&poster=https%3A%2F%2Fcustomer-lg0qfp32z8p5qjaq.cloudflarestream.com%2F450ecf752d9b00562ad2e9b87a0b0d86%2Fthumbnails%2Fthumbnail.jpg%3Ftime%3D%26height%3D600"
                            loading="lazy"
                            style="border: none; position: absolute; top: 0; left: 0; height: 100%; width: 100%;"
                            allow="accelerometer; gyroscope; autoplay; encrypted-media; picture-in-picture;"
                            allowfullscreen="true"></iframe>


                        <button type="button" @click="togglePlayPause"
                            class="absolute top-0 bottom-0 inset-0 z-10 flex items-center justify-center hover:opacity-100 transition-opacity"
                            :class="isPlaying ? 'opacity-0' : 'opacity-100'">
                            <div style="width: 50px;" class="flex items-center justify-center h-20 transition-all duration-300">
                                <template x-if="isPlaying">
                                    <svg class="h-auto w-6 text-white" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                        <path d="M48 64C21.5 64 0 85.5 0 112L0 400c0 26.5 21.5 48 48 48l32 0c26.5 0 48-21.5 48-48l0-288c0-26.5-21.5-48-48-48L48 64zm192 0c-26.5 0-48 21.5-48 48l0 288c0 26.5 21.5 48 48 48l32 0c26.5 0 48-21.5 48-48l0-288c0-26.5-21.5-48-48-48l-32 0z" />
                                    </svg>
                                </template>
                                <template x-if="!isPlaying">
                                    <svg class="h-auto w-6 text-white" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                                        <path d="M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80L0 432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z" />
                                    </svg>
                                </template>
                            </div>
                        </button>

                        <button type="button" @click.stop="toggleMute" class="absolute z-20 right-4 top-4">
                            <template x-if="isMuted">
                                <svg style="height: 33px;" class="text-white" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                    <path d="M320 64c0-12.6-7.4-24-18.9-29.2s-25-3.1-34.4 5.3L131.8 160 64 160c-35.3 0-64 28.7-64 64l0 64c0 35.3 28.7 64 64 64l67.8 0L266.7 471.9c9.4 8.4 22.9 10.4 34.4 5.3S320 460.6 320 448l0-384z" />
                                </svg>
                            </template>
                            <template x-if="!isMuted">
                                <svg style="height: 33px;" class="text-white" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512">
                                    <path d="M533.6 32.5C598.5 85.2 640 165.8 640 256s-41.5 170.7-106.4 223.5c-10.3 8.4-25.4 6.8-33.8-3.5s-6.8-25.4 3.5-33.8C557.5 398.2 592 331.2 592 256s-34.5-142.2-88.7-186.3c-10.3-8.4-11.8-23.5-3.5-33.8s23.5-11.8 33.8-3.5zM473.1 107c43.2 35.2 70.9 88.9 70.9 149s-27.7 113.8-70.9 149c-10.3 8.4-25.4 6.8-33.8-3.5s-6.8-25.4 3.5-33.8C475.3 341.3 496 301.1 496 256s-20.7-85.3-53.2-111.8c-10.3-8.4-11.8-23.5-3.5-33.8s23.5-11.8 33.8-3.5zm-60.5 74.5C434.1 199.1 448 225.9 448 256s-13.9 56.9-35.4 74.5c-10.3 8.4-25.4 6.8-33.8-3.5s-6.8-25.4 3.5-33.8C393.1 284.4 400 271 400 256s-6.9-28.4-17.7-37.3c-10.3-8.4-11.8-23.5-3.5-33.8s23.5-11.8 33.8-3.5zM301.1 34.8C312.6 40 320 51.4 320 64l0 384c0 12.6-7.4 24-18.9 29.2s-25 3.1-34.4-5.3L131.8 352 64 352c-35.3 0-64-28.7-64-64l0-64c0-35.3 28.7-64 64-64l67.8 0L266.7 40.1c9.4-8.4 22.9-10.4 34.4-5.3z" />
                                </svg>
                            </template>
                        </button>
                    </div>




                    <div class="flex flex-col items-center w-full gap-10 mt-10"
                        x-data='progressBarHandler(<?= json_encode($q13Content['list']) ?>)'
                        x-init="console.log('Alpine Initialized')"
                        x-intersect:enter="console.log('Intersect Triggered'); startProgress()">
                        <div
                            class="w-full max-w-screen-sm">

                            <div class="relative w-full h-6 mb-8 overflow-hidden bg-gray-300 rounded-full"
                                x-show="progress != 100">
                                <div class="absolute h-6 transition-all duration-200 rounded-full bg-[#E4BB5B]"
                                    :style="{ width: progress + '%' }"></div>

                                <div class="absolute top-0 left-0 px-2 py-1 text-xs text-black transition-all duration-200 rounded-full bg-primaryDark"
                                    style="left: calc(50% - 1.5rem)">
                                    <span x-text="displayProgress + '%'"></span>
                                </div>
                            </div>


                            <div class="text-center progress-list">
                                <?php
                                foreach ($q13Content['list'] as $index => $q13ContentListItem) {
                                    if ($index === array_key_last($q13Content['list'])):
                                ?>
                                        <div class="flex flex-col w-full gap-4 " id="video-button"
                                            x-show="currentStage === stages.length - 1"
                                            x-cloak
                                            x-transition:enter="transition-opacity ease-out duration-300"
                                            x-transition:enter-start="opacity-0"
                                            x-transition:enter-end="opacity-100">

                                            <div class="">
                                                <div @click="showNextQ('q10_question2','q10_question3')" id="video-button-continue"
                                                    class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px] font-poppins font-medium  bg-black text-white my-8">
                                                    continue
                                                </div>

                                            </div>

                                        </div>
                                    <?php
                                    endif;
                                    ?>

                                    <div class="flex items-center justify-center gap-4 text-lg font-medium"
                                        x-show="currentStage === <?= $index ?>"
                                        x-cloak
                                        x-transition:enter="transition-opacity ease-out duration-300"
                                        x-transition:enter-start="opacity-0"
                                        x-transition:enter-end="opacity-100">
                                        <?php
                                        if ($q13ContentListItem['checked']):
                                        ?>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 shrink-0 stroke-current text-green-500" fill="none" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        <?php
                                        endif;
                                        ?>
                                        <span><?= $q13ContentListItem['text'] ?></span>
                                    </div>

                                <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="question q10_question3 hidden">
            <div class="container py-16 md:py-24 text-xl font-medium text-center">
                <img src="/images/penaril/premium/handshake-icon.png" class="mx-auto mb-10 min-h-[70px]"
                    fetchpriority="low">
                <div class="mb-8"> Confirmation Successful<br> We currently ship to your state.
                </div>
                <div class="text-left md:text-center text-[16px] md:text-xl">
                    <div class="mb-8">
                        Based on your location, you qualify for
                        <b class="text-red-700">priority order processing </b>
                        and
                        <b class="text-red-700">complimentary expedited shipping </b>
                        as part of our onboarding offer.
                    </div>

                    <div class="mb-8">
                        Penaril is fulfilled through U.S.-based manufacturing and distribution partners to help ensure timely handling and delivery.
                    </div>

                    <div class="mb-8">
                        You may now continue.
                    </div>


                </div>
                <div id="q10_question3" @click="showNextQ('q10_question3','q3_question1')"
                    class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                     font-poppins font-medium  bg-black text-white my-8 md:my-16">
                    Continue
                </div>
            </div>
        </div>
    </div>
    <div class="q3">
        <div class="question q3_question1 hidden">
            <div class="container max-w-[800px] my-10 text-base md:text-[20px]">
                <div class="hidden text-[25px] md:text-[35px] text-center tracking-tighter leading-none md:leading-normal">
                    <div class="font-semibold mb-2">
                        PEN-EX™ Performance Technology
                    </div>
                    Technology 1 of 2
                </div>

                <div class="h-[18px] bg-[#E4BB5B] relative rounded-full max-w-[360px] mx-auto mt-10 mb-5 md:my-10">
                    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-black text-white rounded-full  px-8 font-poppins -tracking-[0.42px] text-[14px] whitespace-nowrap leading-[30px]">Technology 1 of 2</div>
                </div>


                <div class="flex  items-center my-10">
                    <div class="mb-3 md:mb-0 pt-2">
                        <img src="/images/penaril/premium/pen-ex-icon.png" alt="" fetchpriority="low"
                            class="min-w-[68px]">
                    </div>

                    <div class="ml-8">
                        <div class="text-[30px] leading-[1.25] font-semibold mb-2">
                            PEN-EX™ Performance Technology
                        </div>

                        <div class="w-[107px] bg-[#E4BB5B] rounded-full h-[5px] mb-2"></div>
                    </div>
                </div>

                <p class="mb-6">
                    PEN-EX™ is Penaril’s proprietary performance support system, developed as part of its advanced, multi-stage formulation approach.
                </p>
                <p class="mb-10">
                    This technology integrates research-studied ingredients and standardized extracts selected to work together in supporting male vitality, stamina, and confident performance — without shortcuts or extremes.
                </p>

                <div class="bg-[#EFEFEF] font-medium px-5 md:px-12 py-10 text-base tracking-[-0.32px] md:text-[19px]">
                    <div class="text-xl md:text-2xl font-semibold mb-6">
                        PEN-EX™ is designed to support:
                    </div>
                    <div class="flex items-center mb-5">
                        <img src="/images/penaril/premium/checkmark-icon.png" alt="" fetchpriority="low"
                            class="size-4"><span class="pl-4">
                            Healthy circulation and performance responsiveness</span>
                    </div>
                    <div class="flex items-center mb-5">
                        <img src="/images/penaril/premium/checkmark-icon.png" alt="" fetchpriority="low"
                            class="size-4"><span class="pl-4">
                            Firmer-feeling, more consistent performance</span>
                    </div>
                    <div class="flex items-center mb-5">
                        <img src="/images/penaril/premium/checkmark-icon.png" alt="" fetchpriority="low"
                            class="size-4"><span class="pl-4">
                            Sustained stamina and reliability</span>
                    </div>
                    <div class="flex items-center mb-5">
                        <img src="/images/penaril/premium/checkmark-icon.png" alt="" fetchpriority="low"
                            class="size-4"><span class="pl-4">
                            Overall confidence and presence when it matters most</span>
                    </div>
                    <div class="flex items-center mb-5">
                        <img src="/images/penaril/premium/checkmark-icon.png" alt="" fetchpriority="low"
                            class="size-4"><span class="pl-4">
                            Balanced male performance support as part of an active lifestyle</span>
                    </div>
                </div>

                <p class="mb-10 mt-10">
                    PEN-EX™ forms the foundational layer of Penaril’s performance architecture, setting the stage for the enhanced support delivered by the N.O.V.A.™ system.
                </p>
            </div>
            <div id="q3_question1" @click="showNextQ('q3_question1','q3_question2', 'q3','q3')"
                class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                 font-poppins font-medium  bg-black text-white my-8 md:my-16">
                Learn More About N.O.V.A.™
            </div>
        </div>
        <div class="question q3_question2 hidden">
            <div class="container max-w-[800px] my-10  text-base md:text-[20px]">

                <div class="h-[18px] bg-[#E4BB5B] relative rounded-full max-w-[360px] mx-auto mt-10 mb-5 md:my-10">
                    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-black text-white rounded-full  px-8 font-poppins -tracking-[0.42px] text-[14px] whitespace-nowrap leading-[30px]">Technology 2 of 2</div>
                </div>

                <div class="flex  items-center my-10">
                    <div class="mb-3 md:mb-0 pt-2">
                        <img src="/images/penaril/premium/nova-icon.png" alt="" fetchpriority="low"
                            class="min-w-[61.88px]">
                    </div>

                    <div class="ml-8">
                        <div class="text-[30px] leading-[1.25] font-semibold mb-2">
                            N.O.V.A.™ Performance Technology
                        </div>
                        <div class="text-[14px] md:text-[12px] leading-[1.5] mb-4">(Natural Optimization
                            for Vascular Amplification Technology)
                        </div>

                        <div class="w-[107px] bg-[#E4BB5B] rounded-full h-[5px] mb-2"></div>
                    </div>
                </div>

                <p class="mb-6">
                    N.O.V.A.™ is Penaril’s advanced performance support system designed to work in synergy with PEN-EX™ as part of a complete, two-stage formulation approach.
                </p>
                <p class="mb-10">
                    This technology brings together research-studied nutrients and standardized botanical extracts selected for their role in supporting circulation, stamina, and performance responsiveness — helping men feel more confident and in control when it matters most.
                </p>

                <div class="bg-[#EFEFEF] font-medium px-5 md:px-12 py-10 text-base tracking-[-0.32px] md:text-[19px]">
                    <div class="text-xl md:text-2xl font-semibold mb-6">
                        N.O.V.A.™ is designed to support:
                    </div>

                    <div class="flex items-center mb-5">
                        <img src="/images/penaril/premium/checkmark-icon.png" alt="" fetchpriority="low"
                            alt="" class="size-4"><span class="pl-4">Healthy circulation and nutrient utilization</span>
                    </div>
                    <div class="flex items-center mb-5">
                        <img src="/images/penaril/premium/checkmark-icon.png" alt="" fetchpriority="low"
                            alt="" class="size-4"><span class="pl-4">Balanced hormonal support within normal ranges</span>
                    </div>
                    <div class="flex items-center mb-5">
                        <img src="/images/penaril/premium/checkmark-icon.png" alt="" fetchpriority="low"
                            alt="" class="size-4"><span class="pl-4">Sustained stamina and performance consistency</span>
                    </div>
                    <div class="flex items-center mb-5">
                        <img src="/images/penaril/premium/checkmark-icon.png" alt="" fetchpriority="low"
                            alt="" class="size-4"><span class="pl-4">Efficient uptake and synergy between ingredients</span>
                    </div>
                    <div class="flex items-center">
                        <img src="/images/penaril/premium/checkmark-icon.png" alt="" fetchpriority="low"
                            alt="" class="size-4"><span class="pl-4">Heightened confidence and presence during key moments</span>
                    </div>
                </div>
                <p class="mb-10 mt-10">
                    Together, PEN-EX™ and N.O.V.A.™ form Penaril’s integrated performance architecture — a refined system built for men who demand consistency, control, and elevated standards.
                </p>


            </div>
            <div id="q3_question2" @click="showNextQ('q3_question2','q3_question3')"
                class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px]
                 md:text-[16px] font-poppins font-medium  bg-black text-white my-8 md:my-16">
                Continue
            </div>
        </div>
        <div class="question q3_question3 hidden ">
            <div class="container max-w-[930px] pt-16 md:pt-28 md:pb-20 text-[16px] md:text-[20px]  tracking-[-0.3px]">
                <div class="text-center font-semibold md:font-bold text-[18px] md:text-[30px] tracking-[-0.4px] leading-[1.6]">
                    Advanced Technology + <br class="md:hidden">
                    Precision Formulation <br>
                    Designed to Support Elevated Male Performance
                </div>
                <div class="mx-auto w-[107px] bg-[#E4BB5B] rounded-full h-[5px] my-8"></div>
                <div class="md:text-center mb-8">
                    Penaril brings together its proprietary PEN-EX™ and N.O.V.A.™ performance systems into a refined, multi-stage formulation approach.
                </div>

                <div class="max-w-[576px] text-center mx-auto bg-[#FFF6E2] font-semibold py-2">
                    These advanced systems work together as part of a carefully engineered blend developed to support confidence, stamina, and consistent performance — without shortcuts or extremes.
                </div>
                <div class="text-center">
                    <div class="inline-flex my-10">
                        <img src="/images/penaril/premium/tech-icon.png" class="block min-w-[85px] self-start"
                            fetchpriority="low">
                        <div class="flex flex-col text-[16px] md:text-[18px] leading-[24px] text-left pl-6 ">
                            <div class="mb-6">
                                <div class="font-bold">
                                    PEN-EX™ Performance System
                                </div>
                                A foundational component of Penaril’s formulation, PEN-EX™ is designed to support performance responsiveness and reliability as part of an active lifestyle.
                            </div>
                            <div class="mt-auto">
                                <div class="font-bold ">
                                    N.O.V.A.™ Support System
                                </div>
                                N.O.V.A.™ complements PEN-EX™ by helping support circulation, ingredient synergy, and sustained stamina — contributing to a more confident, controlled performance experience.
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <p class="font-semibold mb-16">
                    It's not just a supplement - it's a relentless
                    powerhouse designed to push your limits and unlock a
                    new level of performance.
                </p>
                <div class="flex flex-col md:flex-row justify-center gap-4 md:gap-y-24 md:px-6">
                    <div class="col shadow-[0px_4px_4px_0_rgba(0,0,0,0.25)] wow fadeInUp "
                        data-wow-offset="200"
                        data-wow-delay="1s">
                        <div class="text-center font-semibold text-xl py-5 bg-black text-white  rounded-t-xl relative">
                            A Refined Performance Formula
                            <div
                                class="h-[11px] md:h-2.5 bg-[#E4BB5B] w-[140px] rounded-r-full absolute -left-0 -bottom-1">
                            </div>
                        </div>
                        <div class="px-5 py-10">

                            <div class="mb-5">
                                Penaril is formulated using
                                <b>carefully selected, research-studied ingredients </b>
                                and standardized extracts, combined through a thoughtful formulation process focused on balance, quality, and consistency.
                            </div>
                            <div class="">
                                Rather than relying on extremes, Penaril emphasizes
                                <b>potency through precision</b>
                                — delivering a high-quality support experience designed for daily use.
                            </div>
                        </div>
                    </div>
                    <div class="col shadow-[0px_4px_4px_0_rgba(0,0,0,0.25)] wow fadeInUp "
                        data-wow-offset="200"
                        data-wow-delay="1s">
                        <div class="text-center font-semibold text-xl py-5 bg-black text-white  rounded-t-xl relative">
                            Research-Informed Ingredient Selection
                            <div
                                class="h-[11px] md:h-2.5 bg-[#E4BB5B] w-[140px] rounded-r-full absolute -left-0 -bottom-1">
                            </div>
                        </div>
                        <div class="px-5 py-10">

                            <div class="mb-5">
                                Each ingredient included in Penaril has been individually studied for its role in supporting aspects of male vitality, stamina, and performance.
                            </div>
                            <div class="">
                                Ingredient research summaries and educational references are provided to support informed decision-making — without implying that the finished product itself has undergone clinical trials.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="q3_question3" @click="showNextQ('q3_question3','q3_question4')"
                class="
     max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
     font-poppins font-medium  bg-black text-white my-8 md:my-16">
                Continue
            </div>

        </div>
        <div class="question q3_question4 hidden">
            <div class="container pt-16 md:pt-28 mb-16  max-w-[720px] text-[16px] md:text-[20px] tracking-[-0.3px]">
                <div class="text-center font-semibold text-[23px] md:text-[30px]">
                    What does “confidence in our formula” mean?
                </div>
                <div class="mx-auto w-[107px] bg-[#E4BB5B] rounded-full h-[5px] my-10"></div>
                <div class="md:text-center mb-12">
                    It means Penaril is backed by a
                    <b>risk-free satisfaction guarantee.</b>
                    If you’re not satisfied with your experience, simply let us know — and you’ll receive a
                    <b>full refund of your purchase price,</b>
                    no questions asked.
                    This allows you to try Penaril with confidence, knowing there’s no financial risk in seeing if it fits your lifestyle.
                </div>
                <img src="/images/penaril/premium/money-back-badge.png"
                    alt="" fetchpriority="low"
                    class="mx-auto min-h-[218px]">
            </div>
            <div id="q3_question4" @click="showNextQ('q3_question4','q4_question1')"
                class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                 font-poppins font-medium  bg-black text-white my-8 md:my-16">
                Continue
            </div>
        </div>
    </div>
    <div class="q4">
        <div class="question q4_question1 hidden">
            <div class="container py-16 ">
                <div class="text-center text-sm md:text-xl tracking-tight font-semibold">
                    Based on your responses, we need a few more details to better understand your goals.
                </div>
                <div class="text-center text-base md:text-xl tracking-tight py-12">
                    Please answer the following
                    <b>4 quick questions</b>
                    so we can continue.
                </div>

                <div class="mx-auto w-[107px] bg-[#E4BB5B] rounded-full h-[5px]"></div><br>

                <div id="q4_question1" @click="showNextQ('q4_question1','q4_question2', 'q4','q4')"
                    class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
     font-poppins font-medium  bg-black text-white my-8 md:my-16">
                    Continue
                </div>


            </div>
        </div>
        <div class="question q4_question2 hidden">
            <div class="container py-16  md:max-w-[360px]">
                <div class="wow">
                    <div class="md:text-center font-semibold tracking-tight text-[18px] md:text-xl pb-10">
                        How would you describe your current performance experience?
                    </div>
                    <div id="q4_question2a" @click="showNextQ('q4_question2','q4_question3')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                        Feels within a typical range</div>
                    <div id="q4_question2b" @click="showNextQ('q4_question2','q4_question3')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                        Feels below what it used to be</div>
                    <div id="q4_question2c" @click="showNextQ('q4_question2','q4_question3')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                        Feels inconsistent at times</div>
                    <div id="q4_question2d" @click="showNextQ('q4_question2','q4_question3')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                        I’m aiming for noticeable improvement</div>
                    <div id="q4_question2e" @click="showNextQ('q4_question2','q4_question3')" class="hidden max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                        12 inches or bigger</div>

                </div>
            </div>
        </div>
        <div class="question q4_question3 hidden">
            <div class="container py-16   max-w-[660px]">
                <div class="wow">
                    <div class="md:text-center font-semibold tracking-tight text-[18px] md:text-xl pb-10">
                        How has your confidence or performance felt over the years?
                    </div>
                    <div id="q4_question3a" @click="showNextQ('q4_question3','q4_question4')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                        It’s felt largely consistent</div>
                    <div id="q4_question3b" @click="showNextQ('q4_question3','q4_question4')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                        It doesn’t feel as strong as it once did</div>
                    <div id="q4_question3c" @click="showNextQ('q4_question3','q4_question4')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                        It feels solid, but I want to improve firmness and control</div>

                </div>
            </div>
        </div>
        <div class="question q4_question4 hidden">
            <div class="container py-16   max-w-[750px]">
                <div class="wow">
                    <div class="md:text-center font-semibold tracking-tight text-[18px] md:text-xl pb-10">
                        What level of improvement are you aiming for with the right performance support?
                    </div>
                    <div class="mx-auto md:max-w-[360px]">
                        <div id="q4_question4a" @click="showNextQ('q4_question4','q4_question5')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Subtle but noticeable</div>
                        <div id="q4_question4b" @click="showNextQ('q4_question4','q4_question5')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Moderate improvement</div>
                        <div id="q4_question4c" @click="showNextQ('q4_question4','q4_question5')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Significant improvement</div>
                        <div id="q4_question4d" @click="showNextQ('q4_question4','q4_question5')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            I want to feel a real difference</div>
                        <div id="q4_question4e" @click="showNextQ('q4_question4','q4_question5')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            I’m open to maximizing what’s possible, responsibly</div>
                    </div>

                </div>
            </div>
        </div>
        <div class="question q4_question5 hidden">
            <div class="container py-16  max-w-[420px]">
                <div class="wow">
                    <div class="md:text-center font-semibold tracking-tight text-[18px] md:text-xl pb-10">
                        Are you ready to take steps toward improved confidence and performance?
                    </div>
                    <div id="q4_question5a" @click="showNextTQ('q4_question5','q5_question1', 'q4_transition6')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                        Yes</div>
                    <div id="q4_question5b" @click="showNextTQ('q4_question5','q5_question1', 'q4_transition6')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                        No</div>

                </div>

            </div>
        </div>
        <div class="question q4_transition6 hidden">
            <div class="container py-16  max-w-[670px]">
                <div class="wow md:text-center ">
                    <div class="font-semibold tracking-tight text-xl pb-10">
                        Our premium male performance supplement is built with high-quality ingredients selected to support confidence, stamina, and sexual wellness.
                    </div>
                    <div class="text-center">
                        <br>
                        <div class="flex justify-center gap-3">
                            <div class="loading-box loading-box1 h-2.5 w-10 rounded bg-[#E4BB5B]"></div>
                            <div class="loading-box loading-box2 h-2.5 w-10 rounded bg-[#C89C36]"></div>
                            <div class="loading-box loading-box3 h-2.5 w-10 rounded bg-[#A17919]"></div>
                        </div>
                        <br>
                        <br>
                        <img src="/images/penaril/premium/atom-laboratory-science-icon.png"
                            alt=""
                            fetchpriority="low" class="inline-block">
                    </div>

                </div>

            </div>
        </div>
    </div>

    <div class="q5">
        <div class="question q5_question1 hidden">
            <div class="container px-[0.5rem] md:px-[1rem] pt-16 md:pt-24 pb-24 max-w-[420px] md:text-lg tracking-tight">
                <div class="text-center font-semibold tracking-tight text-2xl mb-8">
                    What is inside Penaril
                </div>
                <div class="mb-6  md:font-medium">
                    Inside Penaril, every ingredient is chosen for daily use and long-term performance support.
                </div>

                <br>

                <picture>
                    <source srcset="/images/penaril/premium/34-image.webp" type="image/webp">
                    <img src="/images/penaril/premium/34-image.png" alt="" fetchpriority="low"
                        class="min-h-[202px]">
                </picture>

                <div class="text-center text-xl font-semibold tracking-tight md:text-2xl my-8">
                    All Ingredients are natural and designed to be taken daily.
                </div>
                <div class="mb-6 md:font-medium">
                    Each component is carefully sourced and formulated to help support noticeable improvements in vitality, endurance, and sexual confidence over time.
                </div>
                <hr>

                <div class="my-8 md:font-medium text-center">
                    To continue, please review and confirm each ingredient.
                </div>

                <div id="q5_question1" @click="showNextQ('q5_question1','q5_question2', 'q5', 'q5')"
                    class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                     font-poppins font-medium  bg-black text-white my-8 md:my-16">
                    I understand
                </div>

            </div>
        </div>
        <div class="question q5_question2 hidden">
            <div class="container max-w-[1400px] grid md:grid-cols-3 md:gap-[40px] tracking-[-0.3px] md:text-[16px] justify-center pt-20 ">
                <div class="max-w-[400px]">
                    <picture>
                        <source srcset="/images/penaril/premium/35-long-jack.webp" type="image/webp">
                        <img src="/images/penaril/premium/35-long-jack.png" alt="" fetchpriority="low"
                            class="mt-5 min-h-[198px]">
                    </picture>
                    <div class="pt-8 md:pt-10 ">
                        <div class="font-bold text-xl md:text-3xl mb-6">
                            Long Jack (Tongkat Ali)
                        </div>
                        <div class="mb-5 md:leading-[1.6em]">
                            Traditionally used to support energy, stamina, and overall male vitality. Long Jack is known for its role in supporting confidence, endurance, and physical performance.
                        </div>


                    </div>
                </div>
                <div class="max-w-[400px]">
                    <picture>
                        <source srcset="/images/penaril/premium/KSM-66.webp" type="image/webp">
                        <img src="/images/penaril/premium/KSM-66.png" alt="" fetchpriority="low"
                            class="mt-5 min-h-[198px]">
                    </picture>

                    <div class="pt-8 md:pt-10 ">
                        <div class="font-bold text-xl md:text-3xl mb-6">
                            KSM-66® Ashwagandha
                        </div>

                        <div class="mb-5 md:leading-[1.6em]">
                            A premium full-spectrum Ashwagandha extract used to support stress balance, energy levels, and male vitality — helping support confidence and performance.
                        </div>

                    </div>
                </div>
                <div class="max-w-[400px]">
                    <picture>
                        <source srcset="/images/penaril/premium/FENUGREEK.webp" type="image/webp">
                        <img src="/images/penaril/premium/FENUGREEK.png" alt="" fetchpriority="low"
                            class="mt-5 min-h-[198px]">
                    </picture>

                    <div class="pt-8 md:pt-10 ">
                        <div class="font-bold text-xl md:text-3xl mb-6">
                            Fenugreek
                        </div>

                        <div class="mb-5 md:leading-[1.6em]">
                            Commonly used to support male vitality, metabolism, and overall wellness. Fenugreek plays a complementary role in daily male performance support.
                        </div>
                    </div>
                </div>

                <div class="max-w-[400px]">
                    <picture>
                        <source srcset="/images/penaril/premium/ZMA.webp" type="image/webp">
                        <img src="/images/penaril/premium/ZMA.png" alt="" fetchpriority="low"
                            class="mt-5 min-h-[198px]">
                    </picture>

                    <div class="pt-8 md:pt-10 ">
                        <div class="font-bold text-xl md:text-3xl mb-6">
                            ZMA (Zinc, Magnesium & Vitamin B6)
                        </div>
                        <div class="mb-5 md:leading-[1.6em]">
                            A well-known micronutrient blend that supports recovery, energy production, and overall male wellness.
                        </div>

                    </div>
                </div>
                <div class="max-w-[400px]">
                    <picture>
                        <source srcset="/images/penaril/premium/L-ARGININE.webp" type="image/webp">
                        <img src="/images/penaril/premium/L-ARGININE.png" alt="" fetchpriority="low"
                            class="mt-5 min-h-[198px]">
                    </picture>
                    <div class="pt-8 md:pt-10 ">
                        <div class="font-bold text-xl md:text-3xl mb-6">
                            L-Arginine
                        </div>

                        <div class="mb-5 md:leading-[1.6em]">
                            An amino acid commonly associated with circulation support and physical performance.
                        </div>

                    </div>
                </div>
                <div class="max-w-[400px]">
                    <picture>
                        <source srcset="/images/penaril/premium/HORNY-GOAT-WEED.webp" type="image/webp">
                        <img src="/images/penaril/premium/HORNY-GOAT-WEED.png" fetchpriority="low"
                            alt="" class="mt-5 min-h-[198px]">
                    </picture>

                    <div class="pt-8 md:pt-10 ">
                        <div class="font-bold text-xl md:text-3xl mb-6">
                            Horny Goat Weed
                        </div>

                        <div class="mb-5 md:leading-[1.6em]">
                            Traditionally used to support libido, energy, and sexual wellness as part of a balanced performance formula.
                        </div>

                    </div>
                </div>

                <div class="max-w-[400px]">
                    <picture>
                        <source srcset="/images/penaril/premium/TRIBULUS%20TERRESTRIS.webp" type="image/webp">
                        <img src="/images/penaril/premium/TRIBULUS%20TERRESTRIS.png" alt="" fetchpriority="low"
                            class="mt-5 min-h-[198px]">
                    </picture>

                    <div class="pt-8 md:pt-10 ">
                        <div class="font-bold text-xl md:text-3xl mb-6">
                            Tribulus Terrestris
                        </div>

                        <div class="mb-5 md:leading-[1.6em]">
                            Used in traditional wellness systems to support stamina, endurance, and male confidence.
                        </div>

                    </div>
                </div>
                <div class="max-w-[400px]">
                    <picture>
                        <source srcset="/images/penaril/premium/MACA%20ROOT.webp" type="image/webp">
                        <img src="/images/penaril/premium/MACA%20ROOT.png" alt="" fetchpriority="low"
                            class="mt-5 min-h-[198px]">
                    </picture>

                    <div class="pt-8 md:pt-10 ">
                        <div class="font-bold text-xl md:text-3xl mb-6">
                            Maca Root
                        </div>

                        <div class="mb-5 md:leading-[1.6em]">
                            A root traditionally used to support energy, endurance, and overall vitality.
                        </div>

                    </div>
                </div>
                <div class="max-w-[400px]">
                    <picture>
                        <source srcset="/images/penaril/premium/Tribulus%20Alatus.webp" type="image/webp">
                        <img src="/images/penaril/premium/Tribulus%20Alatus.png" alt="" fetchpriority="low"
                            alt="" class="mt-5 min-h-[198px]">
                    </picture>

                    <div class="pt-8 md:pt-10 ">
                        <div class="font-bold text-xl md:text-3xl mb-6">
                            Tribulus Alatus
                        </div>

                        <div class="mb-5 md:leading-[1.6em]">
                            An herbal ingredient traditionally used in male vitality formulas to support stamina and confidence.
                        </div>

                    </div>
                </div>

                <div class="max-w-[400px]">
                    <picture>
                        <source srcset="/images/penaril/premium/Mucuna%20Pruriens.webp" type="image/webp">
                        <img src="/images/penaril/premium/Mucuna%20Pruriens.png" alt="" fetchpriority="low"
                            alt="" class="mt-5 min-h-[198px]">
                    </picture>

                    <div class="pt-8 md:pt-10 ">
                        <div class="font-bold text-xl md:text-2xl mb-6">
                            Mucuna Pruriens
                        </div>

                        <div class="mb-5 md:leading-[1.6em]">
                            A botanical traditionally used to support mood balance, motivation, and vitality.
                        </div>


                    </div>
                </div>
                <div class="max-w-[400px]">
                    <img src="/images/penaril/premium/White%20Button%20Mushroom.png" alt="" fetchpriority="low"
                        class="mt-5 min-h-[198px]">
                    <div class="pt-8 md:pt-10 ">
                        <div class="font-bold text-xl md:text-2xl mb-6">
                            White Button Mushroom
                        </div>

                        <div class="mb-5 md:leading-[1.6em]">
                            Used as part of wellness formulations to support metabolic and antioxidant activity.
                        </div>
                    </div>
                </div>
                <div class="max-w-[400px]">
                    <picture>
                        <source srcset="/images/penaril/premium/Guarana.webp" type="image/webp">
                        <img src="/images/penaril/premium/Guarana.png" alt="" fetchpriority="low"
                            class="mt-5 min-h-[198px]">
                    </picture>
                    <div class="pt-8 md:pt-10 ">
                        <div class="font-bold text-xl md:text-3xl mb-6">
                            Guarana
                        </div>

                        <div class="mb-5 md:leading-[1.6em]">
                            A natural source of plant-based caffeine traditionally used to support energy, alertness, and physical performance.
                        </div>

                    </div>
                </div>

                <div class="max-w-[400px]">
                    <picture>
                        <source srcset="/images/penaril/premium/Shilajit.webp" type="image/webp">
                        <img src="/images/penaril/premium/Shilajit.png" alt="" fetchpriority="low"
                            class="mt-5 min-h-[198px]">
                    </picture>

                    <div class="pt-8 md:pt-10 ">
                        <div class="font-bold text-xl md:text-3xl mb-6">
                            Shilajit
                        </div>

                        <div class="mb-5 md:leading-[1.6em]">
                            A mineral-rich botanical traditionally used to support energy, endurance, and overall vitality.
                        </div>

                    </div>
                </div>
                <div class="max-w-[400px]">
                    <picture>
                        <source srcset="/images/penaril/premium/Panax%20Ginseng.webp" type="image/webp">
                        <img src="/images/penaril/premium/Panax%20Ginseng.png" alt="" fetchpriority="low"
                            alt="" class="mt-5 min-h-[198px]">
                    </picture>

                    <div class="pt-8 md:pt-10 ">
                        <div class="font-bold text-xl md:text-3xl mb-6">
                            Panax Ginseng
                        </div>

                        <div class="mb-5 md:leading-[1.6em]">
                            Traditionally used to support stamina, endurance, and physical performance.
                        </div>
                    </div>
                </div>
                <div class="max-w-[400px]">
                    <picture>
                        <source srcset="/images/penaril/premium/Bioperine.webp" type="image/webp">
                        <img src="/images/penaril/premium/Bioperine.png" alt="" fetchpriority="low"
                            class="mt-5 min-h-[198px]">
                    </picture>

                    <div class="pt-8 md:pt-10 ">
                        <div class="font-bold text-xl md:text-3xl mb-6">
                            BioPerine®
                        </div>

                        <div class="mb-5 md:leading-[1.6em]">
                            A black pepper extract used to help improve nutrient absorption and bioavailability.
                        </div>


                    </div>
                </div>
            </div>


            <div class="mt-auto md:mt-3">
                <div id="q5_question2" @click="showNextQ('q5_question2','q5_question17')"
                    class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                     font-poppins font-medium  bg-black text-white my-8 md:my-16">
                    Accept all Ingredients
                </div>
            </div>
        </div>
        <div class="question q5_question17 hidden">

            <div class="container pt-16 md:pt-24 pb-24 max-w-[540px]  md:text-xl">
                <div class="md:text-[20px] md:text-2xl font-semibold text-center">
                    Many formulas rely on minimal dosing, low-grade powders, and generic blends.
                </div>

                <img src="/images/penaril/premium/50-facts-X.png" class="mx-auto my-10 min-h-[224px]"
                    fetchpriority="low">
                <div class="font-bold text-xl  md:text-2xl mb-10 md:text-center">
                    Here’s a look at the label from a supplement that claims to be the “#1” in the world.
                </div>
                <div class="h-[1px] md:max-w-[350px] bg-gray-400 mb-10 mx-auto"></div>

                <p class="md:font-semibold md:text-xl md:max-w-[350px] mx-auto tracking-tight">
                    Now, let’s take a closer look at the ingredient label behind Penaril’s best-selling formula of 2025.
                </p>
                <div class="md:max-w-[350px] mx-auto ">
                    <picture>
                        <source srcset="/images/penaril/premium/50-facts-CHECK3.webp" type="image/webp">
                        <img src="/images/penaril/premium/50-facts-CHECK3.png" class="mx-auto my-10 min-h-[387px]"
                            fetchpriority="low">
                    </picture>
                </div>
                <p class="font-semibold text-xl md:max-w-[350px] mx-auto md:text-center tracking-tight">
                    Penaril is built with a comprehensive ingredient system focused on quality sourcing, performance support, and long-term confidence.
                    <br><br>
                    This full-spectrum approach is what separates Penaril from ordinary male performance formulas.
                </p>

                <div id="q5_question3" @click="showNextQ('q5_question17','q6_question1')"
                    class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                     font-poppins font-medium  bg-black text-white my-8 md:my-16">
                    Continue
                </div>

            </div>
        </div>
    </div>

    <div class="q6">
        <div class="question q6_question1 hidden">

            <div class="container pt-8 max-w-[430px] text-center font-semibold ">
                <div class="text-[22px] tracking-tighter">
                    If you’re serious about unlocking what sets Penaril apart, don’t miss a second of the following video.
                </div><br>
            </div>
            <div class="hidden lg:block container max-w-[830px] text-center" x-data="streamUii('desktop')" x-init="init()">
                <div class="" style="position: relative; padding-top: 50.625%;">

                    <iframe id="stream-player-desktop2" class="absolute inset-0 z-0 h-full w-full"
                        src="https://customer-lg0qfp32z8p5qjaq.cloudflarestream.com/f1ea6be34baf60adcdd12138da231113/iframe?muted=true&preload=true&autoplay=true&poster=https%3A%2F%2Fcustomer-lg0qfp32z8p5qjaq.cloudflarestream.com%2Ff1ea6be34baf60adcdd12138da231113%2Fthumbnails%2Fthumbnail.jpg%3Ftime%3D%26height%3D600"
                        loading="lazy"
                        style="border: none; position: absolute; top: 0; left: 0; height: 100%; width: 100%;"
                        allow="accelerometer; gyroscope; autoplay; encrypted-media; picture-in-picture;"
                        allowfullscreen="true"></iframe>


                    <button type="button" @click="togglePlayPause"
                        class="absolute top-0 bottom-0 inset-0 z-10 flex items-center justify-center hover:opacity-100 transition-opacity"
                        :class="isPlaying ? 'opacity-0' : 'opacity-100'">
                        <div style="width: 50px;" class="flex items-center justify-center h-20 transition-all duration-300">
                            <template x-if="isPlaying">
                                <svg class="h-auto w-6 text-white" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                    <path d="M48 64C21.5 64 0 85.5 0 112L0 400c0 26.5 21.5 48 48 48l32 0c26.5 0 48-21.5 48-48l0-288c0-26.5-21.5-48-48-48L48 64zm192 0c-26.5 0-48 21.5-48 48l0 288c0 26.5 21.5 48 48 48l32 0c26.5 0 48-21.5 48-48l0-288c0-26.5-21.5-48-48-48l-32 0z" />
                                </svg>
                            </template>
                            <template x-if="!isPlaying">
                                <svg class="h-auto w-6 text-white" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                                    <path d="M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80L0 432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z" />
                                </svg>
                            </template>
                        </div>
                    </button>

                    <button type="button" @click.stop="toggleMute" class="absolute z-20 right-4 top-4">
                        <template x-if="isMuted">
                            <svg style="height: 33px;" class="text-white" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                <path d="M320 64c0-12.6-7.4-24-18.9-29.2s-25-3.1-34.4 5.3L131.8 160 64 160c-35.3 0-64 28.7-64 64l0 64c0 35.3 28.7 64 64 64l67.8 0L266.7 471.9c9.4 8.4 22.9 10.4 34.4 5.3S320 460.6 320 448l0-384z" />
                            </svg>
                        </template>
                        <template x-if="!isMuted">
                            <svg style="height: 33px;" class="text-white" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512">
                                <path d="M533.6 32.5C598.5 85.2 640 165.8 640 256s-41.5 170.7-106.4 223.5c-10.3 8.4-25.4 6.8-33.8-3.5s-6.8-25.4 3.5-33.8C557.5 398.2 592 331.2 592 256s-34.5-142.2-88.7-186.3c-10.3-8.4-11.8-23.5-3.5-33.8s23.5-11.8 33.8-3.5zM473.1 107c43.2 35.2 70.9 88.9 70.9 149s-27.7 113.8-70.9 149c-10.3 8.4-25.4 6.8-33.8-3.5s-6.8-25.4 3.5-33.8C475.3 341.3 496 301.1 496 256s-20.7-85.3-53.2-111.8c-10.3-8.4-11.8-23.5-3.5-33.8s23.5-11.8 33.8-3.5zm-60.5 74.5C434.1 199.1 448 225.9 448 256s-13.9 56.9-35.4 74.5c-10.3 8.4-25.4 6.8-33.8-3.5s-6.8-25.4 3.5-33.8C393.1 284.4 400 271 400 256s-6.9-28.4-17.7-37.3c-10.3-8.4-11.8-23.5-3.5-33.8s23.5-11.8 33.8-3.5zM301.1 34.8C312.6 40 320 51.4 320 64l0 384c0 12.6-7.4 24-18.9 29.2s-25 3.1-34.4-5.3L131.8 352 64 352c-35.3 0-64-28.7-64-64l0-64c0-35.3 28.7-64 64-64l67.8 0L266.7 40.1c9.4-8.4 22.9-10.4 34.4-5.3z" />
                            </svg>
                        </template>
                    </button>
                </div>

                <div class="container pb-24 max-w-[430px] text-center font-semibold mt-10">
                    <div class="text-[18px] tracking-tighter">
                        You’re closer than you think. The next time confidence matters, you’ll feel the difference — and so will she.
                    </div>


                    <div id="q6_question1" @click.stop="toggleForceMute" @click="showNextQ('q6_question1','q6_question2', 'q6','q6')"
                        class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                     font-poppins font-medium  bg-black text-white my-8 md:my-16">
                        Continue
                    </div>
                </div>

            </div>


            <div class="lg:hidden container max-w-[830px] text-center" x-data="streamUii('mobile')" x-init="init()">
                <div class="" style="position: relative; padding-top: 149.84709480122325%;">
                    <iframe id="stream-player-mobile2"
                        src="https://customer-lg0qfp32z8p5qjaq.cloudflarestream.com/cbb21083c101a3e760263320b7f6e3ea/iframe?muted=true&preload=true&autoplay=true&poster=https%3A%2F%2Fcustomer-lg0qfp32z8p5qjaq.cloudflarestream.com%2Fcbb21083c101a3e760263320b7f6e3ea%2Fthumbnails%2Fthumbnail.jpg%3Ftime%3D%26height%3D600"
                        loading="lazy"
                        style="border: none; position: absolute; top: 0; left: 0; height: 100%; width: 100%;"
                        allow="accelerometer; gyroscope; autoplay; encrypted-media; picture-in-picture;"
                        allowfullscreen="true"></iframe>


                    <button type="button" @click="togglePlayPause"
                        class="absolute top-0 bottom-0 inset-0 z-10 flex items-center justify-center hover:opacity-100 transition-opacity"
                        :class="isPlaying ? 'opacity-0' : 'opacity-100'">
                        <div style="width: 50px;" class="flex items-center justify-center h-20 transition-all duration-300">
                            <template x-if="isPlaying">
                                <svg class="h-auto w-6 text-white" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                    <path d="M48 64C21.5 64 0 85.5 0 112L0 400c0 26.5 21.5 48 48 48l32 0c26.5 0 48-21.5 48-48l0-288c0-26.5-21.5-48-48-48L48 64zm192 0c-26.5 0-48 21.5-48 48l0 288c0 26.5 21.5 48 48 48l32 0c26.5 0 48-21.5 48-48l0-288c0-26.5-21.5-48-48-48l-32 0z" />
                                </svg>
                            </template>
                            <template x-if="!isPlaying">
                                <svg class="h-auto w-6 text-white" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                                    <path d="M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80L0 432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z" />
                                </svg>
                            </template>
                        </div>
                    </button>

                    <button type="button" @click.stop="toggleMute" class="absolute z-20 right-4 top-4">
                        <template x-if="isMuted">
                            <svg style="height: 33px;" class="text-white" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                <path d="M320 64c0-12.6-7.4-24-18.9-29.2s-25-3.1-34.4 5.3L131.8 160 64 160c-35.3 0-64 28.7-64 64l0 64c0 35.3 28.7 64 64 64l67.8 0L266.7 471.9c9.4 8.4 22.9 10.4 34.4 5.3S320 460.6 320 448l0-384z" />
                            </svg>
                        </template>
                        <template x-if="!isMuted">
                            <svg style="height: 33px;" class="text-white" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512">
                                <path d="M533.6 32.5C598.5 85.2 640 165.8 640 256s-41.5 170.7-106.4 223.5c-10.3 8.4-25.4 6.8-33.8-3.5s-6.8-25.4 3.5-33.8C557.5 398.2 592 331.2 592 256s-34.5-142.2-88.7-186.3c-10.3-8.4-11.8-23.5-3.5-33.8s23.5-11.8 33.8-3.5zM473.1 107c43.2 35.2 70.9 88.9 70.9 149s-27.7 113.8-70.9 149c-10.3 8.4-25.4 6.8-33.8-3.5s-6.8-25.4 3.5-33.8C475.3 341.3 496 301.1 496 256s-20.7-85.3-53.2-111.8c-10.3-8.4-11.8-23.5-3.5-33.8s23.5-11.8 33.8-3.5zm-60.5 74.5C434.1 199.1 448 225.9 448 256s-13.9 56.9-35.4 74.5c-10.3 8.4-25.4 6.8-33.8-3.5s-6.8-25.4 3.5-33.8C393.1 284.4 400 271 400 256s-6.9-28.4-17.7-37.3c-10.3-8.4-11.8-23.5-3.5-33.8s23.5-11.8 33.8-3.5zM301.1 34.8C312.6 40 320 51.4 320 64l0 384c0 12.6-7.4 24-18.9 29.2s-25 3.1-34.4-5.3L131.8 352 64 352c-35.3 0-64-28.7-64-64l0-64c0-35.3 28.7-64 64-64l67.8 0L266.7 40.1c9.4-8.4 22.9-10.4 34.4-5.3z" />
                            </svg>
                        </template>
                    </button>
                </div>

                <div class="container pb-24 max-w-[430px] text-center font-semibold mt-10">
                    <div class="text-[18px] tracking-tighter">
                        You’re closer than you think. The next time confidence matters, you’ll feel the difference — and so will she.
                    </div>


                    <div id="q6_question1" @click.stop="toggleForceMute" @click="showNextQ('q6_question1','q6_question2', 'q6','q6')"
                        class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                     font-poppins font-medium  bg-black text-white my-8 md:my-16">
                        Continue
                    </div>
                </div>
            </div>

        </div>
        <div class="question q6_question2 hidden">

            <div class="container pt-16 md:pt-24 pb-24 font-medium ">
                <div
                    class="text-[22px] md:text-3xl tracking-tighter max-w-[870px] text-center font-semibold mx-auto mb-10">
                    Custom-Tailor Your Performance with Penaril’s Personalized Support System
                </div>

                <div class="max-w-[740px]  md:text-xl mx-auto">
                    <p class="mb-6 md:tracking-tight">
                        Penaril features a personalized approach to male performance support —
                        allowing you to align your formula with your individual goals, lifestyle, and preferences for a more personal performance experience.
                    </p>
                    <p class="mb-6 md:tracking-tight">
                        This flexible approach makes Penaril a strong choice for men who don’t believe in one-size-fits-all solutions.
                    </p>
                    <div class="-mx-4 md:mx-0">
                        <img src="/images/penaril/premium/52-graph-image.png"
                            alt="" fetchpriority="low"
                            class="my-10 min-h-[272.58px]">
                    </div>
                    <p class="mb-10 md:tracking-tight font-semibold">
                        We need you to complete six essential questions.
                    </p>

                    <p class="mb-10 md:tracking-tight">
                        Each response will bring you one step closer to discovering the performance-support approach best aligned with your goals.
                    </p>

                    <div class="md:tracking-tight text-center">
                        Click below to get started.
                    </div>
                </div>

                <div id="q6_question2" @click="showNextQ('q6_question2','q6_question3')"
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

                    <div class="md:text-center  md:text-xl font-semibold  pb-12 max-w-[410px] mx-auto">
                        When it comes to confidence and performance, what level of improvement are you aiming for?
                    </div>

                    <div class="max-w-[350px] mx-auto">
                        <div id="q6_question3a" @click="showNextQ('q6_question3','q6_question4')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Minimal improvement</div>
                        <div id="q6_question3b" @click="showNextQ('q6_question3','q6_question4')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Moderate improvement</div>
                        <div id="q6_question3c" @click="showNextQ('q6_question3','q6_question4')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            High improvement</div>
                        <div id="q6_question3d" @click="showNextQ('q6_question3','q6_question4')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Maximum improvement</div>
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
                    <div class="md:text-center  md:text-xl font-semibold  pb-12 max-w-[410px] mx-auto ">
                        What matters more right now?
                    </div>
                    <div class="max-w-[350px] mx-auto">
                        <div id="q6_question4a" @click="showNextQ('q6_question4','q6_question5')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Confidence & presence</div>
                        <div id="q6_question4b" @click="showNextQ('q6_question4','q6_question5')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Energy & drive</div>
                        <div id="q6_question4c" @click="showNextQ('q6_question4','q6_question5')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Both equally</div>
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
                    <div class="md:text-center  md:text-xl font-semibold  pb-12 max-w-[380px] mx-auto tracking-tight">
                        Which best describes your current focus?
                    </div>
                    <div class="max-w-[500px] mx-auto">
                        <div id="q6_question5a" @click="showNextQ('q6_question5','q6_question6')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            I want to improve confidence</div>
                        <div id="q6_question5b" @click="showNextQ('q6_question5','q6_question6')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            I want better stamina</div>
                        <div id="q6_question5c" @click="showNextQ('q6_question5','q6_question6')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            I want firmer-feeling performance</div>
                        <div id="q6_question5d" @click="showNextQ('q6_question5','q6_question6')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            I want maximum confidence & control</div>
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
                        What would you most like to improve?
                    </div>
                    <div class="max-w-[500px] mx-auto">
                        <div id="q6_question6a" @click="showNextQ('q6_question6','q6_question7')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Performance & Confidence</div>
                        <div id="q6_question6b" @click="showNextQ('q6_question6','q6_question7')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Stamina & Endurnace</div>
                        <div id="q6_question6c" @click="showNextQ('q6_question6','q6_question7')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px]  text-[12px] tracking-[-0.24px]  md:text-[16px] leading-[16px] md:py-2 font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Recovery between intimate moments</div>
                        <div id="q6_question6d" @click="showNextQ('q6_question6','q6_question7')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px]  text-[12px] tracking-[-0.24px]  md:text-[16px] leading-[16px] md:py-2 font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            All of the above</div>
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
                        How often do you want to feel ready, confident, and energized?
                    </div>
                    <div class="max-w-[500px] mx-auto">
                        <div id="q6_question7a" @click="showNextQ('q6_question7','q6_question8')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            I’m fine where I’m at</div>
                        <div id="q6_question7b" @click="showNextQ('q6_question7','q6_question8')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            More frequently</div>
                        <div id="q6_question7c" @click="showNextQ('q6_question7','q6_question8')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] text-[12px] tracking-[-0.24px] md:text-[16px] leading-[16px] md:py-2 font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            As often as possible</div>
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
                        Are you committed to supporting long-term confidence, stamina, and sexual wellness?
                    </div>
                    <div class="max-w-[500px] mx-auto">
                        <div id="q6_question8a" @click="showNextQ('q6_question8','q7_question1')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Yes, absolutely</div>
                        <div id="q6_question8b" @click="showNextQ('q6_question8','q7_question1')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Maybe, I want to learn more</div>
                        <div id="q6_question8c" @click="showNextQ('q6_question8','q7_question1')" class="max-w-[494px] md:max-w-[620px] mx-auto cursor-pointer text-center border rounded-full p-[10px] md:py-3 text-[12px] tracking-[-0.24px] md:text-[16px] font-poppins font-medium bg-[#e2e2e2] border-[#535353] hover:bg-black hover:text-white mb-5">
                            Not at this time</div>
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
                <p class="md:text-xl font-medium mb-16 text-start md:text-center">
                    Based on your responses, we’ve created a
                    <b class="text-red-700">personalized male performance-support stack </b>
                    aligned with your goals for confidence, stamina, and sexual wellness.
                </p>

                <div id="q7_question1" @click="showNextQ('q7_question1','q7_question2', 'q7', 'q7')"
                    class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                     font-poppins font-medium  bg-black text-white my-8 md:my-16">
                    See My Personalized Supplement Plan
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
                        <img src="/images/penaril/premium/new/PENARIL.png"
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
                    Penaril is our flagship daily male performance-support supplement.
                    It’s designed to support:
                </p>
                <ul class="mb-6">
                    <li>•&nbsp;Confidence</li>
                    <li>•&nbsp;Stamina</li>
                    <li>•&nbsp;Vitality</li>
                    <li>•&nbsp;Sexual wellness</li>
                </ul>

                <p class=" md:text-xl mb-10 leading-6 md:leading-normal tracking-[-0.3px]">
                    Built with premium ingredients for daily use as the foundation of your performance routine.
                </p>


                <picture>
                    <source srcset="/images/penaril/premium/PENARIL-SUPPS-2.webp" type="image/webp">
                    <img src="/images/penaril/premium/PENARIL-SUPPS-2png" alt="" fetchpriority="low"
                        class="min-h-[367px]">
                </picture>

                <div id="q7_question2" @click="showNextQ('q7_question2','q7_question3')"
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
                        <img src="/images/penaril/premium/new/PENARIL_ULTRA1.png"
                            class="mx-auto min-h-[290px] max-h-[390px] md:max-h-[auto]" alt="" fetchpriority="low">
                        <div class="text-center font-semibold text-[20px] md:text-[32px] tracking-tight text-white">
                            PENARIL ULTRA
                        </div>
                    </div>
                    <div class="absolute bottom-0 left-0 h-[150px] md:h-[200px] w-full md:rounded-t-[60px] bg-[#029CD5]"></div>
                </div>

                <p class="tracking-[-0.3px] md:text-xl mb-6 leading-6 md:leading-normal">
                    <b>
                        Penaril Ultra is designed to work alongside Penaril to support circulation, endurance, and vitality.
                    </b>
                </p>
                <p class="tracking-[-0.3px] md:text-xl mb-12 leading-6 md:leading-normal">
                    Many customers choose Ultra to layer additional stamina and energy support into their routine.
                </p>

                <p class="hidden tracking-[-0.3px] text-center text-xl mb-6 leading-6 md:leading-normal font-semibold">
                    Here is the label so you can see for
                    yourself how powerful Penaril Ultra is:</p>


                <picture>
                    <source srcset="/images/penaril/premium/PENARIL-ULTRA-SUPPS-2.webp" type="image/webp">
                    <img src="/images/penaril/premium/PENARIL-ULTRA-SUPPS-2.png" alt="" fetchpriority="low"
                        class="min-h-[358px]">
                </picture>

                <div id="q7_question3" @click="showNextQ('q7_question3','q7_question4')"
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
                        <img src="/images/penaril/premium/new/PENARIL_PRIME1.png"
                            class="mx-auto min-h-[290px]  max-h-[390px] md:max-h-[auto]" alt="" fetchpriority="low">
                        <div class="text-center font-semibold text-[20px] md:text-[32px] tracking-tight text-white">
                            PENARIL PRIME
                        </div>
                    </div>
                    <div class="absolute bottom-0 left-0 h-[150px] md:h-[200px] w-full md:rounded-t-[60px] bg-gradient-to-t from-[#00711f] to-[#10c342]"></div>
                </div>

                <p class="tracking-[-0.3px] md:text-xl mb-6 leading-6 md:leading-normal">
                    <b>
                        Penaril Prime is designed for men focused on staying power, endurance, and confidence.
                    </b>
                </p>

                <p class="tracking-[-0.3px] md:text-xl mb-12 leading-6 md:leading-normal">
                    It complements Penaril and Penaril Ultra as part of a comprehensive performance-support system.
                </p>

                <p class="hidden text-xl mb-6 leading-6 md:leading-normal text-center font-semibold">
                    Check out the award winning<br> Penaril
                    Prime label:</p>


                <picture>
                    <source srcset="/images/penaril/premium/PENARIL-PRIME-SUPPS-2.webp" type="image/webp">
                    <img src="/images/penaril/premium/PENARIL-PRIME-SUPPS-2.png" alt="" fetchpriority="low"
                        class="min-h-[356px]">
                </picture>

                <div id="q7_question4" @click="showNextQ('q7_question4','q7_question5')"
                    class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                     font-poppins font-medium  bg-black text-white my-8 md:my-16">
                    Continue
                </div>

            </div>
        </div>
        <div class="question q7_question5 hidden">
            <div class="container pt-16 pb-24 max-w-[540px] md:text-center">
                <div class="md:text-center text-xl md:text-3xl font-bold tracking-tight pb-8">
                    Together, Penaril, Penaril Ultra, and Penaril Prime form a complete three-step performance-support system.
                </div>

                <p class=" md:text-lg mb-6 leading-[25px] md:tracking-tight">
                    This stack is designed to support confidence, stamina, and sexual wellness at a high level.
                </p>

                <div id="q7_question5" @click="showNextQ('q7_question5','q8_question1')"
                    class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                     font-poppins font-medium  bg-black text-white my-8 md:my-16">
                    Continue
                </div>
            </div>
        </div>
    </div>

    <div class="q8">
        <div class="question q8_question1 hidden">
            <div class="container px-5 md:px-6  pt-16 pb-28  max-w-[1080px]">
                <div class="text-center font-semibold text-xl md:text-2xl tracking-tight mb-10">
                    Why a layered performance-support system matters
                </div>
                <div class="text-center tracking-tight md:text-lg mb-10 ">
                    Rather than relying on a single formula, Penaril uses a three-tier approach designed to support:
                </div>
                <div class="flex flex-wrap justify-center md:flex-nowrap gap-8 mb-10 tracking-[-0.3px]">
                    <div class="max-w-[315px]">
                        <picture>
                            <source srcset="/images/penaril/premium/65-STAGE-1.webp" type="image/webp">
                            <img src="/images/penaril/premium/65-STAGE-1.png" alt="" fetchpriority="low"
                                class="min-h-[164px]">
                        </picture>
                        <p class=" py-6  md:text-xl !leading-normal">
                            Circulation support
                        </p>
                    </div>

                    <div class="max-w-[315px]">
                        <picture>
                            <source srcset="/images/penaril/premium/65-STAGE-2.webp" type="image/webp">
                            <img src="/images/penaril/premium/65-STAGE-2.png" alt="" fetchpriority="low"
                                class="min-h-[164px]">
                        </picture>
                        <p class=" py-6 md:text-xl !leading-normal">
                            Energy & stamina
                        </p>
                    </div>

                    <div class="max-w-[315px]">
                        <picture>
                            <source srcset="/images/penaril/premium/65-STAGE-3.webp" type="image/webp">
                            <img src="/images/penaril/premium/65-STAGE-3.png" alt="" fetchpriority="low"
                                class="min-h-[164px]">
                        </picture>
                        <p class=" py-6 md:text-xl !leading-normal">
                            Confidence & sexual wellness
                        </p>
                    </div>


                </div>

                <div class="md:text-center text-xl tracking-tight font-semibold">
                    This comprehensive system supports multiple performance foundations together — rather than relying on one single ingredient.
                </div>

                <div id="q7_question6" @click="showNextQ('q8_question1','q8_question3')"
                    class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                     font-poppins font-medium  bg-black text-white my-8 md:my-16">
                    Continue
                </div>

            </div>
        </div>
        <div class="question q8_question3 hidden">
            <div class="container pt-16 md:pt-36 pb-6 md:pb-16 max-w-[900px]">
                <div class="text-center text-xl md:text-2xl font-semibold tracking-tight mb-10">
                    Why Standardized Extracts Matter
                </div>

                <div class="tracking-[-0.3px] md:text-xl mb-6">
                    Standardized extracts are concentrated ingredient forms that help ensure:
                </div>

                <div class="tracking-[-0.3px] mb-6">
                    <ul class="">
                        <li>•&nbsp;Consistent potency</li>
                        <li>•&nbsp;Reliable absorption</li>
                        <li>•&nbsp;Measurable ingredient integrity</li>
                    </ul>
                </div>

                <div class="tracking-[-0.3px] md:text-xl mb-16">
                    This allows for predictable quality and performance-support consistency.
                </div>

                <picture>
                    <source srcset="/images/penaril/premium/66-image.webp" type="image/webp">
                    <img src="/images/penaril/premium/66-image.png" class="mx-auto min-h-[162px]" alt=""
                        fetchpriority="low">
                </picture>

                <div id="q7_question7" @click="showNextQ('q8_question3','q8_question4')"
                    class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                     font-poppins font-medium  bg-black text-white my-8 md:my-16">
                    Continue
                </div>

            </div>

        </div>
        <div class="question q8_question4 hidden">
            <div class="bg-[radial-gradient(circle_at_bottom,#555_0%,#070707_70%)] text-white pb-6 overflow-hidden">
                <div class="container">
                    <div class="text-center md:font-xl pt-10">
                        “Penaril stands out for its premium ingredient sourcing and comprehensive formulation strategy focused on confidence, stamina, and sexual wellness.”
                    </div>
                    <hr class="my-[10px] border-[#353535]">
                    <div class="text-center font-semibold mt-8 text-xl md:text-3xl italic pb-16">
                        “What separates Penaril from many formulas is its structured performance-support approach rather than relying on a single category of ingredients.”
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

                        <p class="italic">
                            “In the men’s performance category, ingredient quality and formulation strategy are what separate average products
                            from premium ones. Penaril stands out for its use of standardized extracts and a thoughtfully constructed daily blend designed to support confidence and performance.”
                        </p>

                    </div>
                    <div class="bg-[#F3F4F6] md:max-w-[400px] pb-8 px-4 relative ">
                        <div class="bg-[#E4BB5B] max-w-[210px] h-[7px] rounded-r-full -ml-5"></div>

                        <img src="/images/penaril/premium/2%20MFT.png"
                            alt="" fetchpriority="low"
                            class="my-5">

                        <p class="italic">
                            “After reviewing numerous men’s performance supplements, Penaril distinguishes itself through its total daily ingredient blend,
                            inclusion of proprietary performance systems, and emphasis on quality sourcing. It’s positioned as a premium option for men who expect more from their supplement.”
                        </p>

                    </div>
                    <div class="bg-[#F3F4F6] md:max-w-[400px] pb-8 px-4 relative">
                        <div class="bg-[#E4BB5B] max-w-[210px] h-[7px] rounded-r-full -ml-5"></div>

                        <img src="/images/penaril/premium/sex-pills.png"
                            alt="" fetchpriority="low"
                            class="my-5 w-[157px]">

                        <p class="italic">
                            “Penaril sets a higher bar within the male performance supplement space. Its system-based
                            formulation approach and attention to ingredient synergy reflect a focus on consistency,
                            balance, and long-term use rather than hype-driven shortcuts.”
                        </p>

                    </div>
                    <div class="bg-[#F3F4F6] md:max-w-[400px] pb-8 pl-4 pr-7 md:px-4 relative">
                        <div class="bg-[#E4BB5B] max-w-[210px] h-[7px] rounded-r-full -ml-5"></div>

                        <img src="/images/penaril/premium/supplement-view.png"
                            alt="" fetchpriority="low"
                            class="my-5  w-[184px]">

                        <p class="italic">
                            “What makes Penaril compelling isn’t just its formulation, but how it’s positioned against
                            the market. By prioritizing ingredient quality and thoughtful design, it delivers a high-end
                            performance support option without relying on exaggerated claims.”
                        </p>

                    </div>
                    <div class="bg-[#F3F4F6] md:max-w-[400px] pb-8 px-4 relative">
                        <div class="bg-[#E4BB5B] max-w-[210px] h-[7px] rounded-r-full -ml-5"></div>

                        <img src="/images/penaril/premium/5%20total-mens-lifestyle.png"
                            alt=""
                            fetchpriority="low" class="my-5">

                        <p class="italic">
                            “In a crowded supplement market, Penaril presents a more refined and modern approach. Its emphasis on
                            research-studied ingredients and complementary performance systems places it ahead of many conventional men’s supplements in terms of overall design.”
                        </p>

                    </div>

                </div>

                <div id="q7_question8" @click="showNextQ('q8_question4','q9_question1')"
                    class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                     font-poppins font-medium  bg-black text-white my-8 md:my-16">
                    Continue
                </div>

                <div class="text-xs italic text-center my-8 mx-auto">
                    Expert and publication names are used for illustrative purposes only.
                    Reviews reflect formulation standards, ingredient quality, and aggregated consumer feedback.
                    <br>Individual experiences may vary.
                </div>

            </div>

        </div>
    </div>


    <div class="q9">
        <div class="question q9_question1 hidden">
            <div class="container py-20 md:py-24">
                <div class="wow fadeInUp">

                    <div class="text-center text-xl  tracking-tight pb-12 max-w-[850px] mx-auto">

                        <div class="text-[22px] font-semibold">
                            Why Penaril is Only Available Through Our Official Website
                        </div>

                        <br><br>
                        <div class="text-[16px] md:font-semibold text-left md:text-center md:text-[20px]">
                            To ensure quality control, freshness, and authenticity, Penaril is exclusively distributed through our official website.
                        </div>

                        <br><br>
                        <div class="text-[16px] md:font-semibold text-left md:text-center md:text-[20px]">
                            This avoids:
                        </div>

                        <div class="mx-auto max-w-[350px] flex justify-start md:justify-center">
                            <ul class="my-6 md:text-[20px] text-[16px] text-start">
                                <li class="mb-3">•&nbsp;Counterfeit risks</li>
                                <li class="mb-3">•&nbsp;Improper storage</li>
                                <li class="">•&nbsp;Unauthorized resellers</li>
                            </ul>
                        </div>

                    </div>

                    <div class="max-w-[350px] mx-auto">
                        <div id="q7_question9" @click="showNextTQ('q9_question1','q9_question9', 'q9_question8')"
                            class="max-w-[398px] mx-auto cursor-pointer text-center border rounded-full py-3 text-[12px] md:text-[16px]
                             font-poppins font-medium  bg-black text-white my-8 md:my-16 md:text-[16px]">
                            I Acknowledge That I’ve Read This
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
                        <span class="text-xl font-semibold tracking-tight ml-4">Determining your personalized supplement plan</span>
                    </div>
                    <div class="flex items-start wow fadeInUp"
                        data-wow-offset="200"
                        data-wow-delay="7s">
                        <img src="/images/check5.png" alt="" fetchpriority="low">
                        <span class="text-xl font-semibold tracking-tight ml-4">Preparing your recommended stack</span>
                    </div>

                </div>
            </div>
        </div>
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
                if (!this.isPlaying) {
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

    function videoPlayer() {
        return {
            isPlaying: false,
            isMuted: true,
            wasManuallyPaused: false,
            videoSource: '',

            init() {
                this.$refs.video.muted = this.isMuted;
                this.setVideoSource();
            },

            setVideoSource() {
                const isMobile = window.matchMedia("(max-width: 640px)").matches;
                this.videoSource = isMobile ? '<?= $q13Content['video-mobile'] ?>' :
                    '<?= $q13Content['video-desktop'] ?>';
                this.$refs.video.load();
            },

            handleVisibility(isVisible) {
                if (isVisible) {
                    this.wasManuallyPaused || this.playVideo();
                } else {
                    this.pauseVideo();
                }
            },

            playVideo() {
                if (!this.isPlaying) {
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

    function progressBarHandler(progressData) {
        return {
            started_progress: false,
            progress: 0,
            displayProgress: 0,
            currentStage: 0,
            stages: progressData.map(item => item.stage),
            durations: progressData.map(item => item.duration),
            texts: progressData.map(item => item.text),
            checkedFlags: progressData.map(item => item.checked),

            startProgress() {
                if (!this.started_progress) {
                    this.started_progress = true;
                    this.advanceStage();
                }
            },

            advanceStage() {
                if (this.currentStage >= this.stages.length) return;

                const targetProgress = this.stages[this.currentStage];
                const duration = this.durations[this.currentStage];

                const startTime = performance.now();
                const startProgress = this.progress;
                const endTime = startTime + duration;

                let animate = (timestamp) => {
                    // If we've exceeded the end time, clamp progress and move on
                    if (timestamp >= endTime) {
                        this.progress = targetProgress;
                        this.displayProgress = Math.round(this.progress);

                        // Check if we have a "checked" pause
                        if (this.checkedFlags[this.currentStage]) {
                            this.showCheckedText();
                        } else {
                            this.moveToNextStage();
                        }
                        return;
                    }

                    // Otherwise, calculate how far we are in the current stage
                    let elapsed = timestamp - startTime;
                    let fraction = elapsed / duration; // goes from 0 to 1
                    this.progress = startProgress + (targetProgress - startProgress) * fraction;
                    this.displayProgress = Math.round(this.progress);

                    // request next animation frame
                    requestAnimationFrame(animate);
                };

                // Kick off the animation
                requestAnimationFrame(animate);
            },

            showCheckedText() {
                // Pause for 3s for "checked" steps
                setTimeout(() => {
                    this.moveToNextStage();
                }, 8000);
            },

            moveToNextStage() {
                if (this.currentStage < this.stages.length - 1) {
                    this.currentStage++;
                    this.advanceStage();
                } else {
                    // Final stage => set progress to 100% if that’s the end
                    this.progress = 100;
                    this.displayProgress = 100;
                    const element = document.getElementById('video-button-continue');
                    element.click();
                }
            }
        };
    }
</script>

<script src="https://embed.cloudflarestream.com/embed/sdk.latest.js"></script>
<script>
    const playerDesktop = Stream(document.getElementById('stream-player-desktop'));
    const playerMobile = Stream(document.getElementById('stream-player-mobile'));

    playerDesktop.muted = true;
    playerMobile.muted = true;

    const playerDesktop2 = Stream(document.getElementById('stream-player-desktop2'));
    const playerMobile2 = Stream(document.getElementById('stream-player-mobile2'));

    playerDesktop2.muted = true;
    playerMobile2.muted = true;

    function streamUi(type) {
        return {
            isPlaying: false,
            isMuted: true,

            get player() {
                return type === 'desktop' ? playerDesktop : playerMobile;
            },

            init() {
                // sync initial state
                this.isMuted = !!this.player.muted;

                this.player.addEventListener('play', () => {
                    this.isPlaying = true;
                });
                this.player.addEventListener('pause', () => {
                    this.isPlaying = false;
                });
            },

            async togglePlayPause() {
                try {
                    if (this.isPlaying) {
                        this.player.pause();
                    } else {
                        await this.player.play();
                    }
                } catch (e) {
                    // autoplay restriction fallback
                    this.player.muted = true;
                    this.isMuted = true;
                    this.player.volume = 1; // make sure volume isn't stuck at 0
                    await this.player.play();
                }
            },

            toggleMute() {
                this.isMuted = !this.isMuted;
                this.player.muted = this.isMuted;

                // protect against volume=0 situation
                if (this.isMuted) {
                    this.player.volume = 0;
                } else {
                    this.player.volume = 1;
                }
            },
        };
    }

    function streamUii(type) {
        return {
            isPlaying: false,
            isMuted: true,

            get player() {
                return type === 'desktop' ? playerDesktop2 : playerMobile2;
            },

            init() {
                // sync initial state
                this.isMuted = !!this.player.muted;

                this.player.addEventListener('play', () => {
                    this.isPlaying = true;
                });
                this.player.addEventListener('pause', () => {
                    this.isPlaying = false;
                });
            },

            async togglePlayPause() {
                try {
                    if (this.isPlaying) {
                        this.player.pause();
                    } else {
                        await this.player.play();
                    }
                } catch (e) {
                    // autoplay restriction fallback
                    this.player.muted = true;
                    this.isMuted = true;
                    this.player.volume = 1; // make sure volume isn't stuck at 0
                    await this.player.play();
                }
            },

            toggleMute() {
                this.isMuted = !this.isMuted;
                this.player.muted = this.isMuted;

                // protect against volume=0 situation
                if (this.isMuted) {
                    this.player.volume = 0;
                } else {
                    this.player.volume = 1;
                }
            },
            toggleForceMute() {
                this.player.volume = 0;
            },
        };
    }
</script>