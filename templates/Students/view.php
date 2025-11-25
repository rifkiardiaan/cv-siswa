<section class="content-header">
  <h1>
    Siswa
    <small><?php echo __('View'); ?></small>
  </h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo $this->Url->build(['action' => 'index']); ?>"><i class="fa fa-dashboard"></i> <?php echo __('Home'); ?></a></li>
  </ol>
</section>

<!-- Main content -->
<section class="content">
  <div class="row">
    <div class="col-md-12">
      <div class="box box-solid">
        <div class="box-header with-border">
          <i class="fa fa-info"></i>
          <h3 class="box-title"><?php echo __('Information'); ?></h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <dl class="dl-horizontal">
            <dt scope="row"><?= __('Nama Siswa') ?></dt>
            <dd><?= h($student->name) ?></dd>
            <dt scope="row"><?= __('Alamat Siswa') ?></dt>
            <dd><?= h($student->address) ?></dd>
            <dt scope="row"><?= __('No. Telp.') ?></dt>
            <dd><?= h($student->phone) ?></dd>
            <dt scope="row"><?= __('Foto Siswa') ?></dt>
            <dd><?= h($student->photo) ?></dd>
          </dl>
        </div>
      </div>
    </div>
  </div>
 
  <div class="row">
    <div class="col-md-12">
      <div class="box box-solid">
        <div class="box-header with-border">
          <i class="fa fa-share-alt"></i>
          <h3 class="box-title"><?= __('Pendidikan') ?></h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <?php if (!empty($student->educations)) : ?>
                <div class="table table-hover">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('School Name') ?></th>
                            <th><?= __('School Address') ?></th>
                            <th><?= __('Graduation Year') ?></th>
                            <th><?= __('Diploma Number') ?></th>
                            <th><?= __('Proof') ?></th>
                            <th><?= __('Student Id') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($student->educations as $educations) : ?>
                        <tr>
                            <td><?= h($educations->id) ?></td>
                            <td><?= h($educations->school_name) ?></td>
                            <td><?= h($educations->school_address) ?></td>
                            <td><?= h($educations->graduation_year) ?></td>
                            <td><?= h($educations->diploma_number) ?></td>
                            <td><?= h($educations->proof) ?></td>
                            <td><?= h($educations->student_id) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Educations', 'action' => 'view', $educations->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Educations', 'action' => 'edit', $educations->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Educations', 'action' => 'delete', $educations->id], ['confirm' => __('Are you sure you want to delete # {0}?', $educations->id)]) ?>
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

  <div class="row">
    <div class="col-md-12">
      <div class="box box-solid">
        <div class="box-header with-border">
          <i class="fa fa-share-alt"></i>
          <h3 class="box-title"><?= __('Keterampilan') ?></h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <?php if (!empty($student->skills)) : ?>
                <div class="table table-hover">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Title') ?></th>
                            <th><?= __('Description') ?></th>
                            <th><?= __('Student Id') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($student->skills as $skills) : ?>
                        <tr>
                            <td><?= h($skills->id) ?></td>
                            <td><?= h($skills->title) ?></td>
                            <td><?= h($skills->description) ?></td>
                            <td><?= h($skills->student_id) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Skills', 'action' => 'view', $skills->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Skills', 'action' => 'edit', $skills->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Skills', 'action' => 'delete', $skills->id], ['confirm' => __('Are you sure you want to delete # {0}?', $skills->id)]) ?>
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
  
  <div class="row">
    <div class="col-md-12">
      <div class="box box-solid">
        <div class="box-header with-border">
          <i class="fa fa-share-alt"></i>
          <h3 class="box-title"><?= __('Sertifikat') ?></h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <?php if (!empty($student->certificates)) : ?>
                <div class="table table-hover">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('File') ?></th>
                            <th><?= __('Student Id') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($student->certificates as $certificates) : ?>
                        <tr>
                            <td><?= h($certificates->id) ?></td>
                            <td><?= h($certificates->file) ?></td>
                            <td><?= h($certificates->student_id) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Certificates', 'action' => 'view', $certificates->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Certificates', 'action' => 'edit', $certificates->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Certificates', 'action' => 'delete', $certificates->id], ['confirm' => __('Are you sure you want to delete # {0}?', $certificates->id)]) ?>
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

</section>


