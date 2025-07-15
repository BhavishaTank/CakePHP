<main id="main" class="main">

    <div class="pagetitle">
        <div class="row mx-2">
            <div class="col-lg-10">
                <h1>QUESTIONS</h1>
            </div>
            <div class="col-lg-2 d-flex flex-row-reverse">
                <a href="<?= $this->Url->build(['controller' => 'questions', 'action' => 'add']) ?>" class="btn btn-sm btn-primary px-5"><i class="bi bi-plus-lg"></i> Add New</a>
            </div>
        </div>

        <div class="row mt-3 mx-0.5">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <table id="myTable" class="border-top table table-bordered table-striped">
                            <colgroup>
                                <col width="10%">
                                <col width="60%">
                                <col width="10%">
                                <col width="15%">
                            </colgroup>
                            <thead>
                                <tr>
                                    <th><?= __('Id') ?></th>
                                    <th><?= __('Description') ?></th>
                                    <th><?= __('Marks') ?></th>
                                    <th class="actions"><?= __('Actions') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($questions as $question) : ?>
                                    <tr>
                                        <td><?= $this->Number->format($question->id) ?></td>
                                        <td><?= $question->description ?></td>
                                        <td><?= h($question->marks) ?></td>
                                        <td class="d-flex justify-content-center actions">
                                            <!-- <a href="<?= $this->Url->build(['controller' => 'questions', 'action' => 'view', $question->id]) ?>" class="btn btn-outline-success me-1 btn-sm">View </a> -->
                                            <a href="<?= $this->Url->build(['controller' => 'questions', 'action' => 'edit', $question->id]) ?>" class="btn btn-outline-primary me-1 btn-sm">Edit </a>
                                            <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $question->id], ['confirm' => __('Are you sure you want to delete # {0}?', $question->id), 'class' => 'btn btn-outline-danger btn-sm']) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- End Page Title -->

</main><!-- End #main -->

<script type="text/javascript">
    let table = new DataTable('#myTable');
</script>