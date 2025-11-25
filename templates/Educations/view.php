<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Education $education
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Education'), ['action' => 'edit', $education->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Education'), ['action' => 'delete', $education->id], ['confirm' => __('Are you sure you want to delete # {0}?', $education->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Educations'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Education'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="educations view content">
            <h3><?= h($education->school_name) ?></h3>
            <table>
                <tr>
                    <th><?= __('School Name') ?></th>
                    <td><?= h($education->school_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('School Address') ?></th>
                    <td><?= h($education->school_address) ?></td>
                </tr>
                <tr>
                    <th><?= __('Graduation Year') ?></th>
                    <td><?= h($education->graduation_year) ?></td>
                </tr>
                <tr>
                    <th><?= __('Diploma Number') ?></th>
                    <td><?= h($education->diploma_number) ?></td>
                </tr>
                <tr>
                    <th><?= __('Proof') ?></th>
                    <td><?= h($education->proof) ?></td>
                </tr>
                <tr>
                    <th><?= __('Student') ?></th>
                    <td><?= $education->has('student') ? $this->Html->link($education->student->name, ['controller' => 'Students', 'action' => 'view', $education->student->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($education->id) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
