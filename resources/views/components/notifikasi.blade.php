{{-- NOTIFIKASI GLOBAL SMAKNIS --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .swal2-popup {
        border-radius: 18px !important;
        font-family: Arial, sans-serif !important;
    }

    .swal2-title {
        color: #172b4d !important;
        font-size: 21px !important;
    }

    .swal2-html-container {
        color: #64748b !important;
        font-size: 14px !important;
    }

    .swal2-confirm {
        background: #2563eb !important;
        border-radius: 9px !important;
        padding: 10px 22px !important;
    }

    .swal2-cancel {
        border-radius: 9px !important;
        padding: 10px 22px !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: @json(session('success')),
            confirmButtonText: 'Mengerti',
            confirmButtonColor: '#2563eb'
        });
    @endif

    @if(session('ok'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: @json(session('ok')),
            confirmButtonText: 'Mengerti',
            confirmButtonColor: '#2563eb'
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Terjadi Kesalahan',
            text: @json(session('error')),
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#dc2626'
        });
    @endif

    @if(session('warning'))
        Swal.fire({
            icon: 'warning',
            title: 'Perhatian!',
            text: @json(session('warning')),
            confirmButtonText: 'Mengerti',
            confirmButtonColor: '#2563eb'
        });
    @endif

    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Periksa Kembali Data',
            html: `
                <ul style="text-align:left; padding-left:22px; margin:0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            `,
            confirmButtonText: 'Perbaiki',
            confirmButtonColor: '#2563eb'
        });
    @endif
});
</script>