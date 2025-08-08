<!DOCTYPE html>
<html>
<head>
    @extends('kresna')

    @section('atas')

    @endsection

    @section('isinya')

	<a href="/shoppingchart" type="button" type="button" class="btn btn-primary"> Kembali</a>

	<br/>
	<br/>

	<form action="/shoppingchart/store" method="post">
		{{ csrf_field() }}



        <div class="form-group row">
            <label for="kodebarang" class="col-sm-2 col-form-label">Kode Barang</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" name="kodebarang" required="required" id="kodebarang"
                    placeholder="Kode Barang">
            </div>
        </div>

        <div class="form-group row">
            <label for="jumlah" class="col-sm-2 col-form-label">Jumlah</label>
            <div class="col-sm-10">
                <input type="number" class="form-control" name="jumlah" required="required" id="jumlah"
                    placeholder="Jumlah">
            </div>
        </div>

        <div class="form-group row">
            <label for="harga" class="col-sm-2 col-form-label">Harga</label>
            <div class="col-sm-10">
                <input type="harga" class="form-control" name="harga" required="required" id="harga"
                    placeholder="Harga">
            </div>
        </div>

        {{-- Nama <input type="text" name="nama" required="required"> <br/>
		Jabatan <input type="text" name="jabatan" required="required"> <br/>
		Umur <input type="number" name="umur" required="required"> <br/>
		Alamat <textarea name="alamat" required="required"></textarea> <br/> --}}
		<input type="submit" value="Simpan Data">
	</form>
@endsection
</body>
</html>
