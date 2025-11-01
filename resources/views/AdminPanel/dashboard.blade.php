{{-----------------------------------------------------🙏अंतः अस्ति प्रारंभः🙏-----------------------------}}
<x-app-layout>
    @section('title', 'Quizzes')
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
                    <div class="card-header align-items-center d-flex justify-content-between">
                        <h4 class="card-title mb-0">Quizzes - ({{$quizzcnt}})</h4>
                        <a href="{{ route('addnewblog') }}">
                            <button type="button" class="btn btn-dark  waves-effect waves-light"><i class="ri-add-line align-bottom me-1"></i> Add New Quizz</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example" class="table table-bordered border-light hover dt-responsive nowrap" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Title</th>
                                        <th>Start Time</th>
                                        <th>End Time</th>
                                        <th>Duration (Seconds)</th>
                                        <th>Price</th>
                                        <th>Currency</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="table-body">
                                    @foreach ($allquizzes as $index => $quizz)
                                    <tr>
                                        <th>{{ $index + 1 }}</th>

                                        {{-- Title --}}
                                        <td class="fw-bold">{{ Str::limit($quizz->quizztitle, 25) }}</td>

                                        {{-- Start Time --}}
                                        <td> <span class="badge rounded-3 bg-dark fs-6">{{ \Carbon\Carbon::parse($quizz->starttime)->format('d M Y h:i A') }}</span></td>

                                        {{-- End Time --}}
                                        <td><span class="badge rounded-3 bg-dark fs-6">{{ \Carbon\Carbon::parse($quizz->endtime)->format('d M Y h:i A') }}</span></td>

                                        {{-- Duration --}}
                                        <td>{{ $quizz->durationseconds }}</td>

                                        {{-- Price --}}
                                        <td>{{ $quizz->participationprice }}</td>

                                        {{-- Currency --}}
                                        <td>{{ $quizz->currency }}</td>

                                        {{-- Description --}}
                                        <td>{{ Str::limit(strip_tags($quizz->quizzdescription), 20) }}</td>

                                        {{-- Status --}}
                                        <td>
                                            @if ($quizz->quizzstatus === 'published')
                                            <span class="badge bg-success fs-6">Published</span>
                                            @else
                                            <span class="badge bg-danger fs-6">Unpublished</span>
                                            @endif
                                        </td>



                                        {{-- Actions --}}
                                        <td>
                                            <ul class="list-inline mb-0">
                                                <li class="list-inline-item">
                                                    <a href="#" class="btn btn-outline-secondary btn-border btn-sm editbtnmodal" data-bs-toggle="modal" data-bs-target="#editModal" data-record='@json($quizz)' title="Edit">
                                                        <i class="ri-edit-2-fill" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"></i>
                                                    </a>
                                                </li>
                                                <li class="list-inline-item">
                                                    <button type="button" class="btn btn-soft-danger btn-border btn-sm" onclick="confirmDelete('{{ $quizz->id }}','{{ $quizz->quizztitle }}')">
                                                        <i class="ri-delete-bin-5-fill"></i>
                                                    </button>
                                                </li>
                                            </ul>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-start">
                                                <a href="{{ route('admin.addQuestions',['id'=> encrypt($quizz->id)]) }}">
                                                    <button type="button" class="btn btn-outline-primary btn-sm btn-border me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Add or edit questions for this quiz">
                                                        <i class="ri-questionnaire-fill align-bottom me-1"></i> Questions
                                                    </button>
                                                </a>
                                                <a href="{{ route('admin.addRankings',['id'=> encrypt($quizz->id)]) }}">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm btn-border" data-bs-toggle="tooltip" data-bs-placement="top" title="Manage quiz rankings">
                                                        <i class="ri-star-fill align-bottom me-1"></i> Rankings
                                                    </button>
                                                </a>
                                            </div>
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
    </div>
    <!-- Edit Quiz Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-white text-dark">
                    <h5 class="modal-title" id="editModalLabel">Edit Quiz</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.updateQuizz') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body" id="modalbody">
                        <!-- content will be injected dynamically -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script>
        // DataTable Initialization
        $(document).ready(function() {
            $('#example').DataTable({
                layout: {
                    topStart: {
                        buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
                    }
                },

            });
        });

    </script>
    <script>
        function confirmDelete(id, title) {
            Swal.fire({
                    title: "Are you sure?"
                    , html: "You want to delete Quizz <strong style='color: red;'>" + title + "</strong> ?"
                    , icon: "warning"
                    , showCancelButton: true
                    , confirmButtonColor: "#222222"
                    , cancelButtonColor: "#d33"
                    , confirmButtonText: "Yes, delete it!"
                    , cancelButtonText: "Cancel"
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "/deleteQuizz/" + id;
                    }
                });
        }

    </script>
    <script>
        $('#table-body').on('click', '.editbtnmodal', function() {
            var quizzdata = $(this).data('record');
            console.log(quizzdata);
            $('#modalbody').empty();

            // Determine if cover file is image or video
            let coverPath = quizzdata.quizzcoverimage ?
                `/adminAssets/images/Quizzes/${quizzdata.quizzcoverimage}` :
                '/adminAssets/images/placeholder.jpg';


            // Build modal content
            var modalbody = `
                <div class="row">
                    <!-- Left Column: Quiz Form -->
                    <div class="col-md-6 border-end pe-4">
                        <input type="hidden" name="quizid" value="${quizzdata.id}">

                        <div class="mb-3">
                            <label class="form-label">Quiz Title</label>
                            <input type="text" name="quizztitle" class="form-control" 
                                value="${quizzdata.quizztitle || ''}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Start Time</label>
                            <input type="datetime-local" name="starttime" class="form-control" 
                                value="${quizzdata.starttime ? quizzdata.starttime.replace(' ', 'T') : ''}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">End Time</label>
                            <input type="datetime-local" name="endtime" class="form-control" 
                                value="${quizzdata.endtime ? quizzdata.endtime.replace(' ', 'T') : ''}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Duration (Seconds)</label>
                            <input type="number" name="durationseconds" class="form-control" 
                                value="${quizzdata.durationseconds || ''}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Participation Price</label>
                            <input type="number" name="participationprice" class="form-control" 
                                value="${quizzdata.participationprice || 0}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Currency</label>
                            <input type="text" name="currency" class="form-control" 
                                value="${quizzdata.currency || 'INR'}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="quizzstatus" class="form-select">
                                <option value="unpublished" ${quizzdata.quizzstatus === 'unpublished' ? 'selected' : ''}>Unpublished</option>
                                <option value="published" ${quizzdata.quizzstatus === 'published' ? 'selected' : ''}>Published</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Quiz Description</label>
                            <textarea name="quizzdescription" rows="4" class="form-control">${quizzdata.quizzdescription || ''}</textarea>
                        </div>
                    </div>

                    <!-- Right Column: Image Preview -->
                    <div class="col-md-6 text-center">
                        <h6 class="mb-3 fw-bold">Cover Preview</h6>
                        <img src="${coverPath}" class="rounded border shadow-sm" style="width: 100%; max-height: 300px; object-fit: cover;" alt="Quiz Cover">
                        <div class="mt-3">
                            <label class="form-label">Change Cover Image</label>
                            <input type="file" name="quizzcoverimage" accept="image/*" class="form-control">
                        </div>
                    </div>
                </div>
            `;

            $('#modalbody').append(modalbody);
        });

    </script>


</x-app-layout>
