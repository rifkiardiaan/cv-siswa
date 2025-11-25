<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Certificate $certificate
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Certificate'), ['action' => 'edit', $certificate->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Certificate'), ['action' => 'delete', $certificate->id], ['confirm' => __('Are you sure you want to delete # {0}?', $certificate->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Certificates'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Certificate'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="certificates view content">
            <h3><?= h($certificate->file) ?></h3>
            <table>
                <tr>
                    <th><?= __('File') ?></th>
                    <td><?= h($certificate->file) ?></td>
                </tr>
                <tr>
                    <th><?= __('Student') ?></th>
                    <td><?= $certificate->has('student') ? $this->Html->link($certificate->student->name, ['controller' => 'Students', 'action' => 'view', $certificate->student->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($certificate->id) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
