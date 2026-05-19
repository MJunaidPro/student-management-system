

 <link
      href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700"
      rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <script
      src="https://kit.fontawesome.com/42d5adcbca.js"
      crossorigin="anonymous"></script>
    <!-- Nucleo Icons -->
    <link href="./assets/css/nucleo-icons.css" rel="stylesheet" />
    <link href="./assets/css/nucleo-svg.css" rel="stylesheet" />
    <!-- Popper -->
    <script src="https://unpkg.com/@popperjs/core@2"></script>
    <!-- Main Styling -->
    <link
      href="./assets/css/soft-ui-dashboard-tailwind.css?v=1.0.5"
      rel="stylesheet" />
    <!-- Nepcha Analytics (nepcha.com) -->
    <!-- Nepcha is a easy-to-use web analytics. No cookies and fully compliant with GDPR, CCPA and PECR. -->
    <script
      defer
      data-site="YOUR_DOMAIN_HERE"
      src="https://api.nepcha.com/js/nepcha-analytics.js"></script>
<div class="container mt-5 d-flex justify-content-center">


    <div class="card shadow-lg p-4" style="width: 100%; max-width: 900px;">

        <h3 class="text-center text-dark mb-4">Update Teacher</h3>

        <form action="{{ route('teacherupdate', $teacher->id) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="row flex-nowrap mt-5">

        <!-- Name -->
        <div class="col-6">
            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ $teacher->name }}"
                   placeholder="Enter Name">

        </div>

        <!-- Amount -->
        <div class="col-6">
            <input type="number"
                   name="age"
                   value="{{ $teacher->age }}"
                   class="form-control">

        </div>

    </div>
    <div class="row flex-nowrap mt-5">

        <!-- Name -->
        <div class="col-6">
             <select class="form-control" name="course_id">
                        <option selected disabled>---Select Course ----</option>

                        @foreach ($course as $data)
                            <option value="{{ $data->id }}">
                                {{ $data->name }}
                            </option>
                        @endforeach

                    </select>
        </div>

        <!-- Amount -->
        <div class="col-6">
           <select class="form-control" name="qualification">
                        <option selected disabled>---Select Qualification ----</option>
                        <option value="cs">CS</option>
                        <option value="bba">BBA</option>
                        <option value="developer">Developer</option>
                        <option value="designer">Designer</option>
                    </select>

        </div>

    </div>


<br>
    <!-- Button -->
    <div class="text-center mt-4">
        <button type="submit" class="btn btn-dark px-4">
            Update
        </button>
    </div>

</form>
