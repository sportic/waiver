<?php

use Sportic\Waiver\Utility\WaiverModels;

?>
<div class="registration-form py-4 py-md-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10 col-xl-9 col-xxl-8">
            <div class="d-grid gap-4">
                <h1 class="form-name h2 mb-0">
                    <?= WaiverModels::consents()->getLabel('title.form'); ?>
                </h1>

                <?= $this->Messages()->info(WaiverModels::consents()->getMessage('signed')); ?>

                <?= $this->load('/spt_waiver-waivers/modules/item/details-consent'); ?>

                <?= $this->load('/spt_waiver-contents/modules/item/content'); ?>

                <div class="alert alert-success mb-0">
                    <?= WaiverModels::consents()->getMessage('signed.electronic-consent'); ?>
                </div>

                <div class="row g-4">
                    <div class="col-12 col-md-6">
                        <?= $this->load('/spt_waiver-signatures/modules/item/view-consent'); ?>
                        <?= $this->load('/spt_waiver-signers/modules/item/details-consent'); ?>
                    </div>

                    <div class="col-12 col-md-6">
                        <?= $this->load('/spt_waiver-consents/modules/item/details'); ?>
                        <?= $this->load('/spt_waiver-devices/modules/item/details-consent'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
