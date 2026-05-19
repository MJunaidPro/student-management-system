@extends('admin.sidebar')
@section('index')

<div class="container mt-5 d-flex justify-content-center">

    <div class="card shadow-lg p-4" style="width: 100%; max-width: 900px;">

        <h3 class="text-center text-dark mb-4">Add Teacher Record</h3>

        @if (session('success'))
            <div class="alert alert-success text-dark">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('teachersubmit') }}" method="POST">
            @csrf

            <div class="row flex-nowrap">

                <!-- Name -->
                <div class="col-6">
                    <input type="text"
                           name="name"
                           class="form-control"
                           placeholder="Enter Teacher Name">
                    @error('name')
                        <p>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Age -->
                <div class="col-6">
                    <input type="number"
                           name="age"
                           class="form-control"
                           placeholder="Enter Teacher Age">
                    @error('age')
                        <p>{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="row flex-nowrap mt-5">

                <!-- Qualification -->
                <div class="col-6">
                    <select class="form-control" name="qualification">
                        <option selected disabled>---Select Qualification ----</option>
                        <option value="cs">CS</option>
                        <option value="bba">BBA</option>
                        <option value="developer">Developer</option>
                        <option value="designer">Designer</option>
                    </select>
                    @error('qualification')
                        <p>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Course -->
                <div class="col-6">
                <select name="course_id" class="form-control">
                    @foreach ($course as $data )
                        <option value="{{ $data->id }}">{{ $data->name }}</option>


                    @endforeach

                </select>
                    @error('course_id')
                        <p>{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- Button -->
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-dark px-4">
                    Add Teacher
                </button>
            </div>

        </form>

    </div>

</div>

@endsection
