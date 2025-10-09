<x-app-layout>
    <style>
        :root {
            font-family: system-ui, Arial;
        }

        .custom-select {
            position: relative;
            width: 260px;
        }

        .select-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #bbb;
            border-radius: 6px;
            background: #fff;
            cursor: pointer;
        }

        .selected-content {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .options {
            position: absolute;
            left: 0;
            right: 0;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 6px;
            background: #fff;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            max-height: 220px;
            overflow: auto;
            z-index: 100;
        }

        .option {
            display: flex;
            gap: 10px;
            align-items: center;
            padding: 8px 10px;
            cursor: pointer;
        }

        .option:hover,
        .option[aria-selected="true"] {
            background: #f0f6ff;
        }

        .option svg {
            width: 20px;
            height: 20px;
            flex: 0 0 20px;
        }

        /* visually hide a native select (optional), for form submission fallback */
        select.native {
            position: absolute;
            left: -9999px;
            opacity: 0;
            pointer-events: none;
        }

        .error .select-btn {
            border-color: var(--bs-danger);
        }
    </style>
    <div class="container-fluid">
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-9">
                        <h4 class="fw-semibold mb-8">Add Game</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a class="text-muted text-decoration-none"
                                        href="{{ Route('dashboard') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a class="text-muted text-decoration-none" href="{{ Route('dashboard') }}">All
                                        Games</a>
                                </li>
                                <li class="breadcrumb-item" aria-current="page">Add Game</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="col-3">
                        <div class="text-center mb-n5">
                            <img src="../assets/images/breadcrumb/ChatBc.png" alt="modernize-img"
                                class="img-fluid mb-n4">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="border-bottom title-part-padding">
                <h4 class="card-title mb-0">Game Dataile</h4>
            </div>
            <div class="card-body">
                <form novalidate="" class="row" action="{{ route('admin.addgames.post') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3 form-group col-md-4">
                        <label class="form-label">Game Name
                            <span class="text-danger">*</span>
                        </label>
                        <div class="controls">
                            <input type="text" placeholder="Enter Game Name" name="game_name" class="form-control"
                                required="" data-validation-required-message="Game Name is required">
                            <div class="help-block"></div>
                        </div>

                    </div>
                    <div class="mb-3 form-group col-md-4">
                        <label class="form-label">Game Icon
                            <span class="text-danger">*</span>
                        </label>
                        <div class="controls">
                            <div class="custom-select w-100" id="mySelect" role="combobox" aria-haspopup="listbox"
                                aria-expanded="false">
                                <button type="button" class="select-btn" id="selectBtn" aria-labelledby="selectedLabel">
                                    <span class="selected-content" id="selectedLabel">
                                        <span class="selected-text">Choose an option</span>
                                    </span>
                                    <span aria-hidden>▾</span>
                                </button>

                                <div class="options" id="optionsList" role="listbox" tabindex="-1" hidden>
                                    <div class="option" role="option" data-value="kalyan.svg" tabindex="0">
                                        <img src="{{ asset('assets/img/svg/kalyan.svg') }}" alt=""
                                            class="bg-dark rounded" width="24">
                                        <span>Kalyan</span>
                                    </div>

                                    <div class="option" role="option" data-value="main_game.svg" tabindex="0">
                                        <img src="{{ asset('assets/img/svg/main_game.svg') }}" alt=""
                                            class="bg-dark rounded" width="24">
                                        <span>Main Game</span>
                                    </div>

                                    <div class="option" role="option" data-value="milanday.svg" tabindex="0">
                                        <img src="{{ asset('assets/img/svg/milanday.svg') }}" alt=""
                                            class="bg-dark rounded" width="24">
                                        <span>Milan Day</span>
                                    </div>

                                    <div class="option" role="option" data-value="milan_night.svg" tabindex="0">
                                        <img src="{{ asset('assets/img/svg/milan_night.svg') }}" alt=""
                                            class="bg-dark rounded" width="24">
                                        <span>Milan Night</span>
                                    </div>

                                    <div class="option" role="option" data-value="rajdhani_day.svg" tabindex="0">
                                        <img src="{{ asset('assets/img/svg/rajdhani_day.svg') }}" alt=""
                                            class="bg-dark rounded" width="24">
                                        <span>Rajdhani Day</span>
                                    </div>

                                    <div class="option" role="option" data-value="rajdhani_night.svg" tabindex="0">
                                        <img src="{{ asset('assets/img/svg/rajdhani_night.svg') }}" alt=""
                                            class="bg-dark rounded" width="24">
                                        <span>Rajdhani Night</span>
                                    </div>

                                    <div class="option" role="option" data-value="time_bazar.svg" tabindex="0">
                                        <img src="{{ asset('assets/img/svg/time_bazar.svg') }}" alt=""
                                            class="bg-dark rounded" width="24">
                                        <span>Time Bazar</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Hidden native select (for form submit) -->
                            <select name="icon" class="native d-none" id="nativeSelect" required
                                data-validation-required-message="Game Icon is required">
                                <option value="">Choose an option</option>
                                <option value="kalyan.svg">Kalyan</option>
                                <option value="main_game.svg">Main Game</option>
                                <option value="milanday.svg">Milan Day</option>
                                <option value="milan_night.svg">Milan Night</option>
                                <option value="rajdhani_day.svg">Rajdhani Day</option>
                                <option value="rajdhani_night.svg">Rajdhani Night</option>
                                <option value="time_bazar.svg">Time Bazar</option>
                            </select>

                            <div class="help-block"></div>
                        </div>
                    </div>
                   <div class="mb-3 form-group col-md-4">
                        <label class="form-label">Game Closing Time
                            <span class="text-danger">*</span>
                        </label>
                        <div class="controls">
                            <input type="time" id="timepicker" placeholder="Enter Game Name" name="game_time" class="form-control"
                                required="" data-validation-required-message="Game closing Time is required">
                            <div class="help-block"></div>
                        </div>

                    </div>
                    <div class="mb-3 form-group col-md-12">
                        <label class="form-label">Upload Custom Game Icon
                            <span class="text-danger">*</span>
                        </label>
                        <div class="controls">
                            <div id="drop-area"
                                style="border:2px dashed #bbb; border-radius:6px; padding:20px; text-align:center; background:#fafbfc;">
                                <p id="drop-text">Drag & drop an image here or <span
                                        style="color:#007bff;cursor:pointer;" id="browseBtn">browse</span></p>
                                <input type="file" id="fileElem" name="fileElem" accept="image/*" style="display:none;"
                                    required data-validation-required-message="Game Image is required">
                                <img id="preview" src="" alt=""
                                    style="display:none;max-width:100px;margin-top:10px;border-radius:6px;">
                            </div>
                            <div class="help-block"></div>
                        </div>

                    </div>
                    <div class="d-flex flex-wrap gap-6 justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            Submit
                        </button>
                        <button type="reset" class="btn bg-danger-subtle text-danger">
                            Cancel
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const dropArea = document.getElementById('drop-area');
            const fileInput = document.getElementById('fileElem');
            const browseBtn = document.getElementById('browseBtn');
            const preview = document.getElementById('preview');
            const dropText = document.getElementById('drop-text');

            // Highlight drop area
            ['dragenter', 'dragover'].forEach(eventName => {
                dropArea.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropArea.style.background = '#e9f5ff';
                }, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropArea.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropArea.style.background = '#fafbfc';
                }, false);
            });

            // Handle file drop
            dropArea.addEventListener('drop', (e) => {
                e.preventDefault();
                e.stopPropagation();
                if (e.dataTransfer.files && e.dataTransfer.files[0]) {
                    handleFile(e.dataTransfer.files[0]);
                }
            });

            // Handle browse click
            browseBtn.addEventListener('click', () => fileInput.click());

            // Handle file input change
            fileInput.addEventListener('change', (e) => {
                if (e.target.files && e.target.files[0]) {
                    handleFile(e.target.files[0]);
                }
            });

            function handleFile(file) {
                if (!file.type.startsWith('image/')) {
                    dropText.textContent = 'Please select a valid image file.';
                    preview.style.display = 'none';
                    return;
                }
                const reader = new FileReader();
                reader.onload = (e) => {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    dropText.textContent = 'Image ready for upload.';
                };
                reader.readAsDataURL(file);
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            const wrapper = document.getElementById('mySelect');
            const btn = document.getElementById('selectBtn');
            const list = document.getElementById('optionsList');
            const native = document.getElementById('nativeSelect');
            const selectedLabel = document.getElementById('selectedLabel');

            // Toggle dropdown open/close
            btn.addEventListener('click', () => {
                const expanded = wrapper.getAttribute('aria-expanded') === 'true';
                wrapper.setAttribute('aria-expanded', !expanded);
                list.hidden = expanded;
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', (e) => {
                if (!wrapper.contains(e.target)) {
                    wrapper.setAttribute('aria-expanded', false);
                    list.hidden = true;
                }
            });

            // Handle option selection
            list.querySelectorAll('.option').forEach(opt => {
                opt.addEventListener('click', () => {
                    const value = opt.dataset.value;
                    const text = opt.querySelector('span').textContent;
                    const imgSrc = opt.querySelector('img').getAttribute('src');

                    // Update visible selection
                    selectedLabel.innerHTML = `
                <img src="${imgSrc}" alt="" class="bg-dark rounded" width="24">
                <span class="selected-text">${text}</span>
            `;

                    // Update hidden native select
                    native.value = value;

                    // Close dropdown
                    wrapper.setAttribute('aria-expanded', false);
                    list.hidden = true;
                });
            });
        });
    </script>

    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: '{{ session('success') }}',
                    confirmButtonText: 'OK'
                });
            });
        </script>
    @endif
</x-app-layout>