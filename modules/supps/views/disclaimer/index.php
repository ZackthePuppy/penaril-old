<?php
use yii\helpers\Url;

$this->title = 'Disclaimer | Penaril';
$this->params['layout'] = 'penarilsms';
$this->params['data'] = [
    'body_class'  => 'hide-footer',
    'header_class'  => 'justify-center',
    'phone_box_class'=>'hidden',

];

?>

<div class="container py-10 font-montserrat md:w-[70%] lg:w-[50%]" x-cloak>
    <div class="mb-10">
        <p class="font-bebas font-bold text-6xl leading-[64px] mb-4 text-red-600 text-center">DISCLAIMER</p>
        <p class="text-center mb-10 leading-8 text-lg">You must agree to the following disclaimer to continue:</p>
        <div class="border-t-2 w-full border-gray-300 mb-10"></div>
        <p class="font-normal leading-8 mb-10">Penaril is made of <span class="font-bold text-red-500">clinically tested ingredients</span> that are <span class="font-bold text-red-500">scientifically validated</span> and proven to increase peak erection size.</p>
        <p class="font-normal leading-8">These ingredients have been extensively studied and validated through over <span class="font-bold text-red-500">25 years of research and development</span>, with a focus on peak erection size and adding inches to your erection.</p>
    </div>
    <div class="flex justify-center mb-10">
        <div class="flex flex-col items-start justify-start">
            <div class="flex items-center space-x-2 mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6 text-green-500">
                    <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-1.814a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                </svg>
                <p class="text-[17px] font-semibold leading-8 text-black">BIGGER</p>
            </div>
            <div class="flex items-center space-x-2 mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6 text-green-500">
                    <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-1.814a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                </svg>
                <p class="text-[17px] font-semibold leading-8 text-black">FULLER</p>
            </div>
            <div class="flex items-center space-x-2 mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6 text-green-500">
                    <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-1.814a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                </svg>
                <p class="text-[17px] font-semibold leading-8 text-black">HARDER</p>
            </div>
            <div class="flex items-center space-x-2 mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6 text-green-500">
                    <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-1.814a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                </svg>
                <p class="text-[17px] font-semibold leading-8 text-black">LONGER</p>
            </div>
        </div>
    </div>
    <div class="rounded-xl bg-gray-200 py-10 px-5 mb-10">
        <p class="font-normal text-base leading-8 text-start">They are <b>not designed to cure ED</b>, instead they <b>focus on increasing the size of your penis</b> when you have an erection</p>
    </div>
    <p class="mb-10">To view some of the scientifically validated and peer reviewed case studies, please see below:</p>
    <div class="" x-data="{modalIsOpen: false}">
        <button
            @click="modalIsOpen = true"
            type="button"
            class="mb-12 w-full flex justify-center items-center gap-4 rounded-md bg-gray-100 p-4 font-medium !outline-none transition duration-300 hover:bg-black hover:text-white">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                <path fill-rule="evenodd" d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 0 1 0-1.113ZM17.25 12a5.25 5.25 0 1 1-10.5 0 5.25 5.25 0 0 1 10.5 0Z" clip-rule="evenodd" />
            </svg>
            <span class="font-bold">Penaril Ingredient Case Studies</span>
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
                    <object data="https://drive.google.com/file/d/1corK_UfIUu5GlYBEtDatCp19nzqsfBjo/preview"  width="100%" height="100%">
                        <embed src="https://drive.google.com/file/d/1corK_UfIUu5GlYBEtDatCp19nzqsfBjo/preview" width="100%" height="100%" />
                        <p>This browser does not support PDFs. Please download the PDF to view it: <a href="https://drive.google.com/file/d/1corK_UfIUu5GlYBEtDatCp19nzqsfBjo/preview">View the PDF</a>.</p>
                        </embed>
                    </object>
                </div>
            </div>
        </div>
    </div>
    <p class="text-base leading-8 font-semibold text-center mb-10">By continuing below, you acknowledge that you have read and understand this disclaimer.</p>
    <div class="container flex mb-20">
        <a href="/supps/order" class="w-full text-white rounded-full text-center font-bold text-2xl leading-7 bg-[#0FBE00] py-5 px-4">CONTINUE</a>
    </div>
</div>

