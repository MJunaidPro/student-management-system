@extends('admin.sidebar')

@section('content')

<style>
    body{
        background:#f4f7fc;
    }

    .profile-wrapper{
        padding:30px 10px;
    }

    .profile-card{
        background:#fff;
        border-radius:20px;
        overflow:hidden;
        box-shadow:0 10px 30px rgba(0,0,0,0.08);
        border:none;
    }

    .profile-header{
        background:linear-gradient(135deg,#4e73df,#224abe);
        padding:40px 20px;
        text-align:center;
        color:white;
        position:relative;
    }

    .profile-img{
        width:120px;
        height:120px;
        border-radius:50%;
        object-fit:cover;
        border:5px solid white;
        margin-bottom:15px;
        box-shadow:0 5px 15px rgba(0,0,0,0.2);
    }

    .role-badge{
        background:white;
        color:#224abe;
        padding:6px 18px;
        border-radius:30px;
        font-size:14px;
        font-weight:bold;
        display:inline-block;
        margin-top:10px;
    }

    .profile-body{
        padding:35px;
    }

    .detail-box{
        background:#f8f9fc;
        border-radius:15px;
        padding:18px;
        margin-bottom:20px;
        transition:0.3s;
        border-left:5px solid #4e73df;
    }

    .detail-box:hover{
        transform:translateY(-3px);
        box-shadow:0 5px 15px rgba(0,0,0,0.08);
    }

    .detail-title{
        font-size:14px;
        color:#777;
        margin-bottom:5px;
    }

    .detail-value{
        font-size:18px;
        font-weight:600;
        color:#333;
    }

    .edit-btn{
        background:#4e73df;
        border:none;
        padding:12px 25px;
        color:white;
        border-radius:10px;
        font-weight:600;
        transition:0.3s;
    }

    .edit-btn:hover{
        background:#224abe;
    }
</style>

<div class="container profile-wrapper">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="profile-card">

                <!-- Header -->
                <div class="profile-header">

                    <img 
                        src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" 
                        class="profile-img"
                        alt="profile"
                    >

                    <h2>{{ Auth::user()->name }}</h2>

                    <div class="role-badge">
                        {{ ucfirst(Auth::user()->role) }}
                    </div>

                </div>

                <!-- Body -->
                <div class="profile-body">

                    <div class="row">

                        <div class="col-md-6">
                            <div class="detail-box">
                                <div class="detail-title">Full Name</div>
                                <div class="detail-value">
                                    {{ Auth::user()->name }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-box">
                                <div class="detail-title">Email Address</div>
                                <div class="detail-value">
                                    {{ Auth::user()->email }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-box">
                                <div class="detail-title">Role</div>
                                <div class="detail-value">
                                    {{ ucfirst(Auth::user()->role) }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-box">
                                <div class="detail-title">Account Created</div>
                                <div class="detail-value">
                                    {{ Auth::user()->created_at->format('d M Y') }}
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Extra Info According To Role -->

                    @if(Auth::user()->role == 'admin')

                        <div class="alert alert-primary mt-3">
                            <strong>Admin Panel Access:</strong> 
                            You can manage teachers, students, courses and admissions.
                        </div>

                    @elseif(Auth::user()->role == 'teacher')

                        <div class="alert alert-success mt-3">
                            <strong>Teacher Panel:</strong> 
                            You can manage classes and students records.
                        </div>

                    @elseif(Auth::user()->role == 'student')

                        <div class="alert alert-warning mt-3">
                            <strong>Student Panel:</strong> 
                            You can view your enrolled courses and history.
                        </div>

                    @else

                        <div class="alert alert-secondary mt-3">
                            Welcome to your profile dashboard.
                        </div>

                    @endif

                    <!-- Button -->
                   

                </div>

            </div>

        </div>

    </div>

</div>

@endsection