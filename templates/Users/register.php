<div class="users form">
    <h1>Регистрация</h1>
    
    <?= $this->Flash->render() ?>
    
    <?= $this->Form->create($user) ?>
        <fieldset>
            <legend><?= __('Создать аккаунт') ?></legend>
            
            <?= $this->Form->control('email', [
                'label' => 'Email',
                'type' => 'email',
                'required' => true,
                'class' => 'form-control'
            ]) ?>
            
            <?= $this->Form->control('password', [
                'label' => 'Пароль',
                'type' => 'password',
                'required' => true,
                'class' => 'form-control'
            ]) ?>
            
            <?= $this->Form->control('confirm_password', [
                'label' => 'Подтвердите пароль',
                'type' => 'password',
                'required' => true,
                'class' => 'form-control'
            ]) ?>
        </fieldset>
        
        <?= $this->Form->button(__('Зарегистрироваться'), ['class' => 'btn btn-primary']); ?>
    <?= $this->Form->end() ?>
    
    <p><?= $this->Html->link('Уже есть аккаунт? Войти', ['action' => 'login']) ?></p>
</div>

<style>
.form-control {
    width: 100%;
    padding: 8px;
    margin: 5px 0;
    border: 1px solid #ddd;
    border-radius: 4px;
}
.btn-primary {
    background-color: #007bff;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}
.btn-primary:hover {
    background-color: #0056b3;
}
</style>