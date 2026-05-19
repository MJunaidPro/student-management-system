@extends('admin.sidebar')

@section('index')

<div class="container mt-5">

    <div class="card shadow-lg border-0">

        <div class="card-body p-5">

            <h2 class="mb-4 text-center">
                Student Admission Form
            </h2>

            @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

            @endif

            <form
                action="{{ route('storestudent') }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf

                <div class="row">

                    <!-- Student Name -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Student Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            required
                        >

                    </div>

                    <!-- Father Name -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Father Name
                        </label>

                        <input
                            type="text"
                            name="father_name"
                            class="form-control"
                        >

                    </div>

                    <!-- Email -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            required
                        >

                    </div>

                    <!-- Password -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            required
                        >

                    </div>

                    <!-- Student Phone -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Student Contact Number
                        </label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                        >

                    </div>

                    <!-- Father Phone -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Father Contact Number
                        </label>

                        <input
                            type="text"
                            name="father_phone"
                            class="form-control"
                        >

                    </div>

                    <!-- Student CNIC -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Student CNIC / B-Form
                        </label>

                        <input
                            type="text"
                            name="cnic"
                            class="form-control"
                        >

                    </div>

                    <!-- Father CNIC -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Father CNIC
                        </label>

                        <input
                            type="text"
                            name="father_cnic"
                            class="form-control"
                        >

                    </div>

                    <!-- DOB -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Date Of Birth
                        </label>

                        <input
                            type="date"
                            name="date_of_birth"
                            class="form-control"
                        >

                    </div>

                    <!-- Joining Date -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Joining Date
                        </label>

                        <input
                            type="date"
                            name="joining_date"
                            class="form-control"
                        >

                    </div>

                    <!-- Gender -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Gender
                        </label>

                        <select
                            name="gender"
                            class="form-control"
                        >

                            <option value="">
                                Select Gender
                            </option>

                            <option value="Male">
                                Male
                            </option>

                            <option value="Female">
                                Female
                            </option>

                        </select>

                    </div>

                    <!-- Occupation -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Father Occupation
                        </label>

                        <input
                            type="text"
                            name="occupation"
                            class="form-control"
                        >

                    </div>

                    <!-- Class -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Select Class / Course
                        </label>

                        <select
                            name="class_id"
                            class="form-control"
                            required
                        >

                            <option value="">
                                Select Class
                            </option>

                            @foreach($classes as $class)

                                <option value="{{ $class->id }}">

                                    {{ $class->name }}
                ({{ $class->type }})
                                    -


            </option>

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- Previous School -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Previous School / Institute
                        </label>

                        <input
                            type="text"
                            name="previous_school"
                            class="form-control"
                        >

                    </div>

                    <!-- Last Qualification -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Last Qualification
                        </label>

                        <input
                            type="text"
                            name="last_qualification"
                            class="form-control"
                        >

                    </div>

                    <!-- Admission Fee -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Admission Fee
                        </label>

                        <input
                            type="text"
                            name="admission_fee"
                            class="form-control"
                        >

                    </div>

                    <!-- Monthly Fee -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Monthly Fee
                        </label>

                        <input
                            type="text"
                            name="monthly_fee"
                            class="form-control"
                        >

                    </div>

                    <!-- Address -->

                    <div class="col-md-12 mb-3">

                        <label class="form-label">
                            Address
                        </label>

                        <textarea
                            name="address"
                            class="form-control"
                            rows="4"
                        ></textarea>

                    </div>

                    <!-- Student Image -->

                    <div class="col-md-12 mb-4">

                        <label class="form-label">
                            Student Image
                        </label>

                        <input
                            type="file"
                            name="image"
                            class="form-control"
                        >

                    </div>

                </div>

                <div class="text-center">

                    <button
                        type="submit"
                        class="btn btn-primary px-5"
                    >

                        Add Student

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection