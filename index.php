<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas Form Mahasiswa</title>
    <!-- Mengimpor font modern dari Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        /* Reset margin & padding bawaan browser */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        /* Latar belakang dengan efek gradient kekinian */
        body {
            background: linear-gradient(135deg, #74ebd5 0%, #9face6 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        /* Desain wadah form yang lebih modern */
        .form-container {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 40px 35px;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 450px;
            backdrop-filter: blur(10px);
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
            font-weight: 600;
            font-size: 24px;
            position: relative;
        }

        h2::after {
            content: '';
            width: 50px;
            height: 4px;
            background: #74ebd5;
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        label {
            font-weight: 500;
            color: #34495e;
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input[type="text"], select {
            width: 100%;
            padding: 14px 15px;
            border: 2px solid #e0e6ed;
            border-radius: 10px;
            background-color: #f8fafc;
            font-size: 14px;
            color: #2c3e50;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus, select:focus {
            border-color: #74ebd5;
            background-color: #ffffff;
            outline: none;
            box-shadow: 0 0 10px rgba(116, 235, 213, 0.2);
        }

        select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2334495e' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 16px;
            padding-right: 40px;
            cursor: pointer;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 10px;
            background: linear-gradient(135deg, #74ebd5 0%, #9face6 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(116, 235, 213, 0.4);
        }

        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(116, 235, 213, 0.6);
        }

        button:active {
            transform: translateY(1px);
        }

        /* --- STYLING UNTUK HASIL SUBMIT --- */
        .result-container {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 2px dashed #cbd5e1;
            animation: fadeIn 0.5s ease-out;
        }

        .result-container h3 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 20px;
        }

        .result-item {
            background-color: #f8fafc;
            padding: 12px 15px;
            margin-bottom: 10px;
            border-radius: 8px;
            border-left: 4px solid #74ebd5;
            color: #34495e;
            font-size: 14px;
        }

        .result-item strong {
            display: inline-block;
            width: 100px;
            color: #2c3e50;
        }

        .btn-print {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            box-shadow: 0 5px 15px rgba(44, 62, 80, 0.4);
        }

        .btn-print:hover {
            box-shadow: 0 8px 20px rgba(44, 62, 80, 0.6);
        }

        /* --- STYLING KHUSUS SAAT DIPRINT --- */
        @media print {
            body {
                background: none;
                background-color: white;
                align-items: flex-start;
                padding: 0;
            }
            .form-container {
                box-shadow: none;
                border-radius: 0;
                padding: 0;
                max-width: 100%;
            }
            /* Sembunyikan form input dan tombol saat halaman dicetak */
            form, h2, .btn-print {
                display: none;
            }
            .result-container {
                border-top: none;
                margin-top: 0;
                padding-top: 0;
            }
            .result-item {
                border: 1px solid #000;
                border-left: 1px solid #000;
                background-color: white;
            }
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Data Mahasiswa</h2>
        
        <!-- Form Input -->
        <form action="" method="POST">
            <div class="input-group">
                <label for="nim">NIM</label>
                <input type="text" id="nim" name="nim" value="19251446" required>
            </div>

            <div class="input-group">
                <label for="kelas">Kelas</label>
                <input type="text" id="kelas" name="kelas" placeholder="Contoh: 12.2A.19" required>
            </div>

            <div class="input-group">
                <label for="matakuliah">Matakuliah</label>
                <input type="text" id="matakuliah" name="matakuliah" placeholder="Masukkan Nama Matakuliah" required>
            </div>

            <div class="input-group">
                <label for="jurusan">Jurusan</label>
                <select id="jurusan" name="jurusan">
                    <option value="Sistem Informasi (SI)">Sistem Informasi (SI)</option>
                    <option value="Teknologi Informasi (TI)" selected>Teknologi Informasi (TI)</option>
                </select>
            </div>

            <button type="submit" name="submit">Simpan Data</button>
        </form>

        <!-- PHP Logika untuk Menampilkan Hasil -->
        <?php
        // Mengecek apakah tombol submit sudah ditekan
        if (isset($_POST['submit'])) {
            // Mengambil data dari form
            $nim = htmlspecialchars($_POST['nim']);
            $kelas = htmlspecialchars($_POST['kelas']);
            $matakuliah = htmlspecialchars($_POST['matakuliah']);
            $jurusan = htmlspecialchars($_POST['jurusan']);

            // Menampilkan data yang ditangkap
            echo "
            <div class='result-container'>
                <h3>Hasil Input Data</h3>
                <div class='result-item'>
                    <strong>NIM</strong> : $nim
                </div>
                <div class='result-item'>
                    <strong>Kelas</strong> : $kelas
                </div>
                <div class='result-item'>
                    <strong>Matakuliah</strong> : $matakuliah
                </div>
                <div class='result-item'>
                    <strong>Jurusan</strong> : $jurusan
                </div>
                
                <!-- Tombol Print yang memanggil fungsi cetak browser -->
                <button class='btn-print' onclick='window.print()'>🖨️ Cetak Hasil (Print)</button>
            </div>
            ";
        }
        ?>
    </div>

</body>
</html>
