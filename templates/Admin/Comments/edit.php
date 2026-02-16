<h1>Редактировать комментарий #<?= $comment->id ?></h1>

<div class="comment-form">
    <?= $this->Form->create($comment) ?>
    <fieldset>
        <legend>Информация о комментарии</legend>
        
        <div class="form-group">
            <?= $this->Form->control('post_id', [
                'options' => $posts,
                'empty' => '-- Выберите пост --',
                'label' => 'Пост',
                'class' => 'form-control',
                'required' => true
            ]) ?>
        </div>
        
        <div class="form-group">
            <?= $this->Form->control('author_name', [
                'label' => 'Имя автора',
                'class' => 'form-control',
                'required' => true
            ]) ?>
        </div>
        
        <div class="form-group">
            <?= $this->Form->control('author_email', [
                'label' => 'Email',
                'type' => 'email',
                'class' => 'form-control',
                'required' => true
            ]) ?>
        </div>
        
        <div class="form-group">
            <?= $this->Form->control('content', [
                'label' => 'Комментарий',
                'type' => 'textarea',
                'rows' => 5,
                'class' => 'form-control',
                'required' => true
            ]) ?>
        </div>
    </fieldset>
    
    <div class="form-actions">
        <?= $this->Form->button('Сохранить', ['class' => 'btn btn-primary']) ?>
        <?= $this->Html->link('Отмена', ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
    </div>
    <?= $this->Form->end() ?>
</div>

<div class="comment-info">
    <h3>Информация о комментарии</h3>
    <p><strong>Дата создания:</strong> <?= $comment->created->format('d.m.Y H:i') ?></p>
    <p><strong>Дата изменения:</strong> <?= $comment->modified->format('d.m.Y H:i') ?></p>
    
    <?php if ($comment->has('post')) : ?>
        <p><strong>Пост:</strong> <?= $this->Html->link(
            $comment->post->title,
            ['controller' => 'Posts', 'action' => 'view', $comment->post->id]
        ) ?></p>
    <?php endif; ?>
</div>

<p><?= $this->Html->link('← Назад к списку комментариев', ['action' => 'index']) ?></p>

<style>
.form-group {
    margin-bottom: 15px;
}
.form-control {
    width: 100%;
    padding: 8px;
    margin: 5px 0;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-sizing: border-box;
}
.form-control:focus {
    border-color: #007bff;
    outline: none;
    box-shadow: 0 0 5px rgba(0,123,255,0.3);
}
.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    margin-right: 10px;
}
.btn-primary {
    background-color: #007bff;
    color: white;
}
.btn-primary:hover {
    background-color: #0056b3;
}
.btn-secondary {
    background-color: #6c757d;
    color: white;
}
.btn-secondary:hover {
    background-color: #545b62;
}
.comment-form {
    max-width: 800px;
    margin-bottom: 30px;
    padding: 20px;
    background-color: #f8f9fa;
    border-radius: 4px;
}
.comment-info {
    padding: 20px;
    background-color: #e9ecef;
    border-radius: 4px;
}
</style>