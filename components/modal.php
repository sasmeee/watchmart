<div id="<?= $modalId ?? 'defaultModal' ?>" class="modal">
    <div class="modal-content">
        <button class="close-btn btn btn-secondary" onclick="closeModal('<?= $modalId ?? 'defaultModal' ?>')">&times;</button>

        <div class="modal-title"><?= $modalTitle ?? 'Default Title' ?></div>

        <div class="modal-body">
            <?= $modalContent ?? 'No content here' ?>
        </div>
    </div>
</div>