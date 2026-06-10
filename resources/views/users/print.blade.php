<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Print Mahasiswa</title>
</head>

<body>

    <h2>Data Mahasiswa</h2>

    <table border="1" width="100%" cellspacing="0" cellpadding="5">

        <thead>
            <tr>
                <th>No</th>
                <th>NPM</th>
                <th>Nama Depan</th>
                <th>Nama Belakang</th>
                <th>Username</th>
                <th>Email</th>
            </tr>
        </thead>

        <tbody>

            @php
                $no = 1;
            @endphp

            @foreach($students as $student)

            <tr>
                <td>{{ $no++ }}</td>
                <td>{{ $student->npm }}</td>
                <td>{{ $student->first_name }}</td>
                <td>{{ $student->last_name }}</td>
                <td>{{ $student->username }}</td>
                <td>{{ $student->email }}</td>
            </tr>

            @endforeach

        </tbody>

    </table>

</body>

</html>