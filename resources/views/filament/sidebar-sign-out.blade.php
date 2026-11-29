{{-- Bottom of the admin's left menu: who is signed in and a plain "Sign out" button (it is also in the round badge at the top right) --}}
<form method="POST" action="{{ filament()->getLogoutUrl() }}" style="padding: 12px 16px 16px; border-top: 1px solid rgb(0 0 0 / 0.08);">
    @csrf
    <p style="margin: 0 0 8px; font-size: 0.8rem; opacity: 0.7;">Signed in as {{ auth()->user()?->name }}</p>
    <x-filament::button type="submit" color="gray" outlined icon="heroicon-o-arrow-left-start-on-rectangle" class="w-full">
        Sign out
    </x-filament::button>
</form>
