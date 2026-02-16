<h1>Редактировать комментарий #<?= $comment->id ?></h1>

<?= $this->Form->create($comment) ?>
    <?= $this->Form->control('post_id', [
        'options' => $posts, 
        'empty' => '-- Выберите пост --',
        'label' => 'Пост'
    ]) ?>
    <?= $this->Form->control('author_name', [
        'label' => 'Имя автора',
        'required' => true
    ]) ?>
    <?= $this->Form->control('author_email', [
        'label' => 'Email',
        'required' => true
    ]) ?>
    <?= $this->Form->control('content', [
        'type' => 'textarea',
        'label' => 'Комментарий',
        'rows' => 5,
        'required' => true
    ]) ?>
    <?= $this->Form->button('Сохранить', ['class' => 'btn btn-primary']) ?>
<?= $this->Form->end() ?>

<p><?= $this->Html->link('Назад к списку', ['action' => 'index']) ?></p>