<h1>Комментарии</h1>

<?php if ($this->request->getQuery('post_id')) : ?>
    <p>Фильтр по посту ID: <?= $this->request->getQuery('post_id') ?></p>
    <p><?= $this->Html->link('Показать все комментарии', ['action' => 'index']) ?></p>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Пост</th>
            <th>Автор</th>
            <th>Email</th>
            <th>Комментарий</th>
            <th>Дата</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($comments as $comment): ?>
        <tr>
            <td><?= $comment->id ?></td>
            <td>
                <?php if ($comment->has('post')) : ?>
                    <?= $this->Html->link(
                        $comment->post->title, 
                        ['controller' => 'Posts', 'action' => 'view', $comment->post->id]
                    ) ?>
                <?php else : ?>
                    <em>Пост удалён</em>
                <?php endif; ?>
            </td>
            <td><?= h($comment->author_name) ?></td>
            <td><?= h($comment->author_email) ?></td>
            <td><?= h($comment->content) ?></td>
            <td><?= $comment->created->format('d.m.Y H:i') ?></td>
            <td>
                <?= $this->Html->link('Редактировать', ['action' => 'edit', $comment->id]) ?> |
                <?= $this->Form->postLink('Удалить', ['action' => 'delete', $comment->id], [
                    'confirm' => 'Удалить комментарий?'
                ]) ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php if ($this->Paginator->total() > 1) : ?>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<<') ?>
            <?= $this->Paginator->prev('<') ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next('>') ?>
            <?= $this->Paginator->last('>>') ?>
        </ul>
        <p><?= $this->Paginator->counter() ?></p>
    </div>
<?php endif; ?>