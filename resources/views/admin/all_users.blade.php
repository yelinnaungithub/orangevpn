@extends('layouts.app')
@section('title')
All Users
@endsection
@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="">
                <h4 class="card-title">All Users</h4>
                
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
                            <div class="modal fade" id="modalRegisterForm" tabindex="-1" role="dialog"
                                aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header text-center">
                                            <h4 class="modal-title w-100 btn-outline-primary font-weight-bold">User
                                                ADD</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form action="{{ route('admin.user.add') }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="modal-body mx-3">
                                                <div class="md-form mb-5">
                                                    <label>Name</label>
                                                    <input type="text" name="name" class="form-control">
                                                </div>
                                                <div class="md-form mb-5">
                                                     <label>Email</label>
                                                    <input type="email" name="email" class="form-control">
                                                </div>
                                                <div class="md-form mb-5">
                                                    <label>Password</label>
                                                    <input type="password" name="password" class="form-control">
                                                </div>
                                                <div class="md-form mb-5">
                                                    <label>Device</label>
                                                    <input type="number" name="device" min="1" class="form-control">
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
                                    data-target="#modalRegisterForm">Add User</a>
                            </div>
                        </div>
                    </div>
            </div>
            <hr>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr class="text-center">
                            <th>
                                Name
                            </th>
                            <th>
                                Email
                            </th>
                            <th>
                                Premium
                            </th>
                            <th>
                                Price
                            </th>
                            <th>
                                Validity
                            </th>
                            <th>
                               Start Date
                            </th>
                            <th>Expired Date</th>
                            <th>
                                Left Day    
                            </th>
                            <th>
                                Join Date
                            </th>
                            <th>
                                Device
                            </th>
                            <th>
                                Action
                            </th>
            
                        </tr>
                    </thead>
                    <tbody>
                        @if (count($users) > 0)
                        @foreach ($users as $user)
                            <tr class="text-center">
                                <td>
                                    {{ $user->name }}
                                </td>
                                <td>
                                    {{ $user->email }}
                                </td>
                                <td>
                                    @if ($user->isPremium == 1)
                                        <span class="badge badge-success">Premium</span>
                                    @else
                                        <span class="badge badge-danger">Free</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $user->price }}
                                </td>
                                <td>
                                    {{ $user->validity ? $user->validity : 'None' }}
                                </td>
                                <td>
                                    {{ $user->start_date ? \Carbon\Carbon::parse($user->start_date)->format('M d, Y') : 'None' }}
                                </td>
                                <td>
                                    {{ $user->expired_date ? \Carbon\Carbon::parse($user->expired_date)->format('M d, Y') : 'None' }}
                                </td>
                                <td>
                                    @php
                                        $daysLeft = \Carbon\Carbon::now()->diffInDays($user->expired_date, false);
                                    @endphp
                                
                                    @if ($daysLeft > 0)
                                        {{ $daysLeft }} day{{ $daysLeft > 1 ? 's' : '' }} left
                                    @elseif ($daysLeft === 0)
                                        None
                                    @elseif ($daysLeft < 0)
                                       None
                                    @else
                                        Expired {{ abs($daysLeft) }} day{{ abs($daysLeft) > 1 ? 's' : '' }} ago
                                    @endif
                                </td>
                                <td>
                                    {{ $user->created_at->format('M d, Y') }}
                                </td>  
                                <td>
                                    {{ $user->device ?? '0' }}
                                </td>
                                <td>
                                    <a class="pl-3 text-primary" href="#" onclick="openOrderModal({{ $user->id }}, '{{ $user->isPremium }}', '{{ $user->pakage_name }}','{{ $user->price }}', '{{ $user->validity }}')">
                                        <i class="fas fa-edit"></i> Premium/Free
                                    </a>
                                    <a class="pl-3 text-primary" href="#" onclick="openEditModal({{ $user->id }}, '{{ $user->name }}', '{{ $user->email }}', '{{$user->password}}','{{ $user->admin_password }}', '{{ $user->device }}')">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form id="deleteForm" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    <a class="pl-3 text-danger" href="#" onclick="confirmDelete({{ $user->id }})">
                                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        @else
                        <h4 class="text-danger text-center">No Users</h4>
                        <hr>
                        @endif
                    </tbody>
                </table>
            </div>

           <div style="display: flex;justify-content: end;padding-top: inherit;">
                @if ($users->lastPage() > 1)
                    <span aria-label="Page navigation example">
                        <ul class="pagination">
                            <!-- Previous Page Link -->
                            @if ($users->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link" aria-hidden="true">&laquo;</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $users->previousPageUrl() }}" aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>
                            @endif

                            <!-- Pagination Elements -->
                            @for ($i = 1; $i <= $users->lastPage(); $i++)
                                <li class="page-item {{ $users->currentPage() == $i ? 'active' : '' }}">
                                    <a class="page-link" href="{{ $users->url($i) }}">{{ $i }}</a>
                                </li>
                            @endfor

                            <!-- Next Page Link -->
                            @if ($users->hasMorePages())
                                <li class="page-item">
                                    <a class="page-link" href="{{ $users->nextPageUrl() }}" aria-label="Next">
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
    <div class="modal fade" id="orderModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Server</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editUserStatus" action="{{ route('admin.users.status', ['id' => ':id']) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="isPremium">Add Premium</label>
                            <select id="isPremium" name="isPremium" class="form-control">
                                <option value="1">Premium</option>
                                <option value="0">Free</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="pakage_name">Pakage Name</label>
                            <input type="text" name="pakage_name" id="pakage_name" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="price">Price</label>
                             <input type="number" name="price" id="price" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="validity">Validity</label>
                            <input type="number" name="validity" id="validity" class="form-control">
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

      <!-- Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Server</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editUserUpdate" action="{{ route('admin.user.update', ['id' => ':id']) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" name="name" id="name" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" name="email" id="email" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="text" name="password" id="adminpassword" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="device">Device</label>
                            <input type="number" min="1" name="device" id="device" class="form-control">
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
    $(document).ready(function () {
        function toggleFields(isFree) {
            const fields = $('#pakage_name, #price, #validity');
            if (isFree) {
                fields.val('').prop('readonly', true);
            } else {
                fields.prop('readonly', false);
            }
        }

        toggleFields($('#isPremium').val() === '0'); // on page load

        $('#isPremium').on('change', function () {
            toggleFields($(this).val() === '0');
        });
    });
</script>


<script>
    function openOrderModal(id,isPremium,pakage_name,price,validity) {
        $('#orderModal').modal('show');
        $('#editUserStatus').attr('action', '{{ route("admin.users.status", ":id") }}'.replace(':id', id));
        $('#isPremium').val(isPremium);
        $('#pakage_name').val(pakage_name);
        $('#price').val(price);
        $('#validity').val(validity);
    }
</script>
<script>
    function openEditModal(id,name,email,password,adminpassword,device) {
        $('#editModal').modal('show');
        $('#editUserUpdate').attr('action', '{{ route("admin.user.update", ":id") }}'.replace(':id', id));
        $('#name').val(name);
        $('#email').val(email);
        $('#password').val(password);
        $('#adminpassword').val(adminpassword);
        $('#device').val(device);
    }
</script>
<script>
     function confirmDelete(id) {
            if (confirm("Are you sure you want to delete this word?")) {
                let form = document.getElementById("deleteForm");
                form.action = "{{ route('user.destroy', ':id') }}".replace(':id', id);
                form.submit();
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
