<main id="main" class="main">

    <div class="pagetitle">
        <h1>Add New Subjects</h1>
        <div class="card mt-3">
            <div class="card-body">
                <div class="column-responsive column-80">
                    <div class="questions form content">
                        <?php $myTemplates = [
                            'inputContainer' => '<div class="form-group mt-2 mb-2">{{content}}</div>',
                            'radioContainer' => '<div class="form-radio my-2">{{content}}</div>',
                        ];
                        $this->Form->setTemplates($myTemplates); ?>
                        <?= $this->Form->create($topic) ?>

                        <?= $this->Form->control('subject_id', ['class' => 'form-select']) ?>
                        <?= $this->Form->control('name', ['class' => 'form-control']) ?>

                        <div class="d-flex">
                            <?= $this->Form->button('Save', ['class' => 'btn px-5 btn-outline-success me-3 fw-semibold']) ?>
                        </div>

                        <?= $this->Form->end() ?>
                    </div>
                </div>
            </div>
        </div>
        <!-- </div>
        </div> -->

    </div><!-- End Page Title -->

</main><!-- End #main -->