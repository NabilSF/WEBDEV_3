<!doctype html>
<html lang="id"><head><meta charset="utf-8"><style>
    @page { margin: 2.5cm 2.8cm; }
    body { font-family: "Times New Roman", serif; font-size: 12pt; line-height: 1.45; }
    h1 { text-align: center; font-size: 14pt; margin: 0 0 6px; }
    .number { text-align: center; margin-bottom: 28px; }
    .details { margin: 18px 0 18px 35px; }
    .details td { padding: 3px 8px 3px 0; vertical-align: top; }
    .signatures { width: 100%; margin-top: 65px; text-align: center; }
    .signatures td { width: 50%; vertical-align: top; }
    .gap { height: 72px; }
</style></head><body>
    <h1>SURAT KETERANGAN BEBAS LABORATORIUM</h1>
    <div class="number">Nomor: {{ $letter->letter_number }}</div>
    <p>Yang bertanda tangan di bawah ini, Koordinator Laboratorium Program Studi Pendidikan Teknik Informatika dan Komputer menerangkan bahwa:</p>
    <table class="details"><tr><td>Nama</td><td>:</td><td>{{ $letter->student_name }}</td></tr><tr><td>NIM</td><td>:</td><td>{{ $letter->nim }}</td></tr><tr><td>Alamat</td><td>:</td><td>{{ $letter->address }}</td></tr></table>
    <p>Dinyatakan tidak mempunyai pinjaman apa pun pada laboratorium Program Studi Pendidikan Teknik Informatika dan Komputer. Demikian surat keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.</p>
    <table class="signatures"><tr><td>Mengetahui<br>Ketua Program Studi PTIK<div class="gap"></div><u>Cucuk Wawan Budianto, S.T., Ph.D.</u><br>NIP. 1978032520161001</td><td>Surakarta, {{ $letter->issued_at->locale('id')->translatedFormat('d F Y') }}<br>Koordinator Laboratorium PTIK<div class="gap"></div><u>Yusfia Hafid Aristyagama, S.T., M.T.</u><br>NIP. 199105242019031016</td></tr></table>
</body></html>
