<h1>Комментарий #<?= $comment->id ?></h1>

<div class="comment">
    <p><strong>Автор:</strong> <?= h($comment->author_name) ?> (<?= h($comment->author_email) ?>)</p>
    <p><strong>Пост:</strong> 
        <?php if ($comment->has('post')) : ?>
            <?= $this->Html->link($comment->post->title, ['controller' => 'Posts', 'action' => 'view', $comment->post->id]) ?>
        <?php else : ?>
            <em>Пост удалён</em>
        <?php endif; ?>
    </p>
    <p><strong>Дата:</strong> <?= $comment->created->format('d.m.Y H:i') ?></p>
    <p><strong>Комментарий:</strong></p>
    <p><?= nl2br(h($comment->content)) ?></p>
</div>

<p><?= $this->Html->link('Назад к списку', ['action' => 'index']) ?></p>
<p><?= $this->Html->link('Редактировать', ['action' => 'edit', $comment->id]) ?></p>