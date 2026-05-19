@extends('student.sidebar')

@section('content')

<div class="container-fluid">

    <div class="row">

        <!-- Attendance -->

        <div class="col-md-4">

            <div class="card shadow border-0">

                <div class="card-body">

                    <h4>Attendance</h4>

                    @foreach($attendance as $data)

                        <p>
                            {{ $data->date }} -
                            {{ $data->status }}
                        </p>

                    @endforeach

                </div>

            </div>

        </div>

        <!-- Progress -->

        <div class="col-md-4">

            <div class="card shadow border-0">

                <div class="card-body">

                    <h4>Progress</h4>

                    @foreach($progress as $data)

                        <p>
                            {{ $data->percentage }}%
                        </p>

                    @endforeach

                </div>

            </div>

        </div>

        <!-- Tasks -->

        <div class="col-md-4">

            <div class="card shadow border-0">

                <div class="card-body">

                    <h4>Tasks</h4>

                    @foreach($tasks as $task)

                        <div class="mb-3">

                            <h6>{{ $task->title }}</h6>

                            <small>
                                Deadline:
                                {{ $task->deadline }}
                            </small>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
