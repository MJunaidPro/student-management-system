@extends('user.sidebar')

@section('web')
<h1 class="text-center">Enroll Form</h1>
<form method="post" action="{{ route('studentenroll') }}">
    @csrf
    <div class="container">
        <div class="row">
            <div class="col-md-6 form-control" >
<input type="text" value="{{ $data->name }}" class="form-control mt-4" name="cname">
<input type="hidden" value="{{ $data->id }}" class="form-control mt-4" name="cid">

<input type="text" value="{{ Auth()->user()->name }}" class="form-control mt-4" name="uname">
<input type="hidden" value="{{Auth()->user()->id  }}" class="form-control mt-4" name="uid">
<input type="datetime-local"  class="form-control mt-4" name="date">
<button>Submit</button>

            </div>
            <div class="col-md-6">

            </div>
        </div>
    </div>
</form>
@endsection
