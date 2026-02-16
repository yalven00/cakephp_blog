<div class="users form">
    <?= $this->Flash->render() ?>
    <h1>Вход в систему</h1>
    
    <?= $this->Form->create() ?>
        <fieldset>
            <legend><?= __('Введите ваш email и пароль') ?></legend>
            <?= $this->Form->control('email', [
                'label' => 'Email',
                'required' => true,
                'autofocus' => true
            ]) ?>
            <?= $this->Form->control('password', [
                'label' => 'Пароль',
                'required' => true
            ]) ?>
        </fieldset>
        <?= $this->Form->button(__('Войти'), ['class' => 'btn btn-primary']); ?>
    <?= $this->Form->end() ?>
    
    <p><?= $this->Html->link('Зарегистрироваться', ['action' => 'register']) ?></p>
</div>