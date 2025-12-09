@extends('Frontend.Layouts.main')

@section('content')
    @if (session('status'))
        <script>
            alert("{{ session('status') }}");
        </script>
    @endif

    <div class="container">
        <h2>Contact Records</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="" class="btn btn-success mb-3">Add New</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Business</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Message</th>
                    <th>Action</th>
                </tr>
            </thead>

            {{-- <tbody>
                @foreach ($contacts as $c)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $c->name }}</td>
                    <td>{{ $c->busi_name }}</td>
                    <td>{{ $c->email }}</td>
                    <td>{{ $c->phone }}</td>
                    <td>{{ $c->message }}</td>
                    <td>
                        <a href="" class="btn btn-warning btn-sm">Edit</a>

                        <form action="" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete?')" >Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody> --}}

        </table>
    </div>
@endsection
