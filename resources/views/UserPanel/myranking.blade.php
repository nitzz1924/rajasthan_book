@extends('layouts.UserPanelMainLayouts.user-panel-main')
@section('user-panel-content')
@push('title')
<title>Rankings</title>
@endpush
<div class="container-fluid h-100" style="background: url('{{ asset('UserpanelAssets/images/formbgnew.jfif') }}'); background-size: cover; background-position: center;">
    <div class="container py-5">
        <div class="row">
            <div class="col-md-12">
                <div class="h-100 bg-secondary rounded p-4 card-default">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h6 class="mb-0">Participations</h6>
                        <a href="" class="btn btn-outline-light rounded-3 btn-sm" data-bs-toggle="modal" data-bs-target="#editModal">Show rank price</a>
                    </div>
                    @foreach ($users as $index => $row)
                    @if($loop->first)
                    <div class="table-responsive">
                        <table class="table table-light table-bordered border-dark table-striped mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">S.No.</th>
                                    <th scope="col">User</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">City</th>
                                    <th scope="col">State</th>
                                    <th scope="col">Joined</th>
                                </tr>
                            </thead>
                            <tbody>
                                @endif

                                <tr>
                                    <td class="align-middle">{{ $index + 1 }}</td>
                                    <td class="align-middle">
                                        <div class="d-flex align-items-center">
                                            <img class="rounded-circle flex-shrink-0 me-3" src="{{ asset('UserPanelAssets/images/defaultuser.png') }}" alt="avatar" width="40" height="40">
                                            <div>
                                                <strong>{{ ucfirst($row->username) }}</strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="align-middle fw-light">{{ $row->email }}</td>
                                    <td class="align-middle fw-light">{{ ucfirst($row->city) }}</td>
                                    <td class="align-middle fw-light">{{ ucfirst($row->state) }}</td>
                                    <td class="align-middle fw-light">{{ $row->created_at->format('d/M/y') }}</td>
                                </tr>

                                @if($loop->last)
                            </tbody>
                        </table>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark text-light">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="editModalLabel">Rank Prices</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                @foreach ($ranks as $row)
                @if($loop->first)
                <div class="table-responsive">
                    <table class="table table-light table-bordered border-dark table-striped mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Rank</th>
                                <th scope="col">Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @endif
                            <tr>
                                <td class="align-middle fw-light">{{ $row->rank }}</td>
                                <td class="align-middle fw-light">₹ {{ $row->rank_price }}</td>
                            </tr>

                            @if($loop->last)
                        </tbody>
                    </table>
                </div>
                @endif
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
