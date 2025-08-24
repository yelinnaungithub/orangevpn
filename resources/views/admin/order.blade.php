@extends('layouts.app')
@section('title')
All Subscriptions
@endsection
@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="">

                <h4 class="card-title">All Subscriptions</h4>
                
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
                                        value="{{ request('search') }}" placeholder="Search by Name, Email, Pakage Name, Price">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-primary btn-md" type="submit"><i
                                                class="fa fa-search"></i></button>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
            </div>
            <hr>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>
                                Name
                            </th>
                            <th>
                                Email
                            </th>
                            <th>
                                Pakage Name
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
                                Action
                            </th>
            
                        </tr>
                    </thead>
                    <tbody>
                    @if (count($orders) > 0)
                        @foreach ($orders as $order)
                            <tr>
                                <td>
                                    {{ $order->name }}
                                </td>
                                <td>
                                    {{ $order->email }}
                                </td>
                                <td>
                                    {{ $order->pakage_name }}
                                </td>
                                <td>
                                    {{ $order->price }}
                                </td>
                                <td>
                                    {{ $order->validity }}
                                </td>
                                <td>
                                    {{ $order->created_at->format('M d, Y') }}
                                </td>
                                <td>
                                    {{ $order->expired_date ? \Carbon\Carbon::parse($order->expired_date)->format('M d, Y') : 'None' }}
                                </td>
                                <td>
                                    @php
                                        $daysLeft = \Carbon\Carbon::now()->diffInDays($order->expired_date, false);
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
                                    <a class="pl-3 text-primary" href="#" onclick="openEditModal({{ $order->id }}, '{{ $order->name }}', '{{ $order->email }}', '{{ $order->pakage_name }}', '{{ $order->price }}', '{{ $order->validity }}')">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a class="pl-3 text-danger" href="{{route('admin.orders.cancel', $order->id)}}">
                                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Cancel Subscription
                                    </a>
                                    
                                </td>
            
                            </tr>
                        @endforeach
                    @else
                    <h4 class="text-danger text-center">No Subscription</h4>
                    <hr>
        
                    @endif    
                    </tbody>
                </table>
            </div>

           <div style="display: flex;justify-content: end;padding-top: inherit;">
                @if ($orders->lastPage() > 1)
                    <span aria-label="Page navigation example">
                        <ul class="pagination">
                            <!-- Previous Page Link -->
                            @if ($orders->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link" aria-hidden="true">&laquo;</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $orders->previousPageUrl() }}" aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>
                            @endif

                            <!-- Pagination Elements -->
                            @for ($i = 1; $i <= $orders->lastPage(); $i++)
                                <li class="page-item {{ $orders->currentPage() == $i ? 'active' : '' }}">
                                    <a class="page-link" href="{{ $orders->url($i) }}">{{ $i }}</a>
                                </li>
                            @endfor

                            <!-- Next Page Link -->
                            @if ($orders->hasMorePages())
                                <li class="page-item">
                                    <a class="page-link" href="{{ $orders->nextPageUrl() }}" aria-label="Next">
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
                         placeholder="Enter name" readonly>
                 </div>
                 <div class="form-group">
                    <label for="name">Email</label>
                     <input type="email" class="form-control" id="email" name="email"
                         placeholder="Enter email" readonly>
                 </div>   
                 <div class="form-group">
                     <label for="pakage_name">Pakage Name</label>
                     <input type="text" class="form-control" id="pakage_name" name="pakage_name"
                         placeholder="Enter pakage name">
                 </div>
                 <div class="form-group">
                     <label for="price">Price</label>
                     <input type="text" class="form-control" id="price" name="price"
                         placeholder="Enter price">
                 </div>
                 <div class="form-group">
                     <label for="validity">Validity</label>
                     <input type="text" class="form-control" id="validity" name="validity"
                         placeholder="Enter validity">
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
    <script>
        function openEditModal(id, name, email, pakage_name, price, validity) {
            $('#editModal').modal('show');
            $('#editForm').attr('action', '{{ route("admin.orders.update", ":id") }}'.replace(':id', id));
            $('#name').val(name);
            $('#email').val(email);
            $('#pakage_name').val(pakage_name);
            $('#price').val(price);
            $('#validity').val(validity);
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
