{{-----------------------------------------------------🙏अंतः अस्ति प्रारंभः🙏-----------------------------}}
<x-app-layout>
    @section('title', $quizz->quizztitle.' - Add Questions')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">@yield('title')</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">dashboard</a></li>
                            <li class="breadcrumb-item active">@yield('title')</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- Form Section -->
        <div class="row">
            <div class="col-lg-12">
                <form method="POST" enctype="multipart/form-data" id="QuestionForm">
                    @csrf
                    <div class="row">
                        <div class="col-md-7">
                            <div class="card">
                                <div class="card-body">
                                    <div class="mb-3 row">
                                        <!-- Left Column -->
                                        <div class="col-md-12">
                                            <div class="row">
                                                <h5 class="fw-bold mb-3">Add Question</h5>

                                                <!-- Question Text -->
                                                <div class="col-md-12 mb-3">
                                                    <label class="form-label">Question Text</label>
                                                    <input type="text" id="question_text" class="form-control" placeholder="Enter question text">
                                                </div>

                                                <!-- Question Type -->
                                                <div class="col-md-12 mb-3">
                                                    <label class="form-label">Question Type</label>
                                                    <select id="question_type" class="form-select">
                                                        <option value="text">Text</option>
                                                        <option value="text">Text</option>
                                                        <option value="text">Text</option>
                                                    </select>
                                                </div>

                                                <!-- Media URL -->
                                                <div class="col-md-12 mb-3">
                                                    <label class="form-label">Media URL (optional)</label>
                                                    <input type="text" id="media_url" class="form-control" placeholder="Enter image or video URL">
                                                </div>

                                                <!-- Marks -->
                                                <div class="col-md-12 mb-3">
                                                    <label class="form-label">Marks (Positive)</label>
                                                    <input type="number" id="marks_positive" class="form-control" placeholder="e.g. 5" value="20">
                                                </div>

                                                <hr class="mt-3 mb-3">

                                                <!-- Option Fields -->
                                                <h6 class="fw-bold">Options (<span class="text-danger fw-bold">Check Correct Answer</span>)</h6>
                                                <div class="text-end mb-3">
                                                    <div class="row">
                                                        @for ($op = 1; $op <= 4; $op++) <div class="col-md-6">
                                                            <div class="input-group mb-2 option-row">
                                                                <span class="input-group-text">Option {{ $op }}</span>
                                                                <input type="text" class="form-control option-text" placeholder="Enter option text">
                                                                <div class="input-group-text">
                                                                    <input type="radio" name="correctOption" class="form-check-input mt-0" title="Correct Answer" value="{{ $op }}">
                                                                </div>
                                                            </div>
                                                    </div>
                                                    @endfor
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer text-end">
                                <button type="submit" class="btn btn-outline-success waves-effect waves-light">Submit</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="card">
                            <div class="card-body">
                                <div class="">
                                    <h5 class="fw-bold mb-3">Questions Added</h5>
                                    <ul id="questionList" class="list-group" style="max-height: 400px; overflow-y: auto;">

                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
            </form>


        </div>
    </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script>
        $(document).ready(function() {
            // Setup global AJAX headers for CSRF
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Get all questions from backend
            const questions = @json($questions);

            // Loop through each question and append to #questionList
            questions.forEach(function(question, index) {
                // Decode options if stored as JSON string
                let options = typeof question.options === 'string' ? JSON.parse(question.options) : question.options;

                let optionsHtml = '';
                options.forEach(function(opt) {
                    if (opt.value === 1) {
                        optionsHtml += `<li class="list-group-item bg-success text-white">${opt.label} (Correct)</li>`;
                    } else {
                        optionsHtml += `<li class="list-group-item">${opt.label}</li>`;
                    }
                });

                // Append accordion item
                $('#questionList').append(`
                    <div class="accordion mb-2" id="accordionQuestions${index}">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading${index}">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse${index}" aria-expanded="false" aria-controls="collapse${index}">
                                Q${index + 1}: ${question.question_text}
                            </button>
                        </h2>
                        <div id="collapse${index}" class="accordion-collapse collapse" aria-labelledby="heading${index}" data-bs-parent="#accordionQuestions${index}">
                            <div class="accordion-body p-0">
                                <ul class="list-group list-group-flush">
                                    ${optionsHtml}
                                </ul>
                            </div>
                        </div>
                    </div>
                    </div>
                    `);
            });


            // Form submission remains the same
            $('#QuestionForm').on('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Please wait...'
                    , text: 'Submitting question...'
                    , allowOutsideClick: false
                    , didOpen: () => {
                        Swal.showLoading();
                    }
                });

                let questionText = $('#question_text').val();
                let questionType = $('#question_type').val();
                let mediaUrl = $('#media_url').val();
                let marksPositive = $('#marks_positive').val();
                const quiz_id = "{{ $quizz->id }}";

                let options = [];
                $('.option-row').each(function() {
                    let text = $(this).find('.option-text').val();
                    let isCorrect = $(this).find('input[type=radio]').is(':checked') ? 1 : 0;
                    options.push({
                        label: text
                        , value: isCorrect
                    });
                });

                $.ajax({
                    url: "{{ route('admin.InsertQuestion') }}"
                    , type: 'POST'
                    , data: JSON.stringify({
                        question_text: questionText
                        , question_type: questionType
                        , media_url: mediaUrl
                        , marks_positive: marksPositive
                        , options: options
                        , quiz_id: quiz_id
                    })
                    , contentType: 'application/json'
                    , success: function(response) {
                        Swal.fire({
                            icon: 'success'
                            , title: 'Success!'
                            , text: 'Question submitted successfully!'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.reload();
                            }
                        });;
                        $('#QuestionForm')[0].reset();
                    }
                    , error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                        Swal.fire({
                            icon: 'error'
                            , title: 'Error!'
                            , text: 'Error submitting question!'
                        });
                    }
                });
            });
        });

    </script>
</x-app-layout>
