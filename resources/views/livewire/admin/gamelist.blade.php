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
                    <table id="file_export" class="table table-bordered text-nowrap align-middle">
                        <thead>
                            <!-- start row -->
                            <tr>
                                <th>SL. NO.</th>
                                <th>Name</th>
                                <th>Image</th>
                                <th>Icon</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Open Panne Number</th>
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
                                    <td>{{ $game->time }}</td>
                                    <td>
                                        <button
                                            class="btn btn-sm btn-{{ $game->status == 'Active' ? 'success' : 'danger' }}"
                                            data-id="{{ $game->id }}"
                                            data-status="{{ $game->status }}">{{ $game->status }}</button>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-3">
                                            <input type="number" placeholder="opne number"
                                                class=" form-control w-50 openpanna"><button
                                                class="btn btn btn-primary open-panna-btn" data-panaid="{{ $game->id }}"> <i
                                                    class="ti ti-edit"></i></button>
                                            <button class="btn btn btn-info panna-view" data-panaid="{{ $game->id }}"> <i
                                                    class="ti ti-eye"></i></button>
                                        </div>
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





    <!-- Vertically centered modal -->
    <div class="modal fade" id="vertical-center-modal" tabindex="-1" aria-labelledby="vertical-center-modal"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header d-flex align-items-center ">
                    <h4 class="modal-title" id="myLargeModalLabel">
                        Today Panna prediction result
                    </h4>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="card-body d-flex text-center justify-content-around " id="pannadata">
                    <div class="open-panna">
                        <h3>open panna</h3>
                        <p></p>
                    </div>
                    <div class="pair">
                        <h3>Pair</h3>
                        <p></p>
                    </div>
                    <div class="close">
                        <h3>Close panna</h3>
                        <p></p>
                    </div>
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

        const open_panna_btns = document.querySelectorAll('.open-panna-btn');

        const pannaview = document.querySelectorAll('.panna-view');
        const openpannas = document.querySelectorAll('.openpanna');
        function isSortedWithZero(num) {
            const digits = num.toString().split('').map(d => d === '0' ? 10 : Number(d));
            console.log(digits)
            for (let i = 0; i < digits.length - 1; i++) {
                if (digits[i] > digits[i + 1]) return false;
            }
            return true;
        }
        open_panna_btns.forEach((element, index) => {
            element.addEventListener('click', () => {
                if (openpannas[index].value === '' || openpannas[index].value < 100 || openpannas[index].value > 999 || !isSortedWithZero(openpannas[index].value)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: ' Please Enter vailed Open Panna Number',
                        confirmButtonText: 'OK' 
                    });
                    return;
                }
                $.ajax({
                    url: '/admin/gamepredict',
                    method: 'Post',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}' // Laravel protection
                    },
                    data: {

                        pannaopen: openpannas[index].value,
                        id: element.getAttribute('data-panaid'),
                    },
                    success: (response) => {
                        console.log(response.success);
                        if (response) {

                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                confirmButtonText: 'OK'
                            });

                        } else {
                            alert('Failed to update status.');
                        }
                    },
                    error: () => {
                        alert('An error occurred. Please try again.');
                    }
                });
            })
        })

        pannaview.forEach(element => {
            const gameId = element.getAttribute('data-panaid');
            const pannadata = document.querySelectorAll('#pannadata p');

            element.addEventListener('click', () => {
                // AJAX request to update status    
                $.ajax({
                    url: '/admin/dateget/' + gameId,
                    method: 'GET',
                    data: {
                        _token: '{{ csrf_token() }}',

                    },
                    success: (response) => {
                        console.log(response.success);
                        if (response.data) {
                            data = response.data;
                            pannadata[0].innerHTML = data.openpanna;
                            pannadata[1].innerHTML = data.pair;
                            pannadata[2].innerHTML = data.panna;
                            const myModal = new bootstrap.Modal(document.getElementById('vertical-center-modal'));
                            myModal.show(); // 👈 open the modal
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Today record not present',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: () => {
                        alert('An error occurred. Please try again.');
                    }
                });
            })
        })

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