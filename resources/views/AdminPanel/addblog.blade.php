{{-----------------------------------------------------🙏अंतः अस्ति प्रारंभः🙏-----------------------------}}
<x-app-layout>
    @section('title', 'Add Quizz')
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
        <!-- Form Section -->
        <div class="row">
            <div class="col-lg-12">
                <form action="{{ route('admin.storeQuizz') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="card-title mb-0">Fill details to Add Quizz</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-3 row">
                                <div class="col-md-7">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Quizz Title</label>
                                            <input type="text" placeholder="Enter quizz Title" name="quizztitle" class="form-control" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Start Time</label>
                                            <input type="datetime-local" placeholder="Enter quizz Title" name="starttime" class="form-control" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">End Time</label>
                                            <input type="datetime-local" placeholder="Enter quizz Title" name="endtime" class="form-control" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Duration Seconds</label>
                                            <input type="text" placeholder="Enter Duration Seconds" value="0" name="durationseconds" class="form-control" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Participation Price</label>
                                            <input type="text" placeholder="Enter Participation Price" value="0" name="participationprice" class="form-control" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Currency</label>
                                            <input type="text" placeholder="Enter Currency" value="INR" name="currency" class="form-control" required>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Quizz Description</label>
                                            <textarea class="form-control" placeholder="Enter Quizz Description" name="quizzdescription" id="exampleFormControlTextarea5" rows="4"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="mb-3">
                                        <div>
                                            <label for="formFile" class="form-label">Quizz Cover Image</label>
                                            <input class="form-control" name="quizzcoverimage" type="file" >
                                        </div>
                                    </div>
                                    <div class="">
                                        <div>
                                            <label for="typeid">Status</label>
                                            <select class="form-select" name="quizzstatus" required>
                                                <option value="unpublished" selected>Unpublished</option>
                                                <option value="published">Published</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <button type="submit" class="btn btn-outline-success  waves-effect waves-light">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
