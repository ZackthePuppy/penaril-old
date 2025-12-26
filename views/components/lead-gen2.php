<?php

use yii\widgets\ActiveForm;
use yii\helpers\Url;

$this->registerJsFile(Url::to(['/js/order.js']),
    ['depends' => 'yii\web\JqueryAsset']);

?>
<?php $form = ActiveForm::begin([

    'id'                   => 'make-lead-gen',
    'enableAjaxValidation' => TRUE,
    'validationUrl'        => ['/order/lead-gen'],

    'options'     => [// e.g., a Tailwind utility class for spacing or background color
        'class' => ''],
    'fieldConfig' => [
        'template'     => "{label}\n{input}\n{error}",
        'labelOptions' => ['class' => 'hidden',],
        'inputOptions' => [
            'class' => 'block w-full px-3 md:px-5 bg-white py-1.5 tracking-tight
                            focus:border-indigo-500 focus:ring-indigo-500 text-base'],
        'errorOptions' => ['class' => 'text-sm text-red-600 mt-1',],],]); ?>

<?= $form->field($model,
    'keyword')
    ->hiddenInput(['value' => (isset($_GET['keyword'])) ? $_GET['keyword'] : ''])
    ->label(FALSE) ?>
<?= $form->field($model,
    'adgroupid')
    ->hiddenInput(['value' => (isset($_GET['adgroupid'])) ? $_GET['adgroupid'] : ''])
    ->label(FALSE) ?>
<?= $form->field($model,
    'utm_campaign')
    ->hiddenInput(['value' => (isset($_GET['utm_campaign'])) ? $_GET['utm_campaign'] : ''])
    ->label(FALSE) ?>
<?= $form->field($model,
    'utm_content')
    ->hiddenInput(['value' => (isset($_GET['utm_content'])) ? $_GET['utm_content'] : ''])
    ->label(FALSE) ?>
<?= $form->field($model,
    'page')
    ->hiddenInput(['value' => '/advancedxt/info'])
    ->label(FALSE) ?>

<div class="grid md:grid-cols-1 gap-y-5 gap-x-10 pb-8">
    <div class="col-span-1">
        <?= $form->field($model,
            'firstName',
            ['inputOptions' => ['placeholder' => 'First Name'],
                'options'      => ['class' => '']]) ?>
    </div>
    <div class="col-span-1">
        <?= $form->field($model,
            'lastName',
            ['inputOptions' => ['placeholder' => 'Last Name'],
                'options'      => ['class' => '']]) ?>
    </div>
    <div class="col-span-1">
        <?= $form->field($model,
            'email',
            ['inputOptions' => ['placeholder' => 'Email Address'],
                'options'      => ['class' => '']])
            ->textInput()
            ->input('email',
                ['maxlength' => TRUE]) ?>
    </div>
    <div class="col-span-1">
        <?= $form->field($model,
            'phone',
            ['inputOptions' => ['placeholder' => 'Phone'],
                'options'      => ['class' => '']])
            ->textInput()
            ->input('tel',
                ['maxlength' => TRUE]); ?>
    </div>
    <div class="col-span-1">
        <?= $form->field($model,
            'shippingAddress1',
            ['inputOptions' => ['placeholder' => 'Address'],
                'options'      => ['class' => '']]); ?>
    </div>
    <div class="col-span-1">
        <?= $form->field($model,
            'shippingCity',
            ['inputOptions' => ['placeholder' => 'City'],
                'options'      => ['class' => '']]); ?>
    </div>
    <div class="col-span-1">
        <?= $form->field($model,
            'shippingZip',
            ['inputOptions' => ['placeholder' => 'Zip'],
                'options'      => ['class' => '']])
            ->input('tel'); ?>
    </div>
    <div class="col-span-1 grid grid-cols-1 gap-y-5">
        <div class="col-span-1">
            <?= $form->field($model,
                'shippingCountry',
                ['inputOptions' => ['class' => 'col-start-1 row-start-1 appearance-auto cursor-pointer block w-full px-1 md:px-5 bg-white py-1.5 tracking-tight
                            focus:border-indigo-500 focus:ring-indigo-500 text-base'],
                    'options'      => ['class' => 'grid']])
                ->dropDownList($model->getCountries(),
                    ['onchange' => 'getState(this.value, "[name=\'LeadGenForm[shippingState]\']")']); ?>
        </div>
        <div class="col-span-1">
            <?= $form->field($model,
                'shippingState',[
                    'inputOptions' => ['class' => 'col-start-1 row-start-1 appearance-auto cursor-pointer block w-full px-1 md:px-5 bg-white py-1.5 tracking-tight
                            focus:border-indigo-500 focus:ring-indigo-500 text-base'],
                    'options'      => ['class' => 'grid']
                ])
                ->dropDownList($model->getStates(),
                    ['prompt' => 'State']); ?>
        </div>
    </div>

</div>
<div x-data="orderForm" x-init="init()">
    <div id="q10_question1" class="button-next text-center block w-full max-w-[350px] rounded-[10px] px-[10px] py-[12px] text-[18px] font-[600] leading-tight bg-[#CD0101] text-white mx-auto cursor-pointer hover:bg-[#ab0505] transition-all ease-in-out"
            @click="submitForm">VERIFY YOUR ADDRESS FOR<br>FREE SHIPPING
    </div>

    <div id="validateLeadModal"
         class="fixed inset-0 flex items-center justify-center bg-black/30 backdrop-blur-xs z-50 shadow-xl hidden">
        <div class="content bg-white w-full max-w-[500px] px-[20px] py-[60px] text-center transform transition-all duration-300 mx-[20px] scale-95 opacity-0">
            <h6 class="modal-title mb-4 text-[30px] font-semibold">Please Wait</h6>
            <img src="/images/neuratrenix/loader.gif" class="mb-2 mx-auto" alt="">
            <p class="lg:text-[18px]">Validating your info for eligibility...</p>
        </div>
    </div>
</div>




<?php ActiveForm::end(); ?>


<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('orderForm', () => ({
            currentShown: '#lead',
            isValidateLeadModalShown: false,

            init() {
                // Watch for modal changes
                this.$watch('isValidateLeadModalShown', (value) => {
                    const modal = document.getElementById('validateLeadModal');
                    const content = modal.querySelector('.content');

                    modal.classList.toggle('hidden', !value);

                    setTimeout(() => {
                        content.classList.toggle('scale-95', !value);
                        content.classList.toggle('opacity-0', !value);
                    }, 10);
                });

                // Watch for currentShown changes
                this.$watch('currentShown', (value) => {
                    if (value === '#verify') {
                        let count = 2;
                        const item_count = 3;
                        const verifySection = document.querySelector(value);
                        const intervalID = setInterval(() => {
                            const li = verifySection.querySelector(`#verify_list li:nth-child(${count})`);
                            if (li) li.style.display = 'list-item';

                            if (count === item_count) {
                                clearInterval(intervalID);
                                const foot = verifySection.querySelector('#verify_foot');
                                if (foot) foot.style.display = 'block';
                            }

                            count++;
                        }, 3000);
                    }
                });
            },

            submitForm(event) {
                event?.preventDefault();

                const form = document.getElementById('make-lead-gen');

                form.querySelectorAll('input, select, textarea').forEach(input => {
                    input.dispatchEvent(new Event('blur'));
                });

                if (typeof yii !== 'undefined' && typeof yii.activeForm !== 'undefined') {
                    $(form).yiiActiveForm('validate');
                }

                setTimeout(() => {
                    const hasError = form.querySelectorAll('.has-error').length > 0;

                    if (!hasError) {
                        const formData = new FormData(form);
                        this.isValidateLeadModalShown = true;

                        fetch('/order/lead-gen', {
                            method: 'POST',
                            body: formData
                        })
                            .then(res => res.json())
                            .then(data => {
                                if (data.status === 'success') {
                                    setTimeout(() => {
                                        this.isValidateLeadModalShown = false;
                                        document.getElementById('nextPageLink')?.click();
                                    }, 2000);
                                } else {
                                    this.isValidateLeadModalShown = false;
                                    console.warn('Server validation failed', data);
                                }
                            })
                            .catch(err => {
                                console.error(err);
                                this.isValidateLeadModalShown = false;
                            });

                    } else {
                        console.log("Validation errors detected.");
                    }
                }, 100);
            }
        }));
    });
</script>
