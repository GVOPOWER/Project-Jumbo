{{--
    home.blade.php - Dashboard pagina voor ingelogde gebruikers

    @author  Gio, Abdul
    @date    2025-01-26
--}}
@extends('layouts.app')

@section('content')
{{-- Dashboard container --}}
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    {{-- Toon statusmelding als die er is --}}
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{ __('You are logged in!') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
