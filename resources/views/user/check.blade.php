@extends('user.sidebar');

@section('web')
<div class="container mt-4">
    <div class="row justify-content-center">

        <div class="col-lg-4 col-md-6 col-sm-12 mb-4">

            <div class="card shadow-lg border-0 h-100 course-card">

                <div class="course-img">
                    <img src="{{ url('storage/course/'.$detail->picture) }}" alt="course-image">
                </div>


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


                    <a href="#" class="btn btn-success w-100 mt-2 register-btn">
                        Register Now
                    </a>

                </div>

            </div>

        </div>

    </div>
</div>

@endsection
