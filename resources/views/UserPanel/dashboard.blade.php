@extends('layouts.UserPanelMainLayouts.user-panel-main')
@section('user-panel-content')
@push('title')
<title>Dashboard | {{env('APP_NAME')}}</title>
@endpush
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        @foreach ($quizzes as $data)
            <div class="col-sm-6 col-md-4 col-xl-3">
                <div class="quiz-card card border-0 shadow-lg overflow-hidden rounded-4">
                    <img src="{{asset('adminAssets/images/Quizzes/'.$data->quizzcoverimage)}}" class="card-img-top quiz-img" alt="Science Quiz">
                    <div class="card-body text-center text-white quiz-card-body">
                        <h5 class="card-title mb-2 fw-bold">{{$data->quizztitle}}</h5>
                        <p class="card-text mb-0">{{ $data->questions_count }} Questions</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
