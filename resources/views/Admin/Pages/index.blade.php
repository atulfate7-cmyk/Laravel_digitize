  @extends('Admin.Layout.main')

  @section('content')
      <main id="main" class="main">

          <div class="pagetitle">
              <h1>Dashboard</h1>
              <nav>
                  <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                      <li class="breadcrumb-item active">Dashboard</li>
                  </ol>
              </nav>
          </div><!-- End Page Title -->


    @if (session('status'))
        <script>
            alert("{{ session('status') }}");
        </script>
    @endif

    <div class="container">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('contacts.create') }}" class="btn btn-success mb-3">Add New</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Business</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Image</th>
                    <th>Message</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                 <?php $i=1?>
                @foreach ($contacts as $data)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $data->name }}</td>
                    <td>{{ $data->busi_name }}</td>
                    <td>{{ $data->email }}</td>
                    <td>{{ $data->phone }}</td>
                    <td>
                        <img src="{{ asset('uploads/'. $data->image) }}" width="70px" height="70px" >
                    </td>
                    <td>{{ Str::limit($data->message, 10, '...') }}</td>
                    <td>
                        <a href="{{ route('dashboard.edit', $data->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('dashboard.destroy', $data->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete?')" >Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>

      </main><!-- End #main -->
  @endsection
