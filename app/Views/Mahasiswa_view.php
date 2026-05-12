<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; }
        .form-group { margin-bottom: 10px; }
    </style>
</head>
<body>
    <h2>Form Input Mahasiswa</h2>
    
    <div class="form-group">
        <label for="nama">Nama :</label><br>
        <input type="text" id="nama" name="nama" placeholder="Masukkan Nama">
    </div>
    <div class="form-group">
        <label for="prodi">Prodi :</label><br>
        <input type="text" id="prodi" name="prodi" placeholder="Masukkan Program Studi">
    </div>
    <button id="btnSimpan">Simpan</button>

    <hr>

    <h2>Daftar Mahasiswa</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Program Studi</th>
            </tr>
        </thead>
        <tbody id="tbody">
        </tbody>
    </table>

    <script>
        $(document).ready(function() {
            
            loadData();

            function loadData() {
                $.ajax({
                    url: "http://localhost:8080/mahasiswa/getData",
                    method: "GET",
                    dataType: "json",
                    success: function(response) {
                        let html = "";
                        
                        response.forEach(function(row) {
                            html += "<tr>";
                            html += "<td>" + row.id + "</td>";
                            html += "<td>" + row.nama + "</td>";
                            html += "<td>" + row.prodi + "</td>";
                            html += "</tr>";
                        });
                        
                        $("#tbody").html(html);
                    },
                    error: function(xhr, status, error) {
                        console.error("Gagal memuat data:", error);
                    }
                });
            }

            $("#btnSimpan").click(function() {
                let nama = $("#nama").val();
                let prodi = $("#prodi").val();

                $.ajax({
                    url: "http://localhost:8080/mahasiswa/simpan",
                    method: "POST",
                    data: {
                        nama: nama,
                        prodi: prodi
                    },
                    success: function(res) {
                        alert("Data berhasil disimpan");
                        
                        loadData(); 
                        
                        $("#nama").val('');
                        $("#prodi").val('');
                    },
                    error: function(xhr, status, error) {
                        console.error("Gagal menyimpan data:", error);
                    }
                });
            });

        });
    </script>
</body>
</html>