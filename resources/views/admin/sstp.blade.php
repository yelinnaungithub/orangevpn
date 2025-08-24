@extends('layouts.app')
@section('title')
SSTP Servers
@endsection
@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="">

                <h4 class="card-title">All SSTP Servers</h4>
                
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
                    {{-- Status Message --}}
                    <div id="statusMessage" class="alert d-none" role="alert"></div>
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
                                        <form action="{{ route('admin.sstp.add') }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="modal-body mx-3">
                                                <div class="md-form mb-5">
                                                    <label>Name</label>
                                                    <input type="text" name="name" class="form-control">
                                                </div>
                                                <div class="md-form mb-5">
                                                    <label>Country Code</label>
                                                    <input type="text" name="country_code" class="form-control">
                                                </div>
                                                <div class="md-form mb-5">
                                                    <label>Hostname</label>
                                                    <input type="text" name="hostname" class="form-control">
                                                </div>
                                                <div class="md-form mb-5">
                                                    <label>Portname</label>
                                                    <input type="text" name="portname" class="form-control">
                                                </div>
                                                <div class="md-form mb-5">
                                                    <label>Username</label>
                                                    <input type="text" name="username" class="form-control">
                                                </div>
                                                <div class="md-form mb-5">
                                                    <label>Password</label>
                                                    <input type="text" name="password" class="form-control">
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
                                Country Code
                            </th>
                            <th>
                                Name
                            </th>
                            <th>
                                Hostname
                            </th>
                            <th>
                                Portname
                            </th>
                            <th>
                                Username
                            </th>
                            <th>
                                Password
                            </th>
                            <th>
                                Premium
                            </th>
                            <th>
                                Registered
                            </th>
                            <th>
                                Status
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
                                   {{ $server->country_code }}
                                </td>
                                <td>
                                    {{ ucwords($server->name) }}
                                </td>
                                <td>
                                    {{ \Illuminate\Support\Str::limit($server->hostname, 10, '...') }}
                                </td>
                                <td>
                                    {{ $server->portname }}
                                </td>
                                <td>
                                    {{ $server->username }}
                                </td>
                                <td>
                                    {{ $server->password }}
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
                                    <div class="form-check ntest form-switch">
                                        <input type="checkbox"
                                               class="form-check-input status-toggle-n"
                                               data-id="{{ $server->id }}"
                                               {{ $server->status == 1 ? 'checked' : '' }}>
                                    </div>
                                </td>
                                <td>
                                    <a class="pl-3 text-primary" href="#" onclick="openEditModal({{ $server->id }}, '{{ $server->name }}','{{ $server->country_code }}',  '{{ $server->hostname }}', '{{ $server->portname }}', '{{ $server->username }}', '{{ $server->password }}', '{{ $server->isPremium }}')">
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
                <form id="editForm" action="{{ route('admin.sstp.update', ['id' => ':id']) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="form-group">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" id="name" name="name"
                                placeholder="Enter name">
                        </div>
                        <div class="form-group">
                            <label for="country_code">Country Code</label>
                            <input type="text" class="form-control" id="country_code" name="country_code">
                        </div>
                        <div class="form-group">
                            <label for="hostname">Hostname</label>
                            <input type="text" class="form-control" id="hostname" name="hostname"
                                placeholder="Enter hostname">
                        </div>
                        <div class="form-group">
                            <label for="portname">Portname</label>
                            <input type="text" class="form-control" id="portname" name="portname"
                                placeholder="Enter portname">
                        </div>
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" class="form-control" id="username" name="username"
                                placeholder="Enter username">
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="text" class="form-control" id="password" name="password"
                                placeholder="Enter password">
                        </div>
                        <div class="form-group">
                            <label>Add Premium</label>
                            <select id="isPremium" name="isPremium" class="form-control">
                                <option value="1">Premium</option>
                                <option value="0">Free</option>
                            </select>
                        </div>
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
    function openEditModal(id, name, country_code, hostname, portname, username, password,isPremium) {
        $('#editModal').modal('show');
        $('#editForm').attr('action', '{{ route("admin.sstp.update", ":id") }}'.replace(':id', id));
        $('#country_code').val(country_code);
        $('#name').val(name);
        $('#hostname').val(hostname);
        $('#portname').val(portname);
        $('#username').val(username);
        $('#password').val(password);
        $('#isPremium').val(isPremium);
    }
</script>


    <script>
        function confirmDelete(userId) {
            var result = confirm("Are you sure you want to delete this user?");
            if (result) {
                window.location.href = "{{ route('admin.sstp.delete', ['id' => ':userId']) }}".replace(':userId',
                    userId);
            } else {
                document.getElementById('cancelMessage').style.display = 'block';
                setTimeout(function() {
                    document.getElementById('cancelMessage').style.display = 'none';
                }, 3000);
            }
        }
    </script>
   <script>
    $(document).ready(function () {
        $('.status-toggle-n').on('change', function () {
            let serverId = $(this).data('id');
            let status = $(this).is(':checked') ? 1 : 0;

            $.ajax({
                url: '{{ route("admin.sstp.status", ":id") }}'.replace(':id', serverId),
                type: 'POST',
                data: {
                    status: status,
                    _token: '{{ csrf_token() }}'
                },
                success: function (response) {
                    $('#statusMessage')
                        .removeClass()
                        .addClass('alert alert-success')
                        .text(response.success)
                        .removeClass('d-none');

                    setTimeout(() => {
                        $('#statusMessage').fadeOut();
                    }, 3000);
                },
                error: function (xhr) {
                    let errorMsg = xhr.responseJSON?.error ?? 'Something went wrong';
                    $('#statusMessage')
                        .removeClass()
                        .addClass('alert alert-danger')
                        .text(errorMsg)
                        .removeClass('d-none');

                    setTimeout(() => {
                        $('#statusMessage').fadeOut();
                    }, 3000);
                }
            });
        });
    });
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
