$(document).ready(function () {
    // FITUR 1: Pratinjau Nama Mahasiswa
    $('#nama').on('keyup', function () {
        const nama = $(this).val().trim();
        $('#previewNama').text(nama === '' ? '-' : nama);
    });

    // FITUR 2: Mengambil Program Studi dengan Ajax
    const $programStudi = $('#program_studi');
    if ($programStudi.length) {
        $.ajax({
            url: '/data-program-studi',
            type: 'GET',
            dataType: 'json'
        }).done(function (data) {
            $programStudi.empty();
            $programStudi.append(
                $('<option>', {
                    value: '',
                    text: 'Pilih Program Studi'
                })
            );

            $.each(data, function (index, prodi) {
                $programStudi.append(
                    $('<option>', {
                        value: prodi,
                        text: prodi
                    })
                );
            });
        }).fail(function () {
            $programStudi.html(
                '<option value="">Gagal memuat data</option>'
            );
        });
    }

    // FITUR 3: Mencegah form terkirim sementara
    $('#formMahasiswa').on('submit', function (event) {
        event.preventDefault();
        alert('Form berhasil diuji. Fitur penyimpanan akan dibuat pada materi CRUD.');
    });
});
