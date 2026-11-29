{{-- Admin sign-in (and password reset) pages: island travel photo behind a dark teal overlay, with the form card on top --}}
<style>
    .fi-simple-layout {
        position: relative;
        isolation: isolate;
        background: #168f98 url('{{ asset('images/maldives-aerial.jpg') }}') center / cover no-repeat;
    }
    .fi-simple-layout::before {
        content: '';
        position: fixed;
        inset: 0;
        z-index: -1;
        background: linear-gradient(135deg, #168f98b3 0%, #168f9880 55%, #168f98b3 100%);
    }
    .fi-simple-main {
        box-shadow: 0 30px 70px #00000059;
    }
</style>
