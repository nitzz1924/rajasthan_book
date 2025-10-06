<x-app-layout>
    <div class="container-fluid">

        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-9">
                        <h4 class="fw-semibold mb-8">All Game</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a class="text-muted text-decoration-none"
                                        href="{{ Route('dashboard') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item" aria-current="page">All Games</li>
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
        <!-- add game button -->
        <div class="mb-4 text-end">
            <a href="{{ route('admin.addgames') }}" class="btn btn-primary ">Add New Game</a>
        </div>

        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <table id="file_export" class="table table-striped table-bordered text-nowrap align-middle">
                        <thead>
                            <!-- start row -->
                            <tr>
                                <th>SL. NO.</th>
                                <th>Name</th>
                                <th>Image</th>
                                <th>Icon</th>
                 
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                            <!-- end row -->
                        </thead>
                        <tbody>
                            @foreach ($games as $game)
                                <!-- start row -->
                                <tr>
                                    <td>
                                        {{ $loop->iteration }}
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-6">

                                            <h6 class="mb-0">
                                                {{ $game->name }}
                                            </h6>
                                        </div>

                                    </td>
                                    <td><img src="{{ asset('assets/uploads/games/' . $game->image) }}" alt=""
                                            style="width: 50px; height: 50px;"></td>
                                    <td><img src="{{ asset('assets/img/svg/' . $game->icon) }}" alt="" class="bg-dark"></td>
                               
                                    <td>
                                        <button
                                            class="btn btn-sm btn-{{ $game->status == 'Active' ? 'success' : 'danger' }}"
                                            data-id="{{ $game->id }}"
                                            data-status="{{ $game->status }}">{{ $game->status }}</button>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.games.edit', $game->id) }}" class="btn btn btn-primary"><i
                                                class="ti ti-edit"></i></a>
                                        <!-- //delete functionality to be added -->
                                        <form action="{{ route('admin.games.delete', $game->id) }}" method="POST"
                                            style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger"
                                                onclick="return confirmDelete(event)">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </form>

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
        // SWAL fire delete confirmation
        function confirmDelete(event) {
            event.preventDefault(); // Prevent the default form submission
            const form = event.target.form; // Get the form element

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); // Submit the form if confirmed
                }
            });
        }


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
                        url: '/admin/games/status/' + newStatus + "/" + userId,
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

    @if (session()->has('success'))
        <script>
            $(document).ready(function () {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: '{{ session('success') }}',
                    confirmButtonText: 'OK'
                });
            });

        </script>
    @endif
    @if (session()->has('message'))
        <script>
            $(document).ready(function () {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: '{{ session('message') }}',
                    confirmButtonText: 'OK'
                });
            });
        </script>

    @endif
</x-app-layout>