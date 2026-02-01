<form method="POST" action="{{ route('cuti.store') }}">
@csrf

<select name="jenis_cuti_id">
@foreach($jenisCuti as $jc)
<option value="{{ $jc->id }}">{{ $jc->nama }}</option>
@endforeach
</select>

<input type="date" name="tanggal_mulai">
<input type="date" name="tanggal_selesai">

<textarea name="alasan"></textarea>

<button type="submit">Ajukan</button>
</form>
