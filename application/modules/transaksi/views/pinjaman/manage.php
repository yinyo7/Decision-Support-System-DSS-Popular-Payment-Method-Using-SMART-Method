<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><?= $title; ?></h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Transaksi</a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url($module); ?>"><?= $title; ?></a></li>
                        <li class="breadcrumb-item active"><?= $title_form; ?></li>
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
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><?= $title_form; ?></h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">

                            <form action="<?= site_url($module); ?>process" class="form-horizontal" id="form-simpanan" method="POST">
                                <input type="hidden" name="type" value="<?= $type; ?>">
                                <input type="hidden" name="id" value="<?= (isset($row) ? $row->id : ""); ?>">

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">Tgl. Transaksi</label>
                                    <div class="col-sm-2">
                                        <div class="input-group date" id="transaction_date" data-target-input="nearest">
                                            <input type="text" name="transaction_date" class="form-control datetimepicker-input" data-target="#transaction_date" value="<?= (isset($row) ? date("d-m-Y", $row->transaction_date) : date("d-m-Y")); ?>">
                                            <div class="input-group-append" data-target="#transaction_date" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">Anggota</label>
                                    <div class="col-sm-4">
                                        <select name="no_anggota" class="form-control select2-success" id="selAnggota" data-dropdown-css-class="select2-success">
                                            <option value="">--Anggota--</option>
                                            <?php if (isset($row)) { ?>
                                                <option value="<?= $row->no_anggota; ?>" selected><?= $row->no_anggota; ?> - <?= $row->nama_anggota; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">Jenis Pinjaman</label>
                                    <div class="col-sm-4">
                                        <select name="transaction_code_detail" class="form-control select2 select2-success" data-dropdown-css-class="select2-success">
                                            <option value="">--Jenis Pinjaman--</option>
                                            <?php foreach ($jenis_transaksi_detail as $jtd) {
                                                $s = "";
                                                if (isset($row)) {
                                                    if ($row->transaction_code_detail == $jtd->code) {
                                                        $s = "selected";
                                                    }
                                                } ?>
                                                <option value="<?= $jtd->code; ?>" <?= $s; ?>><?= $jtd->name; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">Tenor</label>
                                    <div class="col-sm-2">
                                        <div class="input-group">
                                            <input type="number" min="0" name="tenor" class="form-control" id="tenor" placeholder="Tenor" value="<?= (isset($row) ? $row->tenor : 3) ?>" oninput="this.value = Math.abs(this.value);">
                                            <div class="input-group-append">
                                                <span class="input-group-text">bulan</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">Jumlah Pinjaman</label>
                                    <div class="col-sm-2">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Rp.</span>
                                            </div>
                                            <input type="number" min="0" name="load_amount" class="form-control" id="load_amount" placeholder="Jumlah Simpanan" value="<?= (isset($row) ? $row->load_amount : 0) ?>" oninput="this.value = Math.abs(this.value);">
                                        </div>
                                    </div>
                                </div>

                            </form>

                        </div>

                        <div class="card-footer">
                            <div class="text-right">
                                <a href="<?= site_url($module); ?>" class="btn btn-sm btn-warning">Kembali</a>
                                <button class="btn btn-sm btn-success" type="button" id="btn_save" onclick="saveTransaction();">Simpan</button>
                            </div>
                        </div>

                        <!-- /.card-body -->
                    </div>
                </div>
                <!-- /.col-md-12 -->
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<script>
    $(function() {
        //Initialize Select2 Elements
        $('.select2').select2()

        $("#selAnggota").select2({
            ajax: {
                url: '<?= site_url('builder/getdata/getAnggota') ?>',
                type: "post",
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        searchTerm: params.term // search term
                    };
                },
                processResults: function(response) {
                    return {
                        results: response
                    };
                },
                cache: true
            }
        });

        $('#transaction_date').datetimepicker({
            format: 'DD-MM-YYYY'
        });

    });

    function saveTransaction() {
        $("#form-simpanan").submit();
    }
</script>