<h1>Управление постами</h1>

<p><?= $this->Html->link('Добавить пост', ['action' => 'add'], ['class' => 'btn btn-primary']) ?></p>

<table>
    <thead>
        <tr>
            <th><?= $this->Paginator->sort('id', 'ID') ?></th>
            <th><?= $this->Paginator->sort('title', 'Заголовок') ?></th>
            <th><?= $this->Paginator->sort('created', 'Дата создания') ?></th>
            <th><?= $this->Paginator->sort('modified', 'Дата изменения') ?></th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($posts as $post): ?>
        <tr>
            <td><?= $post->id ?></td>
            <td><?= h($post->title) ?></td>
            <td><?= $post->created->format('d.m.Y H:i') ?></td>
            <td><?= $post->modified->format('d.m.Y H:i') ?></td>
            <td>
                <?= $this->Html->link('Просмотр', ['action' => 'view', $post->id]) ?> |
                <?= $this->Html->link('Редактировать', ['action' => 'edit', $post->id]) ?> |
                <?= $this->Form->postLink('Удалить', ['action' => 'delete', $post->id], [
                    'confirm' => 'Удалить пост? Все комментарии также будут удалены.'
                ]) ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Пагинация -->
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

<style>
.btn-primary {
    background-color: #007bff;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 4px;
    display: inline-block;
    margin-bottom: 20px;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
}
th, td {
    padding: 10px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}
th {
    background-color: #f8f9fa;
}
tr:hover {
    background-color: #f5f5f5;
}
.pagination {
    display: flex;
    list-style: none;
    padding: 0;
}
.pagination li {
    margin: 0 2px;
}
.pagination a, .pagination span {
    display: inline-block;
    padding: 5px 10px;
    border: 1px solid #ddd;
    text-decoration: none;
    color: #333;
}
.pagination .active span {
    background-color: #007bff;
    color: white;
    border-color: #007bff;
}
</style>