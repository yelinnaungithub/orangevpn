@extends('layouts.app')
@section('title')
Settings
@endsection
@section('content')
    <div class="p-5 row">
        <h3><span>System Settings</span></h3>
        @if (session('update'))
            <div class="alert alert-primary">
                {{ session('update') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        <div class="">
            <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="form-group col-md-4">
                        @php
                            $app_version = \App\Models\AppSetting::where('key', 'app_version')->value('value');
                        @endphp

                        <label for="app_version">App Version</label>
                        <input type="text" name="app_version" class="form-control"
                            value="{{ $app_version }}">
                    </div>
                    <div class="form-group col-md-4">
                        @php
                            $status = \App\Models\AppSetting::where('key', 'status')->value('value');
                        @endphp

                        <label for="status">App Status</label>
                        <select name="status" class="form-control">
                            <option value="1" {{ $status == 1 ? 'selected' : '' }}>Enabled</option>
                            <option value="0" {{ $status == 0 ? 'selected' : '' }}>Disabled</option>
                        </select>
                    </div>
                    <div class="form-group col-md-4">
                        @php
                            $free_premium = \App\Models\AppSetting::where('key', 'free_premium')->value('value');
                        @endphp

                        <label for="free_premium">Free or Premium</label>
                        <select name="free_premium" class="form-control">
                            <option value="premium" {{ $free_premium == 'premium' ? 'selected' : '' }}>Premium</option>
                            <option value="free" {{ $free_premium == 'free' ? 'selected' : '' }}>Free</option>
                            <option value="both" {{ $free_premium == 'both' ? 'selected' : '' }}>Both</option>
                        </select>
                    </div>
                    <div class="form-group col-md-4">
                        @php
                            $ikev2_status = \App\Models\AppSetting::where('key', 'ikev2_status')->value('value');
                        @endphp

                        <label for="ikev2_status">Ikev2 Status</label>
                        <select name="ikev2_status" class="form-control">
                            <option value="1" {{ $ikev2_status == 1 ? 'selected' : '' }}>Enabled</option>
                            <option value="0" {{ $ikev2_status == 0 ? 'selected' : '' }}>Disabled</option>
                        </select>
                    </div>
                    <div class="form-group col-md-4">
                        @php
                            $openvpn_status = \App\Models\AppSetting::where('key', 'openvpn_status')->value('value');
                        @endphp

                        <label for="openvpn_status">OpenVPN Status</label>
                        <select name="openvpn_status" class="form-control">
                            <option value="1" {{ $openvpn_status == 1 ? 'selected' : '' }}>Enabled</option>
                            <option value="0" {{ $openvpn_status == 0 ? 'selected' : '' }}>Disabled</option>
                        </select>
                    </div>
                    <div class="form-group col-md-4">
                        @php
                            $sstp_status = \App\Models\AppSetting::where('key', 'sstp_status')->value('value');
                        @endphp

                        <label for="sstp_status">SSTP Status</label>
                        <select name="sstp_status" class="form-control">
                            <option value="1" {{ $sstp_status == 1 ? 'selected' : '' }}>Enabled</option>
                            <option value="0" {{ $sstp_status == 0 ? 'selected' : '' }}>Disabled</option>
                        </select>
                    </div>
                    <div class="form-group col-md-4">
                        @php
                            $v2ray_status = \App\Models\AppSetting::where('key', 'v2ray_status')->value('value');
                        @endphp

                        <label for="v2ray_status">V2ray Status</label>
                        <select name="v2ray_status" class="form-control">
                            <option value="1" {{ $v2ray_status == 1 ? 'selected' : '' }}>Enabled</option>
                            <option value="0" {{ $v2ray_status == 0 ? 'selected' : '' }}>Disabled</option>
                        </select>
                    </div>
                    <div class="form-group col-md-4">
                        @php
                            $wireguard_status = \App\Models\AppSetting::where('key', 'wireguard_status')->value('value');
                        @endphp

                        <label for="wireguard_status">Wireguard Status</label>
                        <select name="wireguard_status" class="form-control">
                            <option value="1" {{ $wireguard_status == 1 ? 'selected' : '' }}>Enabled</option>
                            <option value="0" {{ $wireguard_status == 0 ? 'selected' : '' }}>Disabled</option>
                        </select>
                    </div>
                    {{-- @php
                        $envSettings = \App\CPU\Helpers::getEnvCredentials();
                    @endphp
                    
                    @foreach ($envSettings as $key => $value)
                        <div class="form-group col-md-4">
                            <label for="paginate">{{ str_replace('_', ' ', $key) }}</label>
                            <input type="text" name="{{ $key }}" class="form-control"
                                value="{{ $value }}">
                        </div>
                    @endforeach --}}
                    <div class="form-group col-md-4">
                        <label for="paginate">Paginate</label>
                        <input type="number" name="paginate" class="form-control"
                            value="{{ App\CPU\Helpers::getPaginateSetting() }}">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="app_logo">App Logo</label>
                        <input type="file" name="app_logo" class="form-control">
                        <img src="{{ App\CPU\Helpers::getAppLogoSetting() }}" class="m-5" alt="App Logo" height="70"
                            width="auto">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="short_logo">Short Logo</label>
                        <input type="file" name="short_logo" class="form-control">
                        <img src="{{ App\CPU\Helpers::getShortLogoSetting() }}" class="m-5" alt="Short Logo"
                            height="70" width="auto">
                    </div>
                    
                    
                </div>
                <button type="submit" class="btn btn-primary edit-profile">
                    <i class="fa fa-pencil-square fa-lg"></i> Update
                </button>
            </form>
        </div>
    </div>
@endsection
