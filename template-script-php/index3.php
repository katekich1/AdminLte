<?php 
include ('./template/header.php')
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Stok Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .container-box {
      background: #fff;
      padding: 30px;
      margin-top: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }
    h5 { margin-bottom: 20px; font-weight: 600; }
    .table th, .table td { vertical-align: middle; }
  </style>
</head>
<body>

<div class="container container-box">
  <h5>Data Stok Barang</h5>
  <table class="table table-bordered table-striped">
    <thead class="table-warning">
      <tr>
        <th>No</th>
        <th>Kode Barang</th>
        <th>Nama Barang</th>
        <th>Stok Masuk</th>
        <th>Stok Keluar</th>
        <th>Stok Tersedia</th>
        <th>Satuan</th>
        <th>Opsi</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>1</td>
        <td>BRG001</td>
        <td>Notebook</td>
        <td>200</td>
        <td>50</td>
        <td>150</td>
        <td>pcs</td>
        <td><button class="btn btn-sm btn-danger">Hapus</button></td>
      </tr>
      <tr>
        <td>2</td>
        <td>BRG002</td>
        <td>Kipas Angin</td>
        <td>30</td>
        <td>10</td>
        <td>20</td>
        <td>unit</td>
        <td><button class="btn btn-sm btn-danger">Hapus</button></td>
      </tr>
    </tbody>
  </table>
</div>

</body>
</html>

<?php 
include ('./template/footer.php')
?>