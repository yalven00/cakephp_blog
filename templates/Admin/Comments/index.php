<h1>Управление комментариями</h1>

<?php if ($this->request->getQuery('post_id')) : ?>
    <p>Фильтр по посту ID: <?= $this->request->getQuery('post_id') ?></p>
    <p><?= $this->Html->link('Показать все комментарии', ['action' => 'index']) ?></p>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th><?= $this->Paginator->sort('id', 'ID') ?></th>
            <th><?= $this->Paginator->sort('post_id', 'Пост') ?></th>
            <th><?= $this->Paginator->sort('author_name', 'Автор') ?></th>
            <th><?= $this->Paginator->sort('author_email', 'Email') ?></th>
            <th><?= $this->Paginator->sort('created', 'Дата') ?></th>
            <th>Комментарий</th>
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
                        'Пост #' . $comment->post_id,
                        ['controller' => 'Posts', 'action' => 'view', $comment->post->id]
                    ) ?>
                <?php else : ?>
                    <em>Пост удалён</em>
                <?php endif; ?>
            </td>
            <td><?= h($comment->author_name) ?></td>
            <td><?= h($comment->author_email) ?></td>
            <td><?= $comment->created->format('d.m.Y H:i') ?></td>
            <td><?= h(substr($comment->content, 0, 50)) ?>...</td>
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
        <p><?= $this->Paginator->counter('Страница {{page}} из {{pages}}') ?></p>
    </div>
<?php endif; ?>