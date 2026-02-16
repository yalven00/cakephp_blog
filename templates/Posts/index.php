<?= $this->Form->create(null, ['type' => 'get']) ?>
    <?= $this->Form->control('search', [
        'label' => 'Поиск по заголовку или содержанию',
        'value' => $this->request->getQuery('search'),
        'class' => 'form-control'
    ]) ?>
    <?= $this->Form->button('Искать', ['class' => 'btn btn-primary']) ?>
<?= $this->Form->end() ?>

<?php foreach ($posts as $post): ?>
    <article>
        <h2><?= $this->Html->link($post->title, ['action' => 'view', $post->id]) ?></h2>
        <p><?= $this->Text->truncate($post->content, 200) ?></p>
        <p><small>Опубликовано: <?= $post->created->format('d.m.Y H:i') ?></small></p>
    </article>
    <hr>
<?php endforeach; ?>

<?php if ($this->Paginator->total() > 1) : ?>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('Первая')) ?>
            <?= $this->Paginator->prev('< ' . __('Предыдущая')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('Следующая') . ' >') ?>
            <?= $this->Paginator->last(__('Последняя') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Страница {{page}} из {{pages}}, показано {{current}} записей из {{count}}')) ?></p>
    </div>
<?php endif; ?>