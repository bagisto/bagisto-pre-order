@if (request()->routeIs('admin.*'))
    @bagistoVite(['src/Resources/assets/css/admin.css', 'src/Resources/assets/js/app.js'], 'preorder')
@else
    @bagistoVite(['src/Resources/assets/css/shop.css', 'src/Resources/assets/js/app.js'], 'preorder')
@endif
