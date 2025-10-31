@extends('layouts.UserPanelMainLayouts.user-panel-main')
@section('user-panel-content')
@push('title')
<title>Play | {{$quizz->quizztitle}}</title>
@endpush
<div class="container-fluid h-100 d-flex align-items-center" style="background: url('{{ asset('UserpanelAssets/images/formbgnew.jfif') }}'); background-size: cover; background-position: center;">
    <div class="container py-5">
        <div class="text-center mb-4">
            <h1 class="fw-bold text-success">{{ $quizz->quizztitle }}</h1>
            <span class="badge bg-light text-black fs-6">Answer each question before time runs out!</span>
        </div>

        @if($quizz->questions && count($quizz->questions) > 0)
        <div class="card bg-dark text-light shadow-lg border border-primary rounded-4">
            <div class="card-body p-4">

                <!-- Timer -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">
                        Question <span id="currentQuestionNum">1</span> / {{ count($quizz->questions) }}
                    </h5>
                    <div class="badge bg-danger fs-6">
                        ⏰ <span id="timer">30</span> sec
                    </div>
                </div>

                <!-- Quiz Questions -->
                <form id="quizForm">
                    @foreach($quizz->questions as $index => $question)
                    <div class="question-card" id="question-{{ $index }}" style="{{ $index > 0 ? 'display:none;' : '' }}">
                        <div class="mb-4 pb-3 border-bottom border-info">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-semibold mb-0">
                                    {{ $index + 1 }}. {{ $question->question_text }}
                                </h5>
                            </div>

                            <div class="row">
                                @foreach($question->options as $option)
                                <div class="col-md-6 mb-2">
                                    <div class="input-group">
                                        <div class="input-group-text bg-secondary border-secondary">
                                            <input class="form-check-input mt-0 bg-primary border-0" type="radio" name="question_{{ $question->id }}" value="{{ $option['value'] }}">
                                        </div>
                                        <input type="text" class="form-control bg-dark text-light border-secondary" value="{{ $option['label'] }}" readonly>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="button" class="btn btn-success next-btn text-black" data-index="{{ $index }}">
                                {{ $index + 1 == count($quizz->questions) ? 'Finish Quiz' : 'Next Question' }}
                            </button>
                        </div>
                    </div>
                    @endforeach
                </form>
            </div>
        </div>
        @else
        <div class="bg-dark p-4 text-center shadow-lg border border-danger mt-5 rounded-4">
            <h4 class="fw-bold text-white">⚠ No Questions Available</h4>
            <p class="mb-0 text-white">This quiz doesn't have any questions yet. Please check back later!</p>
            <a href="{{ route('user.dashboard') }}" class="btn btn-light btn-sm fw-semibold px-4 py-2 mt-2">
                Go to Quizzes
            </a>
        </div>
        @endif
    </div>

</div>



{{-- Quizz Logic --}}
<script>
    let currentQuestion = 0;
    const totalQuestions = {{count($quizz -> questions)}};
    const quizz_id = {{$quizz -> id}};
    const timerEl = document.getElementById('timer');
    const currentQuestionNum = document.getElementById('currentQuestionNum');
    let timeLeft = 15;
    let timer;

    // Start countdown for each question
    function startTimer() {
        clearInterval(timer);
        timeLeft = 15;
        timerEl.textContent = timeLeft;
        timer = setInterval(() => {
            timeLeft--;
            timerEl.textContent = timeLeft;
            if (timeLeft <= 0) {
                clearInterval(timer);
                goToNextQuestion(); // auto move to next on timeout
            }
        }, 1000);
    }

    // Move to next question
    async function goToNextQuestion() {
        const current = document.getElementById(`question-${currentQuestion}`);
        const selected = current.querySelector('input[type="radio"]:checked');

        if (selected) {
            const questionId = selected.name.replace('question_', '');
            const answerValue = selected.value || 'null';

            // ✅ Wait until saveAnswer finishes
            await saveAnswer(questionId, answerValue, quizz_id);
        }

        // Hide current question
        current.style.display = 'none';
        currentQuestion++;

        if (currentQuestion < totalQuestions) {
            document.getElementById(`question-${currentQuestion}`).style.display = 'block';
            currentQuestionNum.textContent = currentQuestion + 1;
            startTimer();
        } else {
            // ✅ Wait 200ms to ensure last response processed
            setTimeout(() => {
                showQuizResult(correctAnswersCount, totalQuestionsCount);
            }, 200);
        }
    }

        let correctAnswersCount = 0;
        let totalQuestionsCount = 0;
        function saveAnswer(questionId, answerValue, quizz_id, reset = false) {
            return fetch("{{ route('user.saveAnswer') }}", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    quizz_id: quizz_id,
                    answers: [{
                        question_id: questionId,
                        answer: answerValue
                    }],
                    reset: reset // only true when restarting quiz
                })
            })
            .then(res => res.json())
            .then(data => {
                console.log('✅ Saved:', data);
                if (data.correctAnswers !== undefined) {
                    correctAnswersCount = data.correctAnswers;
                    totalQuestionsCount = data.totalQuestions;
                    console.log(`🎯 Correct: ${correctAnswersCount}/${totalQuestionsCount}`);
                }

                return data; // return so we can use it later
            })
            .catch(err => console.error('❌ Error:', err));
        }

        // ✅ Update completion status
        function updateCompletionStatus() {
            fetch("{{ route('user.updateCompletionStatus') }}", {
                    method: "POST"
                    , headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        , "Content-Type": "application/json"
                    }
                    , body: JSON.stringify({
                        quizz_id: quizz_id
                        , completionstatus: 'completed'
                    })
                })
                .then(res => res.json())
                .then(data => {
                    console.log('✅ Completion Status Updated:', data);
                    window.location.href = "{{ route('user.dashboard') }}";
                })
                .catch(err => console.error('❌ Error updating status:', err));
        }

    // Attach next button handlers
    document.querySelectorAll('.next-btn').forEach(btn => {
        btn.addEventListener('click', goToNextQuestion);
    });

    // Start first question timer
    startTimer();



    //Show Results
    function showQuizResult(correctAnswers, totalQuestions) {
        const percentage = ((correctAnswers / totalQuestions) * 100).toFixed(1);

        Swal.fire({
            title: '<h2 class="quiz-complete-text">🎉 Quiz Completed!</h2>',
            html: `
                <div class="container text-white py-3 quiz-result-container">
                    <div class="row align-items-center justify-content-center">
                    <!-- Left: Circular Progress -->
                    <div class="col-md-5 text-center mb-3 mb-md-0">
                        <svg viewBox="0 0 36 36" class="circular-chart">
                        <path class="circle-bg" d="M18 2.0845
                            a 15.9155 15.9155 0 0 1 0 31.831
                            a 15.9155 15.9155 0 0 1 0 -31.831"/>
                        <path class="circle"
                            stroke-dasharray="${percentage}, 100"
                            d="M18 2.0845
                            a 15.9155 15.9155 0 0 1 0 31.831
                            a 15.9155 15.9155 0 0 1 0 -31.831"/>
                        <text x="18" y="20.35" class="percentage">${correctAnswers}/${totalQuestions}</text>
                        </svg>
                    </div>

                    <!-- Right: Image + Text -->
                    <div class="col-md-7 text-center">
                        <p class="mb-0 text-light">You got <strong>${correctAnswers}</strong> out of <strong>${totalQuestions}</strong> correct!</p>
                    </div>
                    </div>
                </div>
                `,
                background: 'rgba(15, 15, 25, 0.85)',
                color: '#fff',
                showConfirmButton: true,
                confirmButtonText: 'Back to Dashboard',
                customClass: {
                    popup: 'neon-popup-wide',
                    confirmButton: 'btn btn-light rounded-3'
                },
                buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                updateCompletionStatus();
            }
        });
    }

</script>

@endsection
