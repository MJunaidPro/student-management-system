@extends('admin.sidebar')


@section('index')


<div class="container mt-5 d-flex justify-content-center">

    <div class="card shadow-lg p-4" style="width: 100%; max-width: 900px;">

        <h3 class="text-center text-dark mb-4">Insert Course</h3>

        <form action="{{ route('addcourse') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row flex-nowrap">

                <!-- Name -->
                <div class="col-6">
                    <input type="text"
                           name="name"
                           class="form-control"
                           placeholder="Enter Name">
                           @error('name')
                           <p style="color:red">{{ $message }}</p>

                           @enderror
                </div>

                <!-- Admission -->


                <!-- Amount -->
                <div class="col-6">
                    <input type="number"
                           name="amount"
                           class="form-control"
                           placeholder="Enter Amount">
                            @error('amount')
                           <p style="color:red">{{ $message }}</p>

                           @enderror
                </div>

            </div>

            <div class="row flex-nowrap mt-5">

                <!-- Name -->
                <div class="col-6">
                    <textarea placeholder="Description" name="desc" class="form-control"></textarea>
                     @error('desc')
                           <p style="color:red">{{ $message }}</p>

                           @enderror
                </div>

                <!-- Admission -->


                <!-- Amount -->
                <div class="col-6">
                    <input type="file"
                           name="picture"
                           class="form-control"
                           >
                            @error('picture')
                           <p style="color:red">{{ $message }}</p>

                           @enderror
                </div>

            </div>

            <!-- Button -->
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-dark px-4">
                    Insert
                </button>
            </div>

        </form>

    </div>

</div>

@endsection
