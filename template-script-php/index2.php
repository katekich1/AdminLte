<?php 
include ('./template/header.php')
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Barang</title>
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
  <h5>Data Barang</h5>
  <table class="table table-bordered table-striped">
    <thead class="table-success">
      <tr>
        <th>No</th>
        <th>Kode Barang</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Harga Beli</th>
        <th>Harga Jual</th>
        <th>Opsi</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>1</td>
        <td>BRG001</td>
        <td>Notebook</td>
        <td>Alat Tulis</td>
        <td>5.000</td>
        <td>6.500</td>
        <td><button class="btn btn-sm btn-danger">Hapus</button></td>
      </tr>
      <tr>
        <td>2</td>
        <td>BRG002</td>
        <td>Kipas Angin</td>
        <td>Elektronik</td>
        <td>150.000</td>
        <td>180.000</td>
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