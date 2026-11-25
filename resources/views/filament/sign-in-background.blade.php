{{-- Admin sign-in (and password reset) pages: island travel photo behind a dark teal overlay, with the form card on top --}}
<style>
    .fi-simple-layout {
        position: relative;
        isolation: isolate;
        background: #043b3d url('{{ asset('images/maldives-aerial.jpg') }}') center / cover no-repeat;
    }
    .fi-simple-layout::before {
        content: '';
        position: fixed;
        inset: 0;
        z-index: -1;
        background: linear-gradient(135deg, #043b3dcc 0%, #0863658c 55%, #043b3dbf 100%);
    }
    .fi-simple-main {
        box-shadow: 0 30px 70px #00000059;
    }
</style>
