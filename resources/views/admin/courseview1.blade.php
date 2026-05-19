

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

        <h3 class="text-center text-dark mb-4">Update Course</h3>

        <form action="{{ route('courseupdate', $data->id) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="row flex-nowrap">

        <!-- Name -->
        <div class="col-6">
            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ $data->name }}"
                   placeholder="Enter Name">

            @error('name')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <!-- Amount -->
        <div class="col-6">
            <input type="number"
                   name="amount"
                   value="{{ $data->Amount }}"
                   class="form-control"
                   placeholder="Enter Amount">

            @error('amount')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

    </div>

    <div class="row flex-nowrap mt-5">

        <!-- Description -->
        <div class="col-6">
            <textarea name="desc" class="form-control" placeholder="Description">{{ $data->desc }}</textarea>

            @error('desc')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <!-- Image -->
        <div class="col-6">
            <input type="file" name="picture" class="form-control">

            <br>
            <img src="{{ url('storage/course/'.$data->picture) }}" width="200">

            @error('picture')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

    </div>

    <!-- Button -->
    <div class="text-center mt-4">
        <button type="submit" class="btn btn-dark px-4">
            Update
        </button>
    </div>

</form>
