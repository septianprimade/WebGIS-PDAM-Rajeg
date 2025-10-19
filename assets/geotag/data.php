<div class="card-body">    
<table class="table table-bordered text-sm" id="example1">
    <thead class="text-center"> 
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Longitude</th>
            <th>Latitude</th>
            <th>Gambar</th>
            <th>Action</th>
        </tr>
        </thead>
    <tbody>
        <?php $no = 1;
        foreach ($geotag as $key => $value) { ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $value->nama?></td>
                <td><?= $value->longitude?></td>
                <td><?= $value->latitude?></td>                 
                <td><img src="<?= base_url('assets/gambar/' . $value->gambar)  ?>"Width="100px"></td>
                <td class="text-center">                                                    
                    <a href="<?= base_url() ?>" class="btn btn-sm btn-warning"><i class="fas faedit"></i></a>

                    <a href="<?= base_url() ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda Yakin Ingin Hapus Data ini..?')"><i class="fas fatrash"></i></a>

                    <a href="<?= base_url() ?>" class="btn btn-sm btn-success"><i class="fas faplus"></i> Add Data</a>

                    </td>
            </tr>
        <?php } ?>
    </tbody>
</table>
</div>