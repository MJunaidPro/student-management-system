@extends('admin.sidebar')

@section('index')

<div class="container mt-4">

    <div class="card shadow border-0">

        <div class="card-body">

            <h2 class="mb-4 text-center">

                Attendance Dashboard

            </h2>

            <!-- CATEGORY BUTTONS -->

            <div class="d-flex justify-content-center gap-3 mb-4">

                <a href="/attendance/school"
                class="btn btn-primary">

                    School

                </a>

                <a href="/attendance/computer"
                class="btn btn-success">

                    Computer

                </a>

                <a href="/attendance/language"
                class="btn btn-warning">

                    Language

                </a>

            </div>

            <!-- DATE FILTER -->

            <form method="GET"
            action="/attendance/{{ $type }}">

                <div class="row mb-4">

                    <div class="col-md-4">

                        <input
                        type="date"
                        name="date"
                        class="form-control"
                        value="{{ $today }}">

                    </div>

                    <div class="col-md-2">

                        <button class="btn btn-dark">

                            Show

                        </button>

                    </div>

                </div>

            </form>

            <!-- SUCCESS -->

            @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

            @endif

            <!-- SAVE FORM -->

            <form method="POST"
            action="{{ route('attendance.save') }}">

                @csrf

                <input
                type="hidden"
                name="date"
                value="{{ $today }}">

                <table class="table table-bordered">

                    <tr>

                        <th>Student</th>

                        <th>Class</th>

                        <th>Status</th>

                    </tr>

                    @foreach($students as $student)

                    <tr>

                        <td>

                            {{ $student->name }}

                        </td>

                        <td>

                            {{ $student->studentClass->name ?? '' }}

                        </td>

                        <td>

                            <select
                            name="attendance[{{ $student->id }}]"
                            class="form-control">

                                <option value="Present"

                                @if(
                                isset($attendance[$student->id]) &&
                                $attendance[$student->id]->status == 'Present'
                                )
                                selected
                                @endif

                                >

                                    Present

                                </option>

                                <option value="Absent"

                                @if(
                                isset($attendance[$student->id]) &&
                                $attendance[$student->id]->status == 'Absent'
                                )
                                selected
                                @endif

                                >

                                    Absent

                                </option>

                            </select>

                        </td>

                    </tr>

                    @endforeach

                </table>

                <button class="btn btn-primary">

                    Save Attendance

                </button>

            </form>

        </div>

    </div>

</div>

@endsection