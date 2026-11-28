/**
 * File        : custom.js
 * Deskripsi   : Script JavaScript global aplikasi Perpustakaan Cakrawala
 * Pembuat     : Rizky
 * Tanggal     : 2026-08-10
 * Versi       : 1.0
 */

$(document).ready(function () {

    // ============================================================
    // SIDEBAR TOGGLE (Mobile)
    // ============================================================

    $('#sidebarToggle').on('click', function () {
        $('#sidebar').toggleClass('show');
        $('#sidebarOverlay').toggleClass('d-none');
    });

    $('#sidebarOverlay').on('click', function () {
        $('#sidebar').removeClass('show');
        $(this).addClass('d-none');
    });

    // ============================================================
    // DATATABLES — Inisialisasi default
    // ============================================================

    if ($.fn.DataTable) {
        $('.datatable').DataTable({
            language: {
                search:           'Cari:',
                lengthMenu:       'Tampilkan _MENU_ data',
                info:             'Menampilkan _START_–_END_ dari _TOTAL_ data',
                infoEmpty:        'Tidak ada data',
                infoFiltered:     '(difilter dari _MAX_ total data)',
                zeroRecords:      'Data tidak ditemukan',
                paginate: {
                    first:    'Pertama',
                    last:     'Terakhir',
                    next:     'Selanjutnya',
                    previous: 'Sebelumnya',
                },
            },
            pageLength: 10,
            responsive: true,
        });
    }

    // ============================================================
    // SWEETALERT2 — Konfirmasi hapus
    // ============================================================

    $(document).on('click', '.btn-hapus', function (e) {
        e.preventDefault();

        const href  = $(this).attr('href') || $(this).data('href');
        const nama  = $(this).data('nama') || 'data ini';

        Swal.fire({
            title: 'Konfirmasi Hapus',
            html:  'Apakah Anda yakin ingin menghapus <strong>' + nama + '</strong>?<br><small class="text-muted">Tindakan ini tidak dapat dibatalkan.</small>',
            icon:  'warning',
            showCancelButton:  true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor:  '#6c757d',
            confirmButtonText: '<i class="bi bi-trash me-1"></i>Ya, Hapus',
            cancelButtonText:  'Batal',
        }).then(function (result) {
            if (result.isConfirmed) {
                window.location.href = href;
            }
        });
    });

    // ============================================================
    // SWEETALERT2 — Konfirmasi logout
    // ============================================================

    $('#btnLogout').on('click', function (e) {
        e.preventDefault();
        const href = $(this).attr('href');

        Swal.fire({
            title: 'Logout',
            text:  'Apakah Anda yakin ingin keluar dari aplikasi?',
            icon:  'question',
            showCancelButton:  true,
            confirmButtonColor: '#0d6efd',
            cancelButtonColor:  '#6c757d',
            confirmButtonText:  'Ya, Logout',
            cancelButtonText:   'Batal',
        }).then(function (result) {
            if (result.isConfirmed) {
                window.location.href = href;
            }
        });
    });

    // ============================================================
    // AUTO-DISMISS ALERT setelah 5 detik
    // ============================================================

    setTimeout(function () {
        $('.alert.alert-dismissible').fadeOut('slow', function () {
            $(this).remove();
        });
    }, 5000);

    // ============================================================
    // TANGGAL JATUH TEMPO — Auto-set 7 hari dari tanggal pinjam
    // ============================================================

    $('#tanggalPinjam').on('change', function () {
        const tanggalPinjam = $(this).val();
        if (tanggalPinjam) {
            const date = new Date(tanggalPinjam);
            date.setDate(date.getDate() + 7);
            const yyyy = date.getFullYear();
            const mm   = String(date.getMonth() + 1).padStart(2, '0');
            const dd   = String(date.getDate()).padStart(2, '0');
            $('#tanggalJatuhTempo').val(yyyy + '-' + mm + '-' + dd);
        }
    });

    // ============================================================
    // SET TANGGAL KEMBALI DEFAULT = HARI INI
    // ============================================================

    const inputTanggalKembali = document.getElementById('tanggalKembali');
    if (inputTanggalKembali && !inputTanggalKembali.value) {
        const today = new Date();
        const yyyy  = today.getFullYear();
        const mm    = String(today.getMonth() + 1).padStart(2, '0');
        const dd    = String(today.getDate()).padStart(2, '0');
        inputTanggalKembali.value = yyyy + '-' + mm + '-' + dd;
    }

    // ============================================================
    // HITUNG PREVIEW DENDA secara real-time (halaman pengembalian)
    // ============================================================

    function hitungPreviewDenda() {
        const jatuhTempo     = $('#jatuhTempoHidden').val();
        const tanggalKembali = $('#tanggalKembali').val();

        if (!jatuhTempo || !tanggalKembali) {
            return;
        }

        const jtDate = new Date(jatuhTempo);
        const tkDate = new Date(tanggalKembali);

        if (tkDate <= jtDate) {
            $('#previewDenda').html('<span class="text-success fw-semibold">Rp 0 (Tidak terlambat)</span>');
        } else {
            const selisih = Math.ceil((tkDate - jtDate) / (1000 * 60 * 60 * 24));
            const denda   = selisih * 1000;
            $('#previewDenda').html(
                '<span class="text-danger fw-semibold">Rp ' +
                denda.toLocaleString('id-ID') +
                ' (' + selisih + ' hari terlambat)</span>'
            );
        }
    }

    $('#tanggalKembali').on('change', hitungPreviewDenda);
    hitungPreviewDenda();

});
