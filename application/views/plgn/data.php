<div class="card-body">    
<table class="table table-bordered text-sm" id="example1">
    <thead class="text-center"> 
        <tr>
            <th>No</th>
            <th>ID Pelanggan</th>
            <th>Nama</th>
            <th>Status</th>
            <th>Jenis</th>
            <th>Nama Perumahan</th>
            <th>Gambar</th>
            <!-- <th>Warna</th> -->
            <th>Action</th>
        </tr>
        </thead>
        
    <tbody>
    
        <?php $no = 1;
        
        foreach ($plgn as $key => $value) { ?>
                
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $value->idpel?></td>
                <td><?= $value->nama?></td>
                <td><?= $value->status?></td>
                <td><?= $value->jenis?></td>
                <td><?= $value->perumahan?></td>
                
                <td><img src="<?= base_url('assets/gambar/' . $value->gambar)  ?>"Width="100px"></td>
                <!-- <td><?= $value->color?></td> -->
                
                <td class="text-center">                                                    
                    <a href="<?= base_url('plgn/edit/' . $value->id_plgn) ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>

                    <!-- <a href="<?= base_url('plgn/delete/' . $value->id_plgn) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda Yakin Ingin Hapus Data ini..?')"><i class="fas fa-trash"></i></a>

                    <a href="<?= base_url('plgn/add') ?>" class="btn btn-sm btn-success"><i class="fas fa-plus"></i> Add Data</a> -->

                    </td>
            </tr>
        <?php } ?>
    </tbody>
    
</table>
</div>

<a href="<?= base_url('plgn/add') ?>" class="btn btn-sm btn-success" style="botton left"><i class="fas fa-plus"></i> Add Data</a>
      
<script>
    $(function() {
        $("#example1").DataTable({
            "responsive": true,
            "autoWidth": false,
        });
        $('#example2').DataTable({ 
            "paging": true,
            "lengthChange": false,
            "searching": false,
            "filter": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
        });
    });
</script>