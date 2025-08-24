@extends('layouts.app')
@section('title')
Dashboard
@endsection
@section('content')
    <style>
        :root {
            --animate-duration: 2800ms;
            --animate-delay: 0.9s;
        }
    </style>
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin">
                <div class="row">
                    <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                        <h3 class="font-weight-bold">Welcome {{ auth('admins')->user()->name }}</h3>
                        <h6 class="font-weight-normal mb-0">All systems are running smoothly!</h6>
                    </div>
                    <div class="col-12 col-xl-4">
                        <div class="justify-content-end d-flex">
                            <div class="dropdown flex-md-grow-1 flex-xl-grow-0">
                                <p class="btn btn-sm btn-light bg-white" id="currentDate">
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            @php
             $v2ray_status = \App\Models\AppSetting::where('key', 'v2ray_status')->value('value');
            @endphp
            @if($v2ray_status == 1)
             <div class="col-md-4 mt-4">
                 <div class="card">
                     <div class="card-body">
                        <p>V2ray Servers</p>
                        <p>{{$counts['totalV2rayServers']}}</p>
                     </div>
                 </div>   
             </div>
             @endif
             @php
             $openvpn_status = \App\Models\AppSetting::where('key', 'openvpn_status')->value('value');
             @endphp
             @if($openvpn_status == 1)
             <div class="col-md-4 mt-4">
                <div class="card">
                    <div class="card-body">
                       <p>Openvpn Servers</p>
                       <p>{{$counts['openVpnServers']}}</p>
                    </div>
                </div>   
            </div>
            @endif
            @php
                $wireguard_status = \App\Models\AppSetting::where('key', 'wireguard_status')->value('value');
            @endphp
            @if($wireguard_status == 1)
            <div class="col-md-4 mt-4">
                <div class="card">
                    <div class="card-body">
                       <p>Wireguard Servers</p>
                       <p>{{$counts['wireguardServers']}}</p>
                    </div>
                </div>   
            </div>
            @endif
            @php
                $ikev2_status = \App\Models\AppSetting::where('key', 'ikev2_status')->value('value');
            @endphp
            @if($ikev2_status == 1)
            <div class="col-md-4 mt-4">
                <div class="card">
                    <div class="card-body">
                       <p>Ikev Servers</p>
                       <p>{{$counts['ikev2Servers']}}</p>
                    </div>
                </div>   
            </div>
            @endif
            @php
                $sstp_status = \App\Models\AppSetting::where('key', 'sstp_status')->value('value');
            @endphp
            @if($sstp_status == 1)
            <div class="col-md-4 mt-4">
                <div class="card">
                    <div class="card-body">
                       <p>SStp Servers</p>
                       <p>{{$counts['sstpServers']}}</p>
                    </div>
                </div>   
            </div>
            @endif
            <div class="col-md-4 mt-4">
                <div class="card">
                    <div class="card-body">
                       <p>Users</p>
                       <p>{{$counts['users']}}</p>
                    </div>
                </div>   
            </div>
            <div class="col-md-4 mt-4">
                <div class="card">
                    <div class="card-body">
                       <p>Subscription</p>
                       <p>{{$counts['subscriptions']}}</p>
                    </div>
                </div>   
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- Your custom script -->
    <script>
        function animateCount(id, endValue, duration) {
            var element = document.getElementById(id);
            var startValue = 0;
            var startTime;

            function updateCount(timestamp) {
                if (!startTime) startTime = timestamp;

                var progress = timestamp - startTime;
                var percentage = Math.min(progress / duration, 1);

                element.textContent = Math.floor(startValue + percentage * (endValue - startValue));

                if (percentage < 1) {
                    requestAnimationFrame(updateCount);
                }
            }

            requestAnimationFrame(updateCount);
        }

        document.addEventListener('DOMContentLoaded', function() {
            // animateCount('totalUsersCount', {{ $counts['users'] }}, 5000); // 2000 milliseconds duration
            // animateCount('registeredUsersPercentage', {{ $counts['registeredUsersPercentage'] }}, 5000);
            // animateCount('registeredUsersCount', {{ $counts['registeredUsersCount'] }}, 5000);
            // animateCount('activeUsersCount', {{ $counts['activeUsers'] }}, 5000);
            // animateCount('activeUsers1hrPercentage', {{ $counts['activeUsers1hrPercentage'] }}, 5000);
            // animateCount('activeUsers1hrCount', {{ $counts['activeUsers1hrCount'] }}, 5000);
            animateCount('serversCount', {{ $counts['serversCount'] }},
                5000); // 2000 milliseconds duration

            animateCount('serversadded', {{ $counts['serversadded'] }}, 5000);
            animateCount('serversaddedLast1HourCount', {{ $counts['serversaddedLast1HourCount'] }}, 5000);

            // Get and display the current date
            var currentDateElement = document.getElementById('currentDate');
            var currentDate = new Date().toLocaleDateString('en-US', {
                day: 'numeric',
                month: 'short',
                year: 'numeric'
            });
            currentDateElement.innerHTML = 'Today (' + currentDate + ')';


        });
    </script>
@endpush
