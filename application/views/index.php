<form method="post">
    Öğrenci Adı: <input name="ogrenci_adi"><br><br>
    Ders: <input name="ders_adi"><br><br>
    Vize: <input type="number" name="vize"><br><br>
    Final: <input type="number" name="final"><br><br>
    <button type="submit">Kaydet</button>
</form>

<hr>

<table border="1">
<tr>
    <th>Öğrenci</th>
    <th>Ders</th>
    <th>Vize</th>
    <th>Final</th>
    <th>Geçme</th>
</tr>

<?php foreach($kayitlar as $k): ?>
<tr>
    <td><?= $k->ogrenci_adi ?></td>
    <td><?= $k->ders_adi ?></td>
    <td><?= $k->vize ?></td>
    <td><?= $k->final ?></td>
    <td><?= $k->gecme_notu ?></td>
</tr>
<?php endforeach; ?>
</table>

