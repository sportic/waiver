<?php

use Sportic\Waiver\SubjectGroups\WaiverSubjectGroupInterface;
use Sportic\Waiver\Subjects\WaiverSubjectInterface;
use Sportic\Waiver\Utility\WaiverModels;
use Sportic\Waiver\Waivers\Actions\Url\CreateWaiverForSubject;

/** @var \Nip\Records\Record $item */
if ($item instanceof WaiverSubjectInterface) {
    $subjects = [$item];
} elseif ($item instanceof WaiverSubjectGroupInterface) {
    $subjects = $item->getWaiverChilds();
} else {
    $subjects = [];
}
?>

<div class="">
    <?php foreach ($subjects as $subject) { ?>
        <div class="bg-light border rounded my-2">
            <div class="border-bottom p-2 fw-bold d-flex flex-wrap align-items-center justify-content-between gap-2">
                <a href="<?= $subject->compileURL('view'); ?>">
                    <?= $subject->getName() ?>
                </a>
                <?php
                /** @var Record $item */
                if ($subject instanceof WaiverSubjectInterface) {
                    $waivers = $subject->getWaivers();
                } else {
                    $waivers = [];
                }
                $url = CreateWaiverForSubject::for($subject);
                ?>

                <?php if (count($waivers) === 0) : ?>
                    <a href="<?= $url; ?>" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm">
                        <?= WaiverModels::waivers()->getLabel('action.create'); ?>
                    </a>
                <?php endif; ?>
            </div>

            <div class="m-2">
                <?= $this->load('/spt_waiver-waivers/modules/lists/subject', ['item' => $subject, 'waivers' => $waivers]); ?>
            </div>
        </div>
    <?php } ?>
</div>