<div class="bg-light border rounded p-3">
    <table class="table table-borderless table-sm mb-0">
        <tr>
            <td>
                <?= $this->waiverTemplateParent->getManager()->getLabel('title.singular') ?>
            </td>
            <td>
                <?= $this->waiverTemplateParent->getName() ?>
            </td>
        </tr>
        <tr>
            <td>
                <?= $this->waiverParent->getManager()->getLabel('title.singular') ?>
            </td>
            <td>
                <?= $this->waiverParent->getName() ?>
            </td>
        </tr>
    </table>
</div>