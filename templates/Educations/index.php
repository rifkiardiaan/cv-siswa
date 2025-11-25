<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>
    Users

    <div class="pull-right"><?php echo $this->Html->link(__('New'), ['action' => 'add'], ['class'=>'btn btn-success btn-xs']) ?></div>
  </h1>
</section>

<!-- Main content -->
<section class="content">
  <div class="row">
    <div class="col-xs-12">
      <div class="box">
        <div class="box-header">
          <h3 class="box-title"><?php echo __('List'); ?></h3>

          <div class="box-tools">
            <form action="<?php echo $this->Url->build(); ?>" method="POST">
              <div class="input-group input-group-sm" style="width: 150px;">
                <input type="text" name="table_search" class="form-control pull-right" placeholder="<?php echo __('Search'); ?>">

                <div class="input-group-btn">
                  <button type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
                </div>
              </div>
            </form>
          </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
          <table class="table table-hover">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('school_name') ?></th>
                    <th><?= $this->Paginator->sort('school_address') ?></th>
                    <th><?= $this->Paginator->sort('graduation_year') ?></th>
                    <th><?= $this->Paginator->sort('diploma_number') ?></th>
                    <th><?= $this->Paginator->sort('proof') ?></th>
                    <th><?= $this->Paginator->sort('student_id') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($educations as $education): ?>
                <tr>
                    <td><?= $this->Number->format($education->id) ?></td>
                    <td><?= h($education->school_name) ?></td>
                    <td><?= h($education->school_address) ?></td>
                    <td><?= h($education->graduation_year) ?></td>
                    <td><?= h($education->diploma_number) ?></td>
                    <td><?= h($education->proof) ?></td>
                    <td><?= $education->has('student') ? $this->Html->link($education->student->name, ['controller' => 'Students', 'action' => 'view', $education->student->id]) : '' ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $education->id], ['class'=>'btn btn-info btn-xs']) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $education->id], ['class'=>'btn btn-warning btn-xs']) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $education->id], ['confirm' => __('Apakah kamu yakin ingin menghapus ini # {0}?', $education->id), 'class'=>'btn btn-danger btn-xs']) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <!-- /.box-body -->
      </div>
      <!-- /.box -->
    </div>
  </div>
</section>