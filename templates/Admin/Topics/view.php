<main id="main" class="main">

    <div class="pagetitle">
        <div class="row mx-2">
            <div class="col-lg-6">
                <div class="row">
                    <div class="col-lg-6"><h1>Subject Name : <?= h($topics->subject->name) ?></h1></div>
                    <div class="col-lg-6"><h1>Topic Name : <?= h($topics->name) ?></h1></div>
                </div>
                
                
            </div>
            <div class="col-lg-6 d-flex flex-row-reverse">
                <a href="<?= $this->Url->build(['controller' => 'Topics', 'action' => 'addQuestion', $topics->id]) ?>" class="btn btn-sm btn-primary px-5"><i class="bi bi-plus-lg"></i> Add Topics</a>
            </div>
        </div>
    </div><!-- End Page Title -->

    <div class="row mt-3 mx-0.5">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <table id="myTable" class="border-top table table-bordered table-striped">
                        <colgroup>
                            <col width="10%">
                            <col width="65%">
                            <col width="10%">
                            <col width="15%">
                        </colgroup>
                        <thead>
                            <tr>
                                <th><?= __('Id') ?></th>
                                <th><?= __('Questions') ?></th>
                                <th><?= __('Marks') ?></th>
                                <th class="actions"><?= __('Actions') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topics->questions as $question) : ?>
                                <tr>
                                    <td><?= h($question->id) ?></td>
                                    <td><?= $question->description ?></td>
                                    <td><?= h($question->marks) ?></td>
                                    <td class="d-flex justify-content-center actions">
                                        <?= $this->Form->postLink(__('Delete'), ['controller' => 'topics','action' => 'deleteQuestion', $question->id], ['confirm' => __('Are you sure you want to delete # {0}?', $question->id), 'class' => 'btn btn-danger btn-sm bg-[#dc3545']) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="flex justify-end mx-3">
        
        <?= $this->Form->button('Save', ['class' => 'btn px-5 btn-success me-3 fw-semibold bg-[#198754]', 'onclick' => 'location.href=`/CK-exam/admin/subjects`']) ?>

    </div>

</main><!-- End #main -->

<script type="text/javascript">
    let table = new DataTable('#myTable');
</script>