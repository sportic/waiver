<?php

use ByTIC\Icons\Icons;
use Nip\Records\Record;
use Sportic\Waiver\Subjects\WaiverSubjectInterface;
use Sportic\Waiver\Utility\WaiverModels;
use Sportic\Waiver\Waivers\Actions\Url\RecordConsentUrl;
use Sportic\Waiver\Waivers\Models\Waiver;

if (!isset($waivers)) {
    /** @var Record $item */
    if ($item instanceof WaiverSubjectInterface) {
        $waivers = $item->getWaivers();
    } else {
        $waivers = [];
    }
}

$consentTypes = WaiverModels::consents()->getTypes();

/** @var Waiver[] $waivers */
?>

<div class="spt_waivers">
    <?php if (count($waivers) === 0) : ?>
        <div class="alert alert-info">
            <?= WaiverModels::waivers()->getMessage('subject.dnx'); ?>
        </div>
    <?php endif; ?>
    <?php foreach ($waivers as $waiver) { ?>
        <?php
        $templateWaiver = $waiver->getWaiverTemplate();
        $parentWaiver = $waiver->getParentRecord();
        $consents = $waiver->getWaiverConsents();
        ?>
        <div>
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                <h6 class="text-muted fw-bold mb-0">
                    WAIVER #<?= $waiver->getId(); ?>
                </h6>
                <div class="actions d-flex flex-wrap gap-2">
                    <?php foreach ($consentTypes as $type): ?>
                        <?php if ($type->canBeCreated()): ?>
                            <a href="<?= RecordConsentUrl::for($waiver)->generateFor($type->getName()) ?>"
                               target="_blank" rel="noopener"
                               class="btn btn-sm btn-outline-<?= $type->getColorClass(); ?>">
                                <?= Icons::plus(); ?>
                                <?= $type->getLabel(); ?>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="row g-2 spt_consents">
                <?php foreach ($consents as $consent) : ?>
                    <div class="col-12 col-md-6">
                        <?= $this->load(
                            '/spt_waiver-consents/modules/item/item-summary',
                            ['item' => $consent, 'subject' => $item]
                        ); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php } ?>
</div>