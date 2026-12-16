<?php

use ByTIC\Icons\Icons;
use Sportic\Waiver\Consents\Actions\Url\ViewConsentUrl;
use Sportic\Waiver\Consents\Models\WaiverConsent;
use Sportic\Waiver\Signers\Actions\Validation\ValidateFromSubject;
use Sportic\Waiver\Subjects\WaiverSubjectInterface;
use Sportic\Waiver\Utility\WaiverModels;

/** @var WaiverSubjectInterface $subject */
/** @var WaiverConsent $item */
$person = $item->getWaiverSigner();
$signature = $item->getWaiverSignature();
$signerRelation = $item->getSignerRelation();

$validConsent = true;
if ($person) {
    $validationResult = ValidateFromSubject::for($person, $subject);
    $validConsent = $validationResult->isValid();
}
$classesError = 'px-1 border-bottom  border-2 border-danger';
?>
<div class="<?= $validConsent ? 'bg-white' : 'bg-warning bg-opacity-25' ?> border rounded h-100 p-3">
    <div class="d-flex gap-3">
        <div class="flex-grow-1 ">
            <?= $item->getType()->getLabelHTML(); ?>
            <?php if ($signerRelation) : ?>
                <small class="opacity-75 ms-1">
                    (<?= $signerRelation->getLabel() ?>)
                </small>
            <?php endif; ?>
            <small class="text-muted d-block">
                <strong>DATE:</strong>
                <span class="fw-lighter"><?= $item->given_at; ?></span>
            </small>
            <?php if ($person) : ?>
                <div class="my-2">
                    <strong class="d-block">
                        <span class="<?= $validationResult->hasError('first_name') ? $classesError : null; ?>">
                            <?= $person->getFirstName(); ?>
                        </span>
                        <span class="<?= $validationResult->hasError('last_name') ? $classesError : null; ?>">
                            <?= $person->getLastName(); ?>
                        </span>
                    </strong>
                    <small>
                        <span class="<?= $validationResult->hasError('email') ? $classesError : null; ?>">
                            <?= $person->getEmail(); ?>
                        </span>
                        &nbsp; | &nbsp;
                        <span class="<?= $validationResult->hasError('dob') ? $classesError : null; ?>">
                            <?= $person->getDob(); ?>
                        </span>
                    </small>
                </div>
            <?php endif; ?>
        </div>

        <div class="actions">
            <div class="d-grid gap-2">
                <a href="<?= ViewConsentUrl::for($item)->generate(); ?>" target="_blank" rel="noopener"
                   class="btn btn-sm btn-outline-primary" aria-label="<?= WaiverModels::consents()->getLabel('action.view'); ?>">
                    <?= Icons::globe() ?>
                </a>
                <a href="#" data-href="<?= $item->compileURL('delete'); ?>"
                   data-message="<?= translator()->trans('general.messages.confirm'); ?>"
                   class="btn btn-sm btn-outline-danger jsConfirm" aria-label="<?= WaiverModels::consents()->getLabel('action.delete'); ?>">
                    <?= Icons::remove() ?>
                </a>
            </div>
        </div>
    </div>

    <div class="bg-light bg-opacity-50 fst-italic p-1">
        <div class="border-bottom">
            <?php if ($signature) : ?>
                <?= $signature->getSignature(); ?>
            <?php endif; ?>
        </div>
    </div>
</div>