@extends('layouts.app')
@section('title')
Admob
@endsection
@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="">

                <h4 class="card-title">Admob</h4>
                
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
                            
                        </div>
                        <div class="col-md-4">
                            <div class="modal fade" id="modalLoginForm" tabindex="-1" role="dialog"
                                aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header text-center">
                                            <h4 class="modal-title w-100 btn-outline-primary font-weight-bold">Admob
                                                ADD</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form action="{{ route('admin.admob.add') }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="modal-body mx-3">
                                            <div class="md-form mb-5">
                                                    <label>Admob Status</label>
                                                    <select name="status" class="form-control">
                                                        <option disabled>Select</option>
                                                        <option value="1">True</option>
                                                        <option value="0">False</option>
                                                    </select>
                                                </div>
                                                <div class="md-form mb-5">
                                                     <label>Banner Ads ID</label>
                                                    <input type="text" name="banner_ads_id" class="form-control">
                                                   
                                                </div>
                                                <div class="md-form mb-5">
                                                    <label>Interstistial Ads ID</label>
                                                    <input type="text" name="interstistial_ads_id" class="form-control">
                                                    
                                                </div>
                                                <div class="md-form mb-5">
                                                    <label>Rewarded Ads ID</label>
                                                    <input type="text" name="rewarded_app_id" class="form-control">
                                                    
                                                </div>
                                            </div>
                                            <div class="modal-footer d-flex justify-content-center">
                                                <button type="submit" class="btn btn-primary">Add</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>


                            @if($servers->isEmpty())
                            <div class="text-center">
                                <a href="" class="btn btn-primary btn-rounded mb-4" data-toggle="modal"
                                    data-target="#modalLoginForm">Add</a>
                            </div>
                           @endif 
                        </div>
                    </div>
            </div>
            <hr>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>
                                Banner Ads ID
                            </th>
                            <th>
                                Interstistial Ads ID
                            </th>
                            <th>
                                Rewarded Ads ID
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
                        
                              
                                <td>
                                    {{ \Illuminate\Support\Str::limit($server->banner_ads_id, 10, '...') }}
                                </td>
                                <td>
                                    {{ \Illuminate\Support\Str::limit($server->interstistial_ads_id, 10, '...') }}
                                 </td>
                                <td>
                                    {{ \Illuminate\Support\Str::limit($server->rewarded_app_id, 10, '...') }}
                                </td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input type="checkbox"
                                               class="form-check-input status-toggle-n"
                                               data-id="{{ $server->id }}"
                                               {{ $server->status == 1 ? 'checked' : '' }}>
                                    </div>
                                </td>                                
                                <td>
                                    <a class="pl-3 text-primary" href="#" onclick="openEditModal({{ $server->id }}, '{{ $server->status }}', '{{ $server->banner_ads_id }}', '{{ $server->interstistial_ads_id }}', '{{ $server->rewarded_app_id }}')">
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
                        <h4 class="text-danger text-center">No Admob</h4>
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
                    <h5 class="modal-title" id="editModalLabel">Edit Ads ID</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editForm" action="{{ route('admin.admob.update', ['id' => ':id']) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Admob Status</label>
                            <select id="status" name="status" class="form-control">
                                <option value="1">True</option>
                                <option value="0">False</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="name">Banner Ads ID</label>
                            <input type="text" class="form-control" id="banner_ads_id" name="banner_ads_id"
                                placeholder="Enter Banner Ads ID">
                        </div>
                        <div class="form-group">
                            <label for="name">Interstistial Ads ID</label>
                            <input type="text" class="form-control" id="interstistial_ads_id" name="interstistial_ads_id"
                                placeholder="Interstistial Ads ID">
                        </div>
                        <div class="form-group">
                            <label for="name">Rewarded Ads ID</label>
                            <input type="text" class="form-control" id="rewarded_app_id" name="rewarded_app_id"
                                placeholder="Rewarded Ads ID">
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
    function openEditModal(id, status, banner_ads_id, interstistial_ads_id, rewarded_app_id) {
        $('#editModal').modal('show');
        $('#editForm').attr('action', '{{ route("admin.admob.update", ":id") }}'.replace(':id', id));
        $('#status').val(status);
        $('#banner_ads_id').val(banner_ads_id);
        $('#interstistial_ads_id').val(interstistial_ads_id);
        $('#rewarded_app_id').val(rewarded_app_id);
    }
</script>


    <script>
        function confirmDelete(userId) {
            var result = confirm("Are you sure you want to delete this user?");
            if (result) {
                window.location.href = "{{ route('admin.admob.delete', ['id' => ':userId']) }}".replace(':userId',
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
                    url: '{{ route("admin.admob.status", ":id") }}'.replace(':id', serverId),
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
