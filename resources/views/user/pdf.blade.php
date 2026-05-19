<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

  <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h1 style="color:green; text-align:center; font-family:cursive;">
        {{ $title }}
    </h1>

    <h1 style="color:green; text-align:center; font-family:cursive;">
        {{ $date }}
    </h1>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <tr>
            <th>Id</th>
            <th>User Name</th>
            <th>Course Name</th>
            <th>Date of Birth</th>
            <th>Enroll Time</th>
        </tr>

        @foreach ($history as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->user->name ?? 'N/A' }}</td>
            <td>{{ $item->course->name ?? 'N/A' }}</td>
            <td>{{ $item->date }}</td>
            <td>{{ $item->created_at }}</td>

        </tr>
        @endforeach

    </table>

</body>
</html>
