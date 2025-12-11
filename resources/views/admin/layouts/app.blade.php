@extends('adminlte::page')

@section('title', $title ?? 'Data Table')

@section('content_header')
    <h1>{{ $header ?? 'Reusable Table' }}</h1>
@stop

@section('content')
    <div class="container-fluid">
        {{-- Alert for Delete Action --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <!-- Card Header -->
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center w-100">
                            <h3 class="card-title mb-0">{{ $tableTitle ?? 'Data List' }}</h3>
                            @if (!empty($addButton) && (!isset($actions['add']) || $actions['add'] === true))
                                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal"
                                    data-target="#crudModal" id="addBtn">
                                    <i class="fas fa-plus"></i> {{ $addButton }}
                                </button>
                            @endif
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="datatable" class="table table-bordered table-striped table-hover mb-0 text-center">
                                <thead class="table-dark">
                                    <tr>
                                        @foreach ($columns as $col)
                                            <th>{{ $col }}</th>
                                        @endforeach
                                        <th style="width:150px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $row)
                                        <tr>
                                            @foreach (array_keys($fields) as $field)
                                                    <td>
                                                        @if ($field === 'order_status')
                                                            <form method="POST" action="{{ route('orders.update', $row->id) }}" class="order-status-form" style="margin-bottom:0;">
                                                                @csrf
                                                                @method('PUT')
                                                                <select name="order_status" style="width: 120px;" class="form-control form-control-sm order-status-select" onchange="this.form.submit()">
                                                                    @foreach ($selectOptions['order_status'] as $value => $label)
                                                                        <option value="{{ $value }}" @if($row->order_status == $value) selected @endif>{{ $label }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </form>
                                                        @elseif ($field === 'secondary_img_url_json')
                                                            @php
                                                                $images = json_decode($row->$field, true) ?? [];
                                                            @endphp
                                                            @if (is_array($images) && count($images) > 0)
                                                                <div style="display: flex; gap: 5px;">
                                                                    @foreach (array_slice($images, 0, 5) as $img)
                                                                        <img src="{{ asset($img) }}" alt="Image"
                                                                            style="max-width:60px;max-height:40px;">
                                                                    @endforeach
                                                                </div>
                                                            @else
                                                                No Images
                                                            @endif
                                                        @elseif($field === 'is_active')
                                                            {{ $row->$field ? 'Yes' : 'No' }}
                                                        @elseif($fields[$field] === 'file')
                                                            @if (!empty($row->$field))
                                                                <img src="{{ asset($row->$field) }}"
                                                                    alt="{{ $row->name }}"
                                                                    style="max-width:60px;max-height:40px;">
                                                            @endif
                                                        @elseif($field !== 'secondary_img_url_json')
                                                            {{ $row->$field }}
                                                        @endif
                                                    </td>
                                            @endforeach
                                            <td>
                                                <div class="action-buttons">
                                                    @if(!isset($allowedActions) || in_array('view', $allowedActions))
                                                    <button type="button" class="btn btn-info btn-sm viewBtn"
                                                        data-toggle="modal" data-target="#crudModal"
                                                        data-row='@json($row)'>
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    @endif
                                                    @php
                                                        $updateUrl = null;
                                                        if (isset($routes['update'])) {
                                                            // Direct update route provided
                                                            $updateUrl = route($routes['update'], $row->id);
                                                        } elseif (isset($routes['edit'])) {
                                                            // Try to infer update route name from edit route name
                                                            $maybeUpdateName = str_replace(
                                                                '.edit',
                                                                '.update',
                                                                $routes['edit'],
                                                            );
                                                            if (
                                                                \Illuminate\Support\Facades\Route::has($maybeUpdateName)
                                                            ) {
                                                                $updateUrl = route($maybeUpdateName, $row->id);
                                                            } else {
                                                                // Fallback: derive URL from edit URL by removing trailing /edit
                                                                $editUrlTmp = route($routes['edit'], $row->id);
                                                                $updateUrl = preg_replace('#/edit$#', '', $editUrlTmp);
                                                            }
                                                        } else {
                                                            // Last resort: current base path + id
                                                            $currentPath = url()->current();
                                                            $updateUrl = rtrim($currentPath, '/') . '/' . $row->id;
                                                        }
                                                    @endphp
                                                    @if(!isset($allowedActions) || in_array('edit', $allowedActions))
                                                    <button type="button" class="btn btn-warning btn-sm editBtn"
                                                        data-toggle="modal" data-target="#crudModal"
                                                        data-update-url="{{ $updateUrl }}"
                                                        data-row='@json($row)'>
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    @endif
                                                    @if(!isset($allowedActions) || in_array('delete', $allowedActions))
                                                    <form action="{{ route($routes['delete'], $row->id) }}" method="POST"
                                                        class="d-inline delete-form">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                    @endif
                                                    
                                                    {{-- Custom action buttons can be added via $customActions array --}}
                                                    @if(isset($customActions) && is_array($customActions))
                                                        @foreach($customActions as $action)
                                                            @if(isset($action['url']) && isset($action['icon']) && isset($action['class']))
                                                                <a href="{{ str_replace(':id', $row->id, $action['url']) }}" 
                                                                   class="btn {{ $action['class'] }} btn-sm"
                                                                   title="{{ $action['title'] ?? '' }}"
                                                                   @if(isset($action['target'])) target="{{ $action['target'] }}" @endif
                                                                   @if(isset($action['onclick'])) onclick="{{ str_replace(':id', $row->id, $action['onclick']) }}" @endif>
                                                                    <i class="{{ $action['icon'] }}"></i>
                                                                </a>
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!-- Single Modal outside the loop -->
                        <div class="modal fade" id="crudModal" tabindex="-1" role="dialog"
                            aria-labelledby="crudModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="crudModalLabel">Add / Update</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form id="crudForm" method="POST" enctype="multipart/form-data">
                                        <div class="modal-body">
                                            @csrf
                                            <input type="hidden" name="id" id="modal_id">
                                            @method('POST') {{-- default, will be changed dynamically --}}
                                            @php $i = 0; @endphp
                                            @foreach ($fields as $field => $type)
                                                @if ($field === 'id')
                                                    <div class="form-group d-none" id="modal_group_{{ $field }}">
                                                        <label
                                                            for="modal_id_display">{{ $columns[$i] ?? ucfirst($field) }}</label>
                                                        <input type="text" class="form-control" id="modal_id_display"
                                                            readonly required>
                                                    </div>
                                                @else
                                                    <div class="form-group" id="modal_group_{{ $field }}">
                                                        <label
                                                            for="modal_{{ $field }}">{{ $columns[$i] ?? ucfirst($field) }}</label>
                                                        @switch($type)
                                                            @case('text')
                                                            @case('email')

                                                            @case('number')
                                                            @case('date')

                                                            @case('password')
                                                                <input type="{{ $type }}" class="form-control"
                                                                    id="modal_{{ $field }}" name="{{ $field }}"
                                                                    required>
                                                            @break

                                                            @case('file')
                                                                <input type="file" class="form-control-file"
                                                                    id="modal_{{ $field }}" name="{{ $field }}"
                                                                    required>
                                                                <div class="mt-2">
                                                                    <img id="modal_{{ $field }}_preview"
                                                                        src="{{ old($field) }}" alt="Image Preview"
                                                                        style="max-width: 120px; max-height: 80px; display: none;" />
                                                                </div>
                                                                @push('js')
                                                                    <script>
                                                                    // eslint-disable-next-line
                                                                    $(document).on('change', '#modal_{{ $field }}', function(e) {
                                                                        var file = e.target.files[0];
                                                                        var preview = document.getElementById('modal_{{ $field }}_preview');
                                                                        if (file) {
                                                                            preview.src = URL.createObjectURL(file);
                                                                            preview.style.display = 'block';
                                                                        } else {
                                                                            preview.style.display = 'none';
                                                                        }
                                                                    });
                                                                    </script>
                                                                @endpush
                                                            @break

                                                            @case('file-multiple')
                                                                <label for="modal_{{ $field }}_multiple">(Max-5)</label>
                                                                <input type="file" class="form-control-file"
                                                                    id="modal_{{ $field }}_multiple"
                                                                    name="{{ $field }}[]" multiple required>
                                                                <div id="modal_{{ $field }}_multiple_preview_container"
                                                                    class="mt-2"
                                                                    style="display: flex; flex-wrap: wrap; gap: 10px;"></div>
                                                                @push('js')
                                                                    <script>
                                                                    // eslint-disable-next-line
                                                                    $(document).on('change', '#modal_{{ $field }}_multiple', function(e) {
                                                                        var container = document.getElementById('modal_{{ $field }}_multiple_preview_container');
                                                                        container.innerHTML = '';
                                                                        var files = Array.from(e.target.files).slice(0, 5);
                                                                        files.forEach(function(file) {
                                                                            if (file.type.startsWith('image/')) {
                                                                                var img = document.createElement('img');
                                                                                img.src = URL.createObjectURL(file);
                                                                                img.style.maxWidth = '120px';
                                                                                img.style.maxHeight = '80px';
                                                                                img.style.border = '1px solid #ccc';
                                                                                img.style.padding = '3px';
                                                                                img.style.borderRadius = '4px';
                                                                                container.appendChild(img);
                                                                            }
                                                                        });
                                                                    });
                                                                    </script>
                                                                @endpush
                                                            @break

                                                            @case('checkbox')
                                                                <input type="checkbox" class="form-check-input"
                                                                    id="modal_{{ $field }}" name="{{ $field }}"
                                                                    value="1" required>
                                                            @break

                                                            @case('textarea')
                                                                <textarea class="form-control" id="modal_{{ $field }}" name="{{ $field }}" required></textarea>
                                                            @break

                                                            @case('select')
                                                                @if (isset($selectOptions[$field]))
                                                                    <select class="form-control" id="modal_{{ $field }}"
                                                                        name="{{ $field }}" required>
                                                                        <option value="" selected disabled>Select</option>
                                                                        @foreach ($selectOptions[$field] as $optionValue => $optionLabel)
                                                                            <option value="{{ $optionValue }}">
                                                                                {{ $optionLabel }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                @endif
                                                            @break

                                                            @default
                                                                <input type="text" class="form-control"
                                                                    id="modal_{{ $field }}" name="{{ $field }}"
                                                                    required>
                                                        @endswitch
                                                    </div>
                                                @endif
                                                @php $i++; @endphp
                                            @endforeach
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <style>
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background: linear-gradient(to right, #4b6cb7, #182848);
            color: white;
        }

        .btn-sm {
            border-radius: 6px;
        }

        .table-dark {
            background: linear-gradient(to right, #2c3e50, #4ca1af);
        }

        .dt-buttons .btn {
            border-radius: 5px;
            margin-right: 5px;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
            align-items: center;
            justify-content: center;
        }

        /* Set a max-height for all table cells and hide overflow */
        #datatable td {
            max-height: 100px !important;
            max-width: 150px !important;
            overflow: hidden !important;
            white-space: nowrap;
            text-overflow: ellipsis;
        }
    </style>
@endpush

@push('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#datatable').DataTable({
                responsive: true,
                autoWidth: false,
                pageLength: 10,
                dom: 'Bfrtip',
                buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
            });

            // Confirm before delete
            $('.delete-form').on('submit', function(e) {
                if (!confirm('Are you sure you want to delete this record?')) {
                    e.preventDefault();
                }
            });




            // Reset modal on open for Add
            $('#addBtn').on('click', function() {
                $('#crudModalLabel').text('Add');
                $('#crudForm')[0].reset();
                $('#modal_id').val('');
                $('#modal_id_display').val('');
                // Use the create route from $routes
                $('#crudForm').attr('action', "{{ route($routes['create']) }}");
                $('#crudForm input[name=_method]').val('POST');
                // Enable all fields except id
                $('#crudForm').find('input, select, textarea, button').prop('disabled', false);
                $('#crudForm button[type=submit]').show();
                // Hide id field
                $('#modal_group_id').addClass('d-none');
                // Hide image preview
                $('#modal_img_url_preview').hide().attr('src', '');
            });

            // Fill modal for Edit
            $('.editBtn').on('click', function() {
                const row = $(this).data('row');
                const updateUrl = $(this).data('update-url');
                $('#crudModalLabel').text('Update');
                $('#modal_id').val(row.id || '');
                $('#modal_id_display').val(row.id || '');
                if (updateUrl) {
                    $('#crudForm').attr('action', updateUrl);
                }
                $('#crudForm input[name=_method]').val('PUT');
                $('#crudForm').find('input, select, textarea, button').prop('disabled', false);
                $('#crudForm button[type=submit]').show();
                $('#modal_group_id').removeClass('d-none').show();
                $('#modal_id_display').prop('readonly', true);
                @foreach ($fields as $field => $type)
                    if ('{{ $field }}' === 'id') {
                        $('#modal_id_display').val(row['id']);
                    } else if ('{{ $type }}' === 'checkbox') {
                        $('#modal_{{ $field }}').prop('checked', row['{{ $field }}'] == 1);
                    } else if ('{{ $type }}' === 'select') {
                        $('#modal_{{ $field }}').val(row['{{ $field }}']);
                    } else if ('{{ $type }}' === 'file') {
                        // Remove required on edit so user not forced to re-upload
                        $('#modal_{{ $field }}').removeAttr('required');
                        if (row['{{ $field }}']) {
                            $('#modal_{{ $field }}_preview').attr('src', '/' + row[
                                '{{ $field }}']).show();
                        } else {
                            $('#modal_{{ $field }}_preview').hide().attr('src', '');
                        }
                    } else {
                        $('#modal_{{ $field }}').val(row['{{ $field }}']);
                    }
                @endforeach
            });

            // Fill modal for View (read-only)
            $('.viewBtn').on('click', function() {
                var row = $(this).data('row');
                $('#crudModalLabel').text('View');
                // Set ID field value explicitly
                $('#modal_id').val(row.id || '');
                $('#modal_id_display').val(row.id || '');
                // Show id field as read-only
                $('#modal_group_id').removeClass('d-none').show();
                $('#modal_id_display').prop('readonly', true);
                @foreach ($fields as $field => $type)
                    if ('{{ $field }}' === 'id') {
                        $('#modal_id_display').val(row['id']);
                    } else if ('{{ $type }}' === 'checkbox') {
                        $('#modal_{{ $field }}').prop('checked', row['{{ $field }}'] == 1);
                    } else if ('{{ $type }}' === 'select') {
                        $('#modal_{{ $field }}').val(row['{{ $field }}']);
                    } else if ('{{ $type }}' === 'file') {
                        if (row['{{ $field }}']) {
                            $('#modal_{{ $field }}_preview').attr('src', '/' + row[
                                '{{ $field }}']).show();
                        } else {
                            $('#modal_{{ $field }}_preview').hide().attr('src', '');
                        }
                    } else {
                        $('#modal_{{ $field }}').val(row['{{ $field }}']);
                    }
                @endforeach
                // Disable all fields
                $('#crudForm').find('input, select, textarea, button').prop('disabled', true);
                // Enable close button only
                $('#crudForm').find('button[data-dismiss=modal]').prop('disabled', false);
                // Hide submit button
                $('#crudForm button[type=submit]').hide();
                $('#crudModal').modal('show');
            });

            // Image file input change preview (single)
            $('#modal_img_url').on('change', function(e) {
                const [file] = this.files;
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(ev) {
                        $('#modal_img_url_preview').attr('src', ev.target.result).show();
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Multiple image file input change preview (bottom)
            $('#modal_img_url_multiple').on('change', function(e) {
                const files = this.files;
                const container = $('#modal_img_url_multiple_preview_container');
                container.empty();
                if (files.length > 0) {
                    Array.from(files).forEach(file => {
                        if (file.type.startsWith('image/')) {
                            const reader = new FileReader();
                            reader.onload = function(ev) {
                                const img = $('<img>').attr('src', ev.target.result).css({
                                    maxWidth: '120px',
                                    maxHeight: '80px',
                                    margin: '5px'
                                });
                                container.append(img);
                            };
                            reader.readAsDataURL(file);
                        }
                    });
                }
            });

            // Let form submit normally; don't hide modal prematurely so validation errors can show
            $('#crudForm').on('submit', function() {
                // Modal will stay open until server redirects or page reloads
            });
        });
    </script>
@endpush
