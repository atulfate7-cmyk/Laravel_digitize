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
                    <h4>Add</h4>
                </div>
                <div class="card-body">

                    <form action="{{ route('dashboard.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="">Full Name</label>
                            <input type="text" name="name" class="form-control">
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Business Name</label>
                            <input type="text" name="busi_name" class="form-control">
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Email</label>
                            <input type="text" name="email" class="form-control">
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Phone</label>
                            <input type="text" name="phone" class="form-control">
                        </div>
                        <div class="form-group mb-3">
                            <label>Upload Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>
                        <div class="form-group mb-3">
                            <textarea name="message" class="form-control" rows="3">Message</textarea>
                        </div>
                        <div class="form-group mb-3">
                            <button type="submit" class="btn btn-primary">Save</button>

                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Carousel End -->
@endsection
