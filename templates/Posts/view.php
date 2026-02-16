<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Post $post
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Post'), ['action' => 'edit', $post->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Post'), ['action' => 'delete', $post->id], ['confirm' => __('Are you sure you want to delete # {0}?', $post->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Posts'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Post'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="posts view content">
            <h3><?= h($post->title) ?></h3>
            <table>
                <tr>
                    <th><?= __('Title') ?></th>
                    <td><?= h($post->title) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($post->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($post->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($post->modified) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Content') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($post->content)); ?>
                </blockquote>
            </div>
            <div class="related">
                <h4><?= __('Related Comments') ?></h4>
                <?php if (!empty($post->comments)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Author Name') ?></th>
                            <th><?= __('Author Email') ?></th>
                            <th><?= __('Content') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($post->comments as $comment) : ?>
                        <tr>
                            <td><?= h($comment->id) ?></td>
                            <td><?= h($comment->author_name) ?></td>
                            <td><?= h($comment->author_email) ?></td>
                            <td><?= h($comment->content) ?></td>
                            <td><?= h($comment->created) ?></td>
                            <td><?= h($comment->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Comments', 'action' => 'view', $comment->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Comments', 'action' => 'edit', $comment->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Comments', 'action' => 'delete', $comment->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $comment->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<h1><?= h($post->title) ?></h1>
<p><?= nl2br(h($post->content)) ?></p>
<p><small>Published: <?= $post->created->format('d.m.Y H:i') ?></small></p>

<hr>

<h3>Comments</h3>

<?php if (!empty($post->comments)) : ?>
    <?php foreach ($post->comments as $comment) : ?>
        <div class="comment">
            <p><strong><?= h($comment->author_name) ?></strong> (<?= h($comment->author_email) ?>) wrote on <?= $comment->created->format('d.m.Y H:i') ?>:</p>
            <p><?= nl2br(h($comment->content)) ?></p>
        </div>
        <hr>
    <?php endforeach; ?>
<?php else : ?>
    <p>No comments yet. Be the first to comment!</p>
<?php endif; ?>

<hr>

<h4>Leave a comment</h4>
<?= $this->Form->create(null, ['url' => ['action' => 'addComment']]) ?>
    <?= $this->Form->hidden('post_id', ['value' => $post->id]) ?>
    <?= $this->Form->control('author_name', ['label' => 'Your name', 'required' => true]) ?>
    <?= $this->Form->control('author_email', ['label' => 'Your email', 'required' => true]) ?>
    <?= $this->Form->textarea('content', ['label' => 'Comment', 'required' => true]) ?>
    <?= $this->Form->button('Submit') ?>
<?= $this->Form->end() ?>