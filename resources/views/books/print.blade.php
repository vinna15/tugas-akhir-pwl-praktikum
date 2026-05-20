<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Ini Hasil Printnannya Boss</h2>

    <table border="1">
        <thead>
            <tr>
                <th>NO</th>
                <th>JUDUL</th>
                <th>PENULIS</th>
                <th>TAHUN</th>
                <th>PENERBIT</th>
                <th>KOTA</th>
                <th>COVER</th>
            </tr>
        </thead>
        <tbody>

            <!-- perulangan sebanya data -->
            @php
                $no = 1;
            @endphp
            @foreach ( $books as $book )
                <tr>
                    <td>{{$no++}}</td> <!-- untuk no -->
                    <td>{{$book->title}}</td> <!-- untuk judul -->
                    <td>{{$book->author}}</td> <!-- untuk penulis -->
                    <td>{{$book->year}}</td> <!-- untuk tahun -->
                    <td>{{$book->publisher}}</td> <!-- untuk penerbit -->
                    <td>{{$book->city}}</td> <!-- untuk kota -->
                    <td>
                        <img style="height:40px" src="{{ public_path('storage/cover_buku/'.$book->cover) }}" alt="{{$book->cover}}">
                    </td> <!-- untuk cover -->
                </tr>
            @endforeach
            <!-- akhir perulangan -->
        </tbody>
    </table>
</body>
</html>
