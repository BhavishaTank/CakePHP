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

                        <?= $this->Form->control('subject_id', ['class' => 'form-select', 'id' => 'subject-id']) ?>

                        <?= $this->Form->control('topic_id', ['class' => 'form-select', 'id' => 'topic-id']) ?>

                        <?= $this->Form->control('description', ['type' => 'textarea', 'class' => 'form-control', 'id' => 'editor']) ?>

                        <?= $this->Form->control('marks', ['class' => 'form-control']) ?>

                        <br>
                        <h1>Edit Answers</h1>
                        <div class="card">
                            <div class="card-body">
                                <div class="ans-list" id="sortAns">
                                    <?php $num = 1; ?>
                                    <?php foreach ($question->question_options as $key => $answer) : ?>
                                        <div class="d-flex mt-2 mr-[50%]" id=<?= $answer->id ?>>
                                            <?= $this->Form->label("$num") ?>
                                            <?= $this->Form->text('answer.' . $answer->id, ['class' => 'form-control ms-2', 'placeholder' => "Enter Answer", 'value' => "$answer->choice"]) ?>
                                            <?php
                                            $isCorrect = ($answer->id == $question->correct) ? true : false;
                                            ?>
                                            <input type="radio" name="correct" value="<?=$num?>" id="is-correct-options" class="ms-2 mt-[10px]" <?php if($answer->is_correct == true){ ?> checked <?php } ?> ?>
                                        </div>
                                        <?php $num++; ?>
                                    <?php endforeach; ?>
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
        var subjectId = $('#subject-id').val();
        var topicId = $('#topic-id').val();
        var url = '<?= $this->Url->build(['controller' => 'Topics', 'action' => 'getBySubject']) ?>';
        $.ajax({
            method: "GET",
            url: url,
            data: {
                subjectId: subjectId
            },
            success: function(data) {
                // alert(data);
                var options = '';
                // var options = '<option value="">Select a topic</option>';
                $.each(data.topics, function(key, topic) {
                    options += '<option value="' + topic.id + '">' + topic.name + '</option>';
                });
                $('#topic-id').html(options);

                if (topicId) {
                    $('#topic-id').val(topicId);
                }
            }
        });

        $('#subject-id').on('change', function() {
            var subjectId = $(this).val();

            $('#topic-id').html('').prop('disabled', true);

            $.ajax({
                url: '<?= $this->Url->build(['controller' => 'Topics', 'action' => 'getBySubject']) ?>',
                type: 'GET',
                data: {
                    subjectId: subjectId
                },
                // dataType: 'json',
                success: function(data) {
                    // Clear the topic dropdown
                    $('#topic-id').html('').prop('disabled', false);

                    var options = '<option value="">Select a topic</option>';
                    $.each(data.topics, function(index, topic) {
                        options += '<option value="' + topic.id + '">' + topic.name + '</option>';
                    });

                    $('#topic-id').html(options);
                },
                error: function() {
                    console.log('Error fetching topics.');
                }
            });
        });

    });
</script>