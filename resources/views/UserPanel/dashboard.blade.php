@extends('layouts.UserPanelMainLayouts.user-panel-main')
@section('user-panel-content')
@push('title')
<title>Quizzes | {{env('APP_NAME')}}</title>
@endpush
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        @foreach ($quizzes as $data)
        <div class="col-sm-12 col-md-6 col-lg-4 mb-4">
            <div class="quiz-card card shadow-lg rounded-0 overflow-hidden d-flex flex-row align-items-stretch">
                <!-- Left: Image -->
                <div class="quiz-img-wrapper" style="flex: 0 0 130px;">
                    <img src="{{ asset('adminAssets/images/Quizzes/'.$data->quizzcoverimage) }}" alt="{{ $data->quizztitle }}" class="quiz-img" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="card-body text-white d-flex flex-column justify-content-between quiz-card-body">
                    <div>
                        <h5 class="card-title fw-bold mb-2">{{ $data->quizztitle }}</h5>
                        <p class="card-text mb-2">No. of Questions: {{ $data->questions_count }}</p>
                        <div class="quiz-time mb-2">
                            <small class="d-block">
                                🕒 <strong>Start:</strong>
                                {{ \Carbon\Carbon::parse($data->start_time)->format('d M Y, h:i A') }}
                            </small>
                            <small class="d-block">
                                ⏰ <strong>End:</strong>
                                {{ \Carbon\Carbon::parse($data->end_time)->format('d M Y, h:i A') }}
                            </small>
                        </div>
                    </div>
                    <div class="text-end mt-3">
                        @if($data->completionstatus == 'completed')
                            <a href="{{ route('user.myrankings', ['id' => encrypt($data->id)]) }}" class="btn btn-outline-light btn-sm fw-semibold px-4 py-2">
                                🏆 Show Ranking
                            </a>
                        @else
                            <a href="{{ route('user.playQuizz', ['id' => encrypt($data->id)]) }}" class="btn btn-light btn-sm fw-semibold px-4 py-2">
                                🎮 Start Quiz
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach

    </div>
</div>
@endsection
