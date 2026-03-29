<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soal 2</title>
</head>

<body>
    <h2>Soal 2: Sorting Array</h2>
    <p>Urutkan array dibawah ini dari yang terkecil sampai terbesar dengan menggunakan perulangan dan kondisi (jangan menggunakan sorting function dari bahasa pemrograman)
        Array = [9,3,7,8,2,6,1,4,10,2,2,3]
    </p>

    <p><strong>Original Array: </strong> {{ implode(',', $originalArray) }}</p>
    <p><strong>Sorting Array: </strong> {{ implode(',',$array) }}</p>

    <a href="{{ route('test') }}">Kembali ke menu awal</a>
</body>

</html>
