@extends('user.sidebar')

@section('web')
<div class="container mt-5">
    <div class="row justify-content-center">

        <div class="col-lg-4 col-md-6 col-sm-12">

            <div class="card shadow-lg border-0 h-100">

                <!-- Image -->
                <img src="{{ url('storage/course/'.$detail->picture) }}"
                     class="card-img-top"
                     style="height:220px; object-fit:cover;"
                     alt="course-image">

                <!-- Card Body -->
                <div class="card-body text-center">

                    <h5 class="fw-bold text-dark">
                        {{ $detail->name }}
                    </h5>

                    <h6 class="text-success mb-2">
                        ${{ $detail->Amount }}
                    </h6>

                    <p class="text-muted small">
                        {{ $detail->desc }}
                    </p>

                </div>
                <button class="card-footer bg-white border-0 text-center"><a href="{{ route('enrollnow',$detail->id) }}">Enroll Now</a></button>

                <!-- Button Footer -->
                <div class="card-footer bg-white border-0 text-center">
                    <a href="{{ route('user.index') }}"
                       class="btn btn-success w-100 fw-semibold">
                        Back
                    </a>
                </div>

            </div>

        </div>

    </div>
</div>
@endsection
