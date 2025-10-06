<x-app-layout>
    <div class="container-fluid">
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-9">
                        <h4 class="fw-semibold mb-8">All Users</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                  <li class="breadcrumb-item">
                        <a class="text-muted text-decoration-none" href="{{ Route('dashboard') }}">Dashboard</a>
                      </li>
                                <li class="breadcrumb-item" aria-current="page">All Users</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="col-3">
                        <div class="text-center mb-n5">
                            <img src="{{ asset('adminAssets/images/ChatBc.png') }}" alt="modernize-img"
                                class="img-fluid mb-n4">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <table id="file_export" class="table table-striped table-bordered text-nowrap align-middle">
                        <thead>
                            <!-- start row -->
                            <tr>
                                <th>Name</th>
                                <th>Position</th>
                                <th>Office</th>
                                <th>Age</th>
                                <th>Start date</th>

                            </tr>
                            <!-- end row -->
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <!-- start row -->
                                <tr>
                                    <td>
                                        {{ $loop->iteration }}
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-6">
                                            <img src="{{ asset('adminAssets/images/profile/user-4.jpg') }}" width="45"
                                                class="rounded-circle" />
                                            <h6 class="mb-0">
                                                {{ $user->name }}
                                            </h6>
                                        </div>

                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->number }}</td>
                                    <td>
                                        <button
                                            class="btn btn-sm btn-{{ $user->status == 'Active' ? 'success' : 'danger' }}"
                                            data-id="{{ $user->id }}"
                                            data-status="{{ $user->status }}">{{ $user->status }}</button>
                                    </td>

                                </tr>
                                <!-- end row -->
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- // jquery cdn -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const buttons = document.querySelectorAll('button[data-id]');
            buttons.forEach(button => {
                console.log(button);
                button.addEventListener('click', function () {
                    const userId = this.getAttribute('data-id');
                    const currentStatus = this.getAttribute('data-status');
                    const newStatus = currentStatus === 'Active' ? 'Pending' : 'Active';
                    // AJAX request to update status    
                    $.ajax({
                        url: '/admin/users/status/' + newStatus + "/" + userId,
                        method: 'GET',
                        data: {
                            _token: '{{ csrf_token() }}',
                            status: newStatus
                        },
                        success: (response) => {
                            console.log(response.success);
                            if (response) {
                                this.setAttribute('data-status', newStatus);
                                this.textContent = newStatus;
                                this.classList.toggle('btn-success');
                                this.classList.toggle('btn-danger');
                            } else {
                                alert('Failed to update status.');
                            }
                        },
                        error: () => {
                            alert('An error occurred. Please try again.');
                        }
                    });
                });
            });
        });
    </script>
</x-app-layout>