@extends('front.layouts.app')

@section('content')
<section class="contrainer">
    <div class="col-md-12 text-center py-5">
        @if (Session::has('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif
    </div>
</section>
@endsection