<!-- templates/Admin/Posts/view.php -->
<h1>Просмотр поста #<?= $post->id ?></h1>

<div class="post">
    <h2><?= h($post->title) ?></h2>
    <p><strong>Дата создания:</strong> <?= $post->created->format('d.m.Y H:i') ?></p>
    <p><strong>Дата изменения:</strong> <?= $post->modified->format('d.m.Y H:i') ?></p>
    <div class="content">
        <h3>Содержание:</h3>
        <p><?= nl2br(h($post->content)) ?></p>
    </div>
</div>

<h3>Комментарии (<?= count($post->comments) ?>)</h3>

<?php if (!empty($post->comments)) : ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Автор</th>
                <th>Email</th>
                <th>Комментарий</th>
                <th>Дата</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($post->comments as $comment): ?>
            <tr>
                <td><?= $comment->id ?></td>
                <td><?= h($comment->author_name) ?></td>
                <td><?= h($comment->author_email) ?></td>
                <td><?= h(substr($comment->content, 0, 50)) ?>...</td>
                <td><?= $comment->created->format('d.m.Y H:i') ?></td>
                <td>
                    <?= $this->Html->link('Редактировать', ['controller' => 'Comments', 'action' => 'edit', $comment->id]) ?> |
                    <?= $this->Form->postLink('Удалить', ['controller' => 'Comments', 'action' => 'delete', $comment->id], [
                        'confirm' => 'Удалить комментарий?'
                    ]) ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php else : ?>
    <p>Нет комментариев к этому посту.</p>
<?php endif; ?>

<p>
    <?= $this->Html->link('Редактировать пост', ['action' => 'edit', $post->id]) ?> |
    <?= $this->Form->postLink('Удалить пост', ['action' => 'delete', $post->id], [
        'confirm' => 'Удалить пост? Все комментарии также будут удалены.'
    ]) ?> |
    <?= $this->Html->link('Назад к списку', ['action' => 'index']) ?>
</p>