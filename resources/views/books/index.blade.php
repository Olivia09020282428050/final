<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
</head>
<body>

<h2>Data Buku</h2>

<form method="GET" action="{{ route('books.index') }}">

    <input 
        type="text" 
        name="search" 
        placeholder="Cari judul buku..."
        value="{{ request('search') }}"
    >

    <button type="submit">
        Cari
    </button>

</form>

<br>

<table border="1" cellpadding="10">

<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Penulis</th>
    <th>Tahun Terbit</th>
</tr>

@foreach($books as $key => $book)

<tr>
    <td>{{ $key + 1 }}</td>
    <td>{{ $book->judul }}</td>
    <td>{{ $book->penulis }}</td>
    <td>{{ $book->tahun_terbit }}</td>
</tr>

@endforeach

</table>

</body>
</html>