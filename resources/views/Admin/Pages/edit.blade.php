@extends('Frontend.Layouts.main')

@section('content')
    @if (session('status'))
        <script>
            alert("{{ session('status') }}");
        </script>
    @endif


    <!-- Carousel Start -->
   <div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            {{-- @if (session('status'))
                <h6 class="alert alert-success">{{ session('status') }}</h6>
            @endif --}}

            <div class="card">
                <div class="card-header">
                    <h4>Edit</h4>
                </div>
                <div class="card-body">

                    <form action="{{ route('dashboard.update', $dashboard->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                         @method('PUT')

                        <div class="form-group mb-3">
                            <label for="">Full Name</label>
                            <input type="text" name="name" value="{{ $dashboard->name }}" class="form-control">
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Business Name</label>
                            <input type="text" name="busi_name" value="{{ $dashboard->busi_name }}" class="form-control">
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Email</label>
                            <input type="text" name="email" value="{{ $dashboard->email }}" class="form-control">
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Phone</label>
                            <input type="text" name="phone" value="{{ $dashboard->phone }}" class="form-control">
                        </div>
                        <div class="form-group mb-3">
                            <label>Upload Image</label>
                            <input type="file" name="image" class="form-control">
                            @if($dashboard->image)
                                <img src="{{ asset('uploads/'.$dashboard->image) }}" width="120" height="90px">
                            @endif
                        </div>
                        <div class="form-group mb-3">
                            <textarea name="message" rows="3" class="form-control">{{ $dashboard->message }}</textarea>
                        </div>
                        <div class="form-group mb-3">
                            <button type="submit" class="btn btn-primary">Update</button>

                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Carousel End -->
@endsection
