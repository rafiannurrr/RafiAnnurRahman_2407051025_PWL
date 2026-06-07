<!DOCTYPE html>
<html>
<head>
 <title>User Management</title>
</head>
<body>

 <h1>Data Mahasiswa</h1>

 <table border="1" cellpadding="10">
 <tr>
 <th>Nama</th>
 <th>NPM</th>
 <th>Jurusan</th>
 <th>Prodi</th>
 </tr>

 @foreach($users as $user)
 <tr>
<td>{{ $user['nama'] }}</td>
 <td>{{ $user['npm'] }}</td>
 <td>{{ $user['jurusan'] }}</td>
 <td>{{ $user['prodi'] }}</td>
 </tr>
 @endforeach

 </table>

</body>
</html>