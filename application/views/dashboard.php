<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo site_url('dashboard'); ?>">Home</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-header">
                <h5 class="card-title">Selamat Datang</h5>
              </div>
              <div class="card-body">
                <p class="card-text">
                    Selamat datang <strong><?php echo $user_name; ?></strong> di website sistem penyuluhan!
                </p>
                <div class="alert alert-success">
                  <strong>Login berhasil!</strong> Anda telah berhasil mengakses sistem.
                </div>
                <p><strong>Informasi User:</strong></p>
                <ul>
                  <li>Nama: <?php echo $user_name; ?></li>
                  <li>Email: <?php echo $user_email; ?></li>
                  <li>ID User: <?php echo $this->session->userdata('id_user'); ?></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->