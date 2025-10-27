{{-----------------------------------------------------🙏अंतः अस्ति प्रारंभः🙏-----------------------------}}
<x-app-layout>
    @section('title', $quizz->quizztitle.' - Rankings')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.1/css/dataTables.dataTables.css">
    <style>
        table.dataTable th.dt-type-numeric,
        table.dataTable th.dt-type-date,
        table.dataTable td.dt-type-numeric,
        table.dataTable td.dt-type-date {
            text-align: left !important;
        }

    </style>
    <div class="container-fluid">
        <!-- Page Title -->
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
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header align-items-center d-flex justify-content-end">
                        <a href="#">
                            <button data-bs-toggle="modal" data-bs-target="#addrankmodal" type="button" class="btn btn-dark  waves-effect waves-light"><i class="ri-add-line align-bottom me-1"></i>Add new Rank</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>


        <!-- Rankings Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example22" class="table table-bordered border-light hover dt-responsive nowrap" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Rank</th>
                                        <th>Rank Price</th>
                                        <th>Description</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="table-body">
                                    @foreach ($ranks as $index => $data)
                                    <tr>
                                        <th>{{$index + 1 }}</th>
                                        <td>{{ $data->rank }}</td>
                                        <td>₹ {{ $data->rank_price }}</td>
                                        <td class="text-wrap">{{$data->description }}</td>
                                        <td>
                                            <ul class="list-inline mb-0">
                                                <li class="list-inline-item">
                                                    <a href="#" class="btn btn-outline-secondary btn-border btn-sm editbtnmodal" data-bs-toggle="modal" data-bs-target="#editModal" data-record='@json($data)' title="Edit">
                                                        <i class="ri-edit-2-fill" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"></i>
                                                    </a>
                                                </li>
                                                <li class="list-inline-item">
                                                    <button type="button" class="btn btn-soft-danger btn-border btn-sm" onclick="confirmDelete('{{ $data->id }}')">
                                                        <i class="ri-delete-bin-5-fill"></i>
                                                    </button>
                                                </li>
                                            </ul>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="addrankmodal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-white text-dark">
                        <h5 class="modal-title" id="editModalLabel">Add New Rank</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('admin.addRank') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body" id="modalbody">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="">
                                        <div class="card-body">
                                            <div class="row">
                                                <!-- Rank Dropdown -->
                                                <div class="col-md-3 mb-3">
                                                    <label class="form-label">Rank</label>
                                                    <select name="rank" id="question_type" class="form-select" required>
                                                        <option value="">--select-rank--</option>
                                                        @for ($op = 1; $op <= 20; $op++) <option value="{{ $op }}">{{ $op }}</option>
                                                            @endfor
                                                    </select>
                                                </div>
                                                <input type="hidden" name="quizz_id" value="{{ $quizz->id }}">

                                                <!-- Rank Price -->
                                                <div class="col-md-3 mb-3">
                                                    <label class="form-label">Price on selected rank</label>
                                                    <input name="rank_price" type="text" id="media_url" class="form-control" placeholder="Enter price for rank" required>
                                                </div>

                                                <!-- Description -->
                                                <div class="col-md-12 mb-3">
                                                    <label class="form-label">Description</label>
                                                    <textarea class="form-control" placeholder="Enter description" name="rankdescription" id="exampleFormControlTextarea5" rows="4"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-danger btn-border" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-outline-success btn-border">Add</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Rank Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-white text-dark">
                    <h5 class="modal-title" id="editModalLabel">Edit Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.updateRank') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body" id="modalbodyedit">
                        <!-- content will be injected dynamically -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Update Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script>
        function confirmDelete(id) {
            Swal.fire({
                    title: "Are you sure?"
                    , html: "You want to delete ?"
                    , icon: "warning"
                    , showCancelButton: true
                    , confirmButtonColor: "#222222"
                    , cancelButtonColor: "#d33"
                    , confirmButtonText: "Yes, delete it!"
                    , cancelButtonText: "Cancel"
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "/deleteRank/" + id;
                    }
                });
        }

    </script>
    <script>
        // DataTable Initialization
        $(document).ready(function() {
            $('#example22').DataTable({
                layout: {
                    topStart: {
                        buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
                    }
                },

            });
        });

    </script>
    <script>
        $('#table-body').on('click', '.editbtnmodal', function() {
            var rankdata = $(this).data('record');
            console.log(rankdata);

            $('#modalbodyedit').empty();

            var modalbody = `
            <div class="row">
                <div class="col-lg-12">
                    <div class="card-body">
                        <div class="row">
                            <!-- Rank Dropdown -->
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Rank</label>
                                <select name="rank" id="rank_select" class="form-select">
                                    <option value="">--select-rank--</option>
                                    ${[...Array(20)].map((_, i) => {
                                        const rankVal = i + 1;
                                        return `<option value="${rankVal}" ${rankVal == rankdata.rank ? 'selected' : ''}>${rankVal}</option>`;
                                    }).join('')}
                                </select>
                            </div>

                            <input type="hidden" name="rank_id" value="${rankdata.id}">

                            <!-- Rank Price -->
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Price on selected rank</label>
                                <input name="rank_price" value="${rankdata.rank_price || ''}" type="text" class="form-control" placeholder="Enter price for rank">
                            </div>

                            <!-- Description -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" placeholder="Enter description" name="rankdescription" rows="4">${rankdata.description || ''}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>`;

                $('#modalbodyedit').append(modalbody);
            });
    </script>
</x-app-layout>
