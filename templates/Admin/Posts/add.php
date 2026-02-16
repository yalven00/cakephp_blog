<h1>Добавить новый пост</h1>

<?= $this->Form->create($post) ?>
    <fieldset>
        <legend>Информация о посте</legend>
        
        <?= $this->Form->control('title', [
            'label' => 'Заголовок',
            'required' => true,
            'class' => 'form-control'
        ]) ?>
        
        <?= $this->Form->control('content', [
            'label' => 'Содержание',
            'type' => 'textarea',
            'rows' => 10,
            'required' => true,
            'class' => 'form-control'
        ]) ?>
    </fieldset>
    
    <?= $this->Form->button('Сохранить', ['class' => 'btn btn-primary']) ?>
<?= $this->Form->end() ?>

<p><?= $this->Html->link('Назад к списку', ['action' => 'index']) ?></p>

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
</style>