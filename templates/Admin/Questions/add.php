<main id="main" class="main">
    <!-- , 'options' => ['' => 'Select...'] + $subjects->toArray() -->
    <div class="pagetitle">
        <h1>Add New Question</h1>
        <div class="card mt-3">
            <div class="card-body">
                <div class="column-responsive column-80">
                    <div class="questions form content">
                        <?php $myTemplates = [
                            'inputContainer' => '<div class="form-group mt-2 mb-2">{{content}}</div>',
                            'radioContainer' => '<div class="form-radio my-2">{{content}}</div>'
                        ];
                        $this->Form->setTemplates($myTemplates); ?>


                        <?= $this->Form->create($question) ?>

                        <?= $this->Form->control('subject_id', ['class' => 'form-select', 'empty' => 'Select a Subject', 'id' => 'subject-id']) ?>

                        <?= $this->Form->control('topic_id', ['class' => 'form-select', 'empty' => 'Please select first subject', 'id' => 'topic-id', 'disabled' => true]) ?>

                        <?= $this->Form->control('description', ['type' => 'textarea', 'class' => 'form-control', 'id' => 'editor']) ?>

                        <?= $this->Form->control('marks', ['class' => 'form-control']) ?>

                        <br>
                        <h1>Add Answers</h1>
                        <div class="card">
                            <div class="card-header">
                                <button onclick="add_choice()" type="button" class="btn btn-sm btn-primary px-5 float-end bg-[#0d6efd]"><i class="bi bi-plus-lg"></i> Add Choices</button>
                            </div>

                            <div class="card-body">
                                <div class="ans-list" id="sortAns">
                                    <?php if (isset($_POST['answers[]'])) : ?>
                                        <?php
                                        //check for multiple choice answer
                                        $num = 1;
                                        foreach ($_POST as $key => $value) :
                                            if (strstr($key, 'answers[]')) :
                                        ?>
                                                <div class="d-flex mt-2 mr-[50%]">
                                                    <?= $this->Form->label("$num") ?>
                                                    <?= $this->Form->text("answers[]", ['class' => 'form-control ms-2', 'placeholder' => "Enter Answer", 'value' => "$value"]) ?>
                                                    <?= $this->Form->radio('correct', ['options' => ["$num"]], ['class' => 'ms-2 mt-[10px]']) ?>
                                                </div>

                                        <?php
                                                $num++;
                                            endif;
                                        endforeach;
                                        ?>
                                    <?php else : ?>
                                        
                                        <div class="d-flex mt-2 mr-[50%]">
                                            <?= $this->Form->label('1') ?>
                                            <?= $this->Form->text('answers[]', ['class' => 'form-control ms-2', 'placeholder' => "Enter Answer", 'value' => '']) ?>
                                            <input type="radio" name="correct" value="1" id="is-correct-options" class="ms-2 mt-[10px]">
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end mt-4">
                            <?= $this->Form->button('Save', ['class' => 'btn px-5 btn-success me-3 fw-semibold bg-[#198754]']) ?>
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

<script>
    ClassicEditor
        .create(document.querySelector('#editor'), {
            width: '100%'
        })
        .catch(error => {
            console.error(error);
        });

    $(document).ready(function() {
        $('#subject-id').on('change', function() {
            var subjectId = $(this).val();
            // alert(subjectId);
            $.ajax({
                url: '<?= $this->Url->build(['controller' => 'Topics', 'action' => 'getBySubject']) ?>',
                method: "GET",
                data: {
                    subjectId: subjectId
                },
                success: function(data) {
                    // alert(data);
                    $('#topic-id').html('').prop('disabled', false);
                    var options = '<option value="">Select a topic</option>';
                    $.each(data.topics, function(key, topic) {
                        options += '<option value="' + topic.id + '">' + topic.name + '</option>';
                    });
                    $('#topic-id').html(options);
                }
            });
        });
    });

    function add_choice() {
        // alert("function call");
        var choices = document.querySelector(".ans-list");
        var maxChoices = 100;

        if (choices.children.length < maxChoices) {
            var letterIndex = choices.children.length;
            newdata = `<div class="d-flex mt-2 mr-[50%]">
                <label for="${letterIndex + 1}">${letterIndex + 1}</label>
                <input type="text" name="answers[]" class="form-control ms-2" placeholder="Enter Answer" value="">
                <input type="radio" name="correct" value="${letterIndex + 1}" id="is-correct-options" class="ms-2 mt-[10px]">
                </div>`;
            $(".ans-list").append(newdata);
        }
    }
</script>