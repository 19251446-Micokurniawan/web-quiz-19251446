<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas Form Mahasiswa</title>
    <style>
        /* Mengatur font dan background halaman */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* Membuat wadah form seperti sebuah kartu */
        .form-container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 350px;
        }

        h2 {
            text-align: center;
            color: #333333;
            margin-top: 0;
            margin-bottom: 25px;
        }

        /* Mempercantik label teks */
        label {
            font-weight: 600;
            color: #555555;
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
        }

        /* Mempercantik kotak input dan dropdown */
        input[type="text"], select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #cccccc;
            border-radius: 6px;
            box-sizing: border-box; /* Agar padding tidak merusak lebar */
            font-size: 14px;
            transition: border-color 0.3s;
        }

        /* Efek menyala (glow) saat kotak input diklik */
        input[type="text"]:focus, select:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
        }

        /* Mempercantik tombol submit */
        button {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        /* Efek tombol berubah warna saat di-hover */
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Input Data Mahasiswa</h2>
        <form action="" method="POST">
            <label for="nim">NIM:</label>
            <input type="text" id="nim" name="nim" value="19251446">

            <label for="kelas">Kelas:</label>
            <input type="text" id="kelas" name="kelas" placeholder="Masukkan Kelas">

            <label for="matakuliah">Matakuliah:</label>
            <input type="text" id="matakuliah" name="matakuliah" placeholder="Masukkan Matakuliah">

            <label for="jurusan">Jurusan:</label>
            <select id="jurusan" name="jurusan">
                <option value="SI">Sistem Informasi (SI)</option>
                <option value="TI" selected>Teknologi Informasi (TI)</option>
            </select>

            <button type="submit" name="submit">Submit Data</button>
        </form>
    </div>

</body>
</html>