<?php

use Sportic\Waiver\Bundle\Forms\Frontend\Waivers\CreateSignedForm;
use Sportic\Waiver\Utility\WaiverModels;

/** @var CreateSignedForm $form */
$form = $this->form;
?>

<div class="registration-form py-4 py-md-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10 col-xl-9 col-xxl-8">
            <div class="d-grid gap-4">
                <h1 class="form-name h2 text-center mb-0">
                    <?= WaiverModels::consents()->getLabel('title.form'); ?>
                </h1>

                <?= $this->load('/spt_waiver-waivers/modules/item/details-consent'); ?>

                <?= $form->getRenderer()->renderMessages(); ?>

                <?= $this->load('/spt_waiver-contents/modules/item/content'); ?>

                <div class="alert alert-info">
                    <?= WaiverModels::consents()->getMessage('signer_info'); ?>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body p-3 p-md-4">
                        <?= $form->render(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>