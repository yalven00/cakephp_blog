<h1>Редактировать пост #<?= $post->id ?></h1>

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