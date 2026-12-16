<?php

/** @var \Sportic\Waiver\Contents\Models\WaiverContent $item */
$item = $item ?? $this->item;
?>
<div class="waiver-content font-monospace bg-light border rounded p-3 p-md-4">
    <?= $this->waiverContent->getBody(); ?>
</div>