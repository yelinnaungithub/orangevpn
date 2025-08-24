@extends('layouts.app')
@section('title')
Servers
@endsection
@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="">

                <h4 class="card-title">All Servers</h4>
              
                    @if (session('done'))
                        <div class="alert alert-success">
                            {{ session('done') }}
                        </div>
                    @endif
                    @if (session('not'))
                        <div class="alert alert-danger">
                            {{ session('not') }}
                        </div>
                    @endif
                    <div id="cancelMessage" class="alert alert-info" style="display:none;">
                        Deletion canceled.
                    </div>
                    <div class="row">

                        <div class="col-md-7">
                            <form action="{{ url()->current() }}">
                                <div class="input-group mb-3">
                                    <input type="text" name="search" class="form-control input-text"
                                        value="{{ request('search') }}" placeholder="Search by Name">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-primary btn-md" type="submit"><i
                                                class="fa fa-search"></i></button>
                                    </div>
                                </div>

                            </form>
                        </div>
                        <div class="col-md-4">
                            <div class="modal fade" id="modalLoginForm" tabindex="-1" role="dialog"
                                aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header text-center">
                                            <h4 class="modal-title w-100 btn-outline-primary font-weight-bold">Server
                                                ADD</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form action="{{ route('admin.servers.add') }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="modal-body mx-3">
                                                <div class="md-form mb-5">
                                                    <input type="text" name="country_code" class="form-control">
                                                    <label>Country Code</label>
                                                </div>
                                                <div class="md-form mb-5">
                                                    <input type="text" name="name" class="form-control">
                                                    <label>Name</label>
                                                </div>
                                                <div class="md-form mb-5">
                                                    <textarea name="link" class="form-control" placeholder="Enter your link here..." rows="4" cols="50"></textarea>
                                                    <label>Link</label>
                                                </div>
                                                <div class="md-form mb-5">
                                                    <label>Add Premium</label>
                                                    <select name="isPremium" class="form-control">
                                                        <option disabled>Select</option>
                                                        <option value="1">Premium</option>
                                                        <option value="0">Free</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer d-flex justify-content-center">
                                                <button type="submit" class="btn btn-primary">Add</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>


                            <div class="text-center">
                                <a href="" class="btn btn-primary btn-rounded mb-4" data-toggle="modal"
                                    data-target="#modalLoginForm">Add Server</a>
                            </div>
                        </div>
                    </div>
            </div>
            <hr>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>
                                ID
                            </th>
                            <th>
                                Country
                            </th>
                            <th>
                                Name
                            </th>
                            <th>
                                Address
                            </th>
                            <th>
                                Connections
                            </th>
                            <th>
                                Link
                            </th>
                            <th>
                                Premium
                            </th>
                            <th>
                                Registered
                            </th>
                            <th>
                                Action
                            </th>

                        </tr>
                    </thead>
                    <tbody>
                        @if (count($servers) > 0)
                        @foreach ($servers as $server)
                            <tr>
                                <td>{{ $server->id }}</td>
                                <td>
                                    <img src="{{ $server->country_flag }}" alt="{{ $server->country_code }}"
                                         style="width: 80px; height: 80px;">
                                </td>
                                <td>
                                    {{ ucwords($server->name) }}
                                </td>
                                <td>{{ $server->address }}</td>
                                <td>
                                    {{ $server->connections }}
                                </td>
                                <td>
                                   @php
                                            $words = str_word_count($server->link, 1);
                                            echo implode(' ', array_slice($words, 0, 5));
                                            if(count($words) > 20) echo '...';
                                        @endphp
                                </td>
                                <td>
                                    @if ($server->isPremium == 1)
                                        <span class="badge badge-success">Premium</span>
                                    @else
                                        <span class="badge badge-danger">Free</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $server->created_at->format('M d, Y') }}
                                </td>
                                <td>
                                    <a class="pl-3 text-primary" href="#" onclick="openEditModal({{ $server->id }}, '{{ $server->country_code }}', '{{ $server->name }}', '{{ $server->link }}', '{{ $server->isPremium }}')">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a class="pl-3 text-danger" href="#"
                                        onclick="confirmDelete({{ $server->id }})">
                                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Delete
                                    </a>

                                </td>

                            </tr>
                        @endforeach
                        @else
                        <h4 class="text-danger text-center">No Servers</h4>
                        @endif
                    </tbody>
                </table>
            </div>

            <div style="display: flex;justify-content: end;padding-top: inherit;">
                @if ($servers->lastPage() > 1)
                    <span aria-label="Page navigation example">
                        <ul class="pagination">
                            <!-- Previous Page Link -->
                            @if ($servers->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link" aria-hidden="true">&laquo;</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $servers->previousPageUrl() }}" aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>
                            @endif

                            <!-- Pagination Elements -->
                            @for ($i = 1; $i <= $servers->lastPage(); $i++)
                                <li class="page-item {{ $servers->currentPage() == $i ? 'active' : '' }}">
                                    <a class="page-link" href="{{ $servers->url($i) }}">{{ $i }}</a>
                                </li>
                            @endfor

                            <!-- Next Page Link -->
                            @if ($servers->hasMorePages())
                                <li class="page-item">
                                    <a class="page-link" href="{{ $servers->nextPageUrl() }}" aria-label="Next">
                                        <span aria-hidden="true">&raquo;</span>
                                    </a>
                                </li>
                            @else
                                <li class="page-item disabled">
                                    <span class="page-link" aria-hidden="true">&raquo;</span>
                                </li>
                            @endif
                        </ul>
                    </span>
                @endif
            </div>

        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Server</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editForm" action="{{ route('admin.servers.update', ['id' => ':id']) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="country_code">Country Code</label>
                            <input type="text" class="form-control" id="country_code" name="country_code"
                                   placeholder="Enter Country Code"
{{--                                   onchange="previewImage(this)"--}}
                            >
{{--                            <img id="imagePreview" src="" alt="Image Preview" style="max-width: 100%; max-height: 200px; margin-top: 10px; display: none;">--}}
                        </div>
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" id="name" name="name"
                                placeholder="Enter name">
                        </div>
                        <div class="form-group">
                            <label for="link">Link</label>
                            <textarea type="text" class="form-control" id="link" name="link" rows="8"
                                placeholder="Enter link">
                            </textarea>
                        </div>
                        <div class="form-group">
                            <label>Add Premium</label>
                            <select id="isPremium" name="isPremium" class="form-control">
                                <option value="1">Premium</option>
                                <option value="0">Free</option>
                            </select>
                        </div>
{{--                        <div class="form-group">--}}
{{--                            <label for="image">Image</label>--}}
{{--                            <input type="file" class="form-control" id="image" name="image" onchange="previewImage(this)">--}}
{{--                            <img id="imagePreview" src="" alt="Image Preview" style="max-width: 100%; max-height: 200px; margin-top: 10px; display: none;">--}}
{{--                        </div>--}}

                    </div>
                    <div class="modal-footer">
                       <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
@push('script')
<script>
    function openEditModal(id, country_code, name, link, isPremium) {
        $('#editModal').modal('show');
        $('#editForm').attr('action', '{{ route("admin.servers.update", ":id") }}'.replace(':id', id));
        $('#country_code').val(country_code);
        $('#name').val(name);
        $('#link').val(link);
        $('#isPremium').val(isPremium);

        if (country_code) {
            var baseUrl = '{{ url('/') }}'; // Get the base URL
            var imageUrl = baseUrl + '/images/countries' + country_code + '.png'; // Prepend the base URL to the image URL
            $('#imagePreview').attr('src', imageUrl).show(); // Show image preview
        } else {
            $('#imagePreview').attr('src', '').hide(); // Hide image preview if no image
        }
    }

    function previewImage(input) {
        var file = input.files[0];
        if (file) {
            var imageUrl = URL.createObjectURL(file);
            $('#imagePreview').attr('src', imageUrl).show();
        } else {
            $('#imagePreview').attr('src', '').hide();
        }
    }
</script>


    <script>
        function confirmDelete(userId) {
            var result = confirm("Are you sure you want to delete this user?");
            if (result) {
                window.location.href = "{{ route('admin.servers.delete', ['id' => ':userId']) }}".replace(':userId',
                    userId);
            } else {
                document.getElementById('cancelMessage').style.display = 'block';
                setTimeout(function() {
                    document.getElementById('cancelMessage').style.display = 'none';
                }, 3000);
            }
        }
    </script>
@endpush
@push('style')
    <style>
        .btn {

            border-radius: 25px;

        }

        .new {
            font-size: 12px;
        }

        .card {

            padding: 20px;
            border: none;


        }


        .active {

            background: #f6f7fb !important;
            border-color: #f6f7fb !important;
            color: #000 !important;
            font-size: 12px;

        }

        .inputs {

            position: relative;

        }

        .form-control {
            text-indent: 15px;
            border: none;
            height: 45px;
            border-radius: 0px;
            border-bottom: 1px solid #eee;
        }

        .form-control:focus {
            color: #495057;
            background-color: #fff;
            border-color: #eee;
            outline: 0;
            box-shadow: none;
            border-bottom: 1px solid blue;
        }


        .form-control:focus {
            color: blue;
        }

        .inputs i {

            position: absolute;
            top: 14px;
            left: 4px;
            color: #b8b9bc;
        }
    </style>
@endpush
