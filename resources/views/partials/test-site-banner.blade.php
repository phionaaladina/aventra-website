{{-- Gold strip across the top of a test copy (APP_ENV=staging), on the website and in the admin, so it is never mistaken for the live site --}}
@if (app()->environment('staging'))
    <div role="note" style="position: relative; z-index: 100; padding: 6px 16px; background: #efc33a; color: #0b3b3d; font: 600 13px/1.4 system-ui, sans-serif; text-align: center;">
        TEST SITE: changes, enquiries and accounts here do not affect the live aventraug.com. Emails only go to the test address.
    </div>
@endif
