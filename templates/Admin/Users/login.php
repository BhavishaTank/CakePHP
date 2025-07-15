<?= $this->Form->create() ?>

<?= $this->Form->control('username', ['required' => true]) ?>
<?= $this->Form->control('password', ['required' => true]) ?>
<?= $this->Form->submit() ?>

<?= $this->Form->end() ?>